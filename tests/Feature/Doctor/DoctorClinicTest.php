<?php

use App\Models\DoctorClinic;
use App\Models\DoctorClinicImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * One valid clinic as the form sends it, with optional overrides.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function clinicRow(array $overrides = []): array
{
    return array_merge([
        'name' => 'Heart Care Clinic',
        'location' => 'Kakkanad, Kochi',
        'address' => '12 Infopark Road, Kakkanad, Kochi 682030',
    ], $overrides);
}

/**
 * Attributes for creating a DoctorClinic directly.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function clinicRowForDb(array $overrides = []): array
{
    return array_merge([
        'name' => 'Heart Care Clinic',
        'location' => 'Kochi',
        'address' => '12 Infopark Road',
    ], $overrides);
}

/** Adds stored gallery photos to a clinic and returns them. */
function addClinicPhotos(DoctorClinic $clinic, int $count): array
{
    return collect(range(1, $count))->map(fn (int $i) => $clinic->images()->create([
        'image' => UploadedFile::fake()->image("photo{$i}.jpg")->store('doctor-clinic-gallery', 'public'),
    ]))->all();
}

beforeEach(function () {
    Storage::fake('public');
    $this->doctor = User::factory()->doctor()->create();
});

test('the page shows one blank clinic when the doctor has none', function () {
    $this->actingAs($this->doctor)
        ->get(route('doctor.clinics'))
        ->assertOk()
        ->assertSee('action="'.route('doctor.clinics.update').'"', false)
        ->assertSee('New Clinic')
        ->assertSee('name="clinics[0][name]"', false)
        ->assertSee('name="clinics[0][gallery][]"', false)
        ->assertDontSee('name="clinics[0][id]"', false);
});

test('a doctor can add clinics with a logo and gallery photos', function () {
    $this->actingAs($this->doctor)
        ->post(route('doctor.clinics.update'), ['clinics' => [
            clinicRow([
                'logo' => UploadedFile::fake()->image('logo.png'),
                'gallery' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.webp')],
            ]),
            clinicRow(['name' => 'City Clinic', 'location' => 'Aluva', 'address' => 'Market Road, Aluva']),
            ['name' => '', 'location' => '', 'address' => ''],
        ]])
        ->assertRedirect(route('doctor.clinics'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', 'Clinics updated successfully.');

    $clinics = $this->doctor->fresh()->clinics()->with('images')->get();
    expect($clinics)->toHaveCount(2);

    [$first, $second] = [$clinics[0], $clinics[1]];
    expect($first->only(['name', 'location', 'address', 'user_id']))->toBe([
        'name' => 'Heart Care Clinic',
        'location' => 'Kakkanad, Kochi',
        'address' => '12 Infopark Road, Kakkanad, Kochi 682030',
        'user_id' => $this->doctor->id,
    ])
        ->and($first->logo)->toStartWith('doctor-clinic-logos/')
        ->and($first->images)->toHaveCount(2)
        ->and($second->name)->toBe('City Clinic')
        ->and($second->logo)->toBeNull()
        ->and($second->images)->toHaveCount(0);

    Storage::disk('public')->assertExists($first->logo);
    foreach ($first->images as $image) {
        expect($image->image)->toStartWith('doctor-clinic-gallery/');
        Storage::disk('public')->assertExists($image->image);
    }
});

test('the page shows saved clinics with their logo and photos', function () {
    $clinic = $this->doctor->clinics()->create(clinicRowForDb(['name' => 'First Clinic']));
    $clinic->forceFill(['logo' => UploadedFile::fake()->image('logo.png')->store('doctor-clinic-logos', 'public')])->save();
    [$photo] = addClinicPhotos($clinic, 1);
    $this->doctor->clinics()->create(clinicRowForDb(['name' => 'Second Clinic', 'location' => 'Aluva']));

    $this->actingAs($this->doctor)
        ->get(route('doctor.clinics'))
        ->assertOk()
        ->assertSeeInOrder(['First Clinic, Kochi', 'Second Clinic, Aluva'])
        ->assertSee('value="12 Infopark Road"', false)
        ->assertSee(asset('storage/'.$clinic->logo), false)
        ->assertSee(asset('storage/'.$photo->image), false)
        ->assertSee('data-id="'.$photo->id.'"', false);
});

test('saving updates clinics, removes chosen photos, and deletes removed clinics with their files', function () {
    $keep = $this->doctor->clinics()->create(clinicRowForDb(['name' => 'Keep Me']));
    [$keptPhoto, $removedPhoto] = addClinicPhotos($keep, 2);

    $remove = $this->doctor->clinics()->create(clinicRowForDb(['name' => 'Remove Me']));
    $remove->forceFill(['logo' => UploadedFile::fake()->image('logo.png')->store('doctor-clinic-logos', 'public')])->save();
    [$goneWithClinic] = addClinicPhotos($remove, 1);

    $this->actingAs($this->doctor)
        ->post(route('doctor.clinics.update'), ['clinics' => [
            clinicRow([
                'id' => (string) $keep->id,
                'name' => 'Kept And Renamed',
                'remove_images' => [(string) $removedPhoto->id],
                'gallery' => [UploadedFile::fake()->image('new.jpg')],
            ]),
        ]])
        ->assertSessionHasNoErrors();

    // Removed clinic: row, logo, photos and photo files are all gone.
    expect(DoctorClinic::find($remove->id))->toBeNull()
        ->and(DoctorClinicImage::find($goneWithClinic->id))->toBeNull();
    Storage::disk('public')->assertMissing($remove->logo);
    Storage::disk('public')->assertMissing($goneWithClinic->image);

    // Kept clinic: renamed, one photo removed, one kept, one added.
    $kept = $keep->fresh('images');
    expect($kept->name)->toBe('Kept And Renamed')
        ->and($kept->images)->toHaveCount(2)
        ->and($kept->images[0]->id)->toBe($keptPhoto->id)
        ->and(DoctorClinicImage::find($removedPhoto->id))->toBeNull();
    Storage::disk('public')->assertExists($keptPhoto->image);
    Storage::disk('public')->assertMissing($removedPhoto->image);
    Storage::disk('public')->assertExists($kept->images[1]->image);
});

test('a doctor can replace and remove a clinic logo', function () {
    $clinic = $this->doctor->clinics()->create(clinicRowForDb());

    $this->actingAs($this->doctor)->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow(['id' => (string) $clinic->id, 'logo' => UploadedFile::fake()->image('one.png')]),
    ]])->assertSessionHasNoErrors();
    $first = $clinic->fresh()->logo;

    $this->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow(['id' => (string) $clinic->id, 'logo' => UploadedFile::fake()->image('two.png')]),
    ]])->assertSessionHasNoErrors();
    $second = $clinic->fresh()->logo;

    expect($second)->not->toBe($first);
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow(['id' => (string) $clinic->id, 'remove_logo' => '1']),
    ]])->assertSessionHasNoErrors();

    expect($clinic->fresh()->logo)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

test('a clinic cannot have more than the allowed number of photos', function () {
    $clinic = $this->doctor->clinics()->create(clinicRowForDb());
    $photos = addClinicPhotos($clinic, DoctorClinic::MAX_IMAGES - 1);

    // One more fits.
    $this->actingAs($this->doctor)
        ->post(route('doctor.clinics.update'), ['clinics' => [
            clinicRow(['id' => (string) $clinic->id, 'gallery' => [UploadedFile::fake()->image('fits.jpg')]]),
        ]])
        ->assertSessionHasNoErrors();
    expect($clinic->images()->count())->toBe(DoctorClinic::MAX_IMAGES);

    // Another one does not, unless one is removed in the same save.
    $this->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow(['id' => (string) $clinic->id, 'gallery' => [UploadedFile::fake()->image('too-many.jpg')]]),
    ]])->assertSessionHasErrors(['clinics.0.gallery' => 'A clinic can have at most 8 photos. It has 8, so you can add 0 more.']);
    expect($clinic->images()->count())->toBe(DoctorClinic::MAX_IMAGES);

    $this->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow([
            'id' => (string) $clinic->id,
            'remove_images' => [(string) $photos[0]->id],
            'gallery' => [UploadedFile::fake()->image('swap.jpg')],
        ]),
    ]])->assertSessionHasNoErrors();
    expect($clinic->images()->count())->toBe(DoctorClinic::MAX_IMAGES);
});

test('saving an empty list deletes all of the doctor\'s clinics and their photos', function () {
    $clinic = $this->doctor->clinics()->create(clinicRowForDb());
    [$photo] = addClinicPhotos($clinic, 1);

    $this->actingAs($this->doctor)
        ->post(route('doctor.clinics.update'), [])
        ->assertSessionHasNoErrors();

    expect($this->doctor->clinics()->count())->toBe(0)
        ->and(DoctorClinicImage::count())->toBe(0);
    Storage::disk('public')->assertMissing($photo->image);
});

test('clinic fields and files are validated, and nothing is saved', function (array $row, array $errors) {
    $existing = $this->doctor->clinics()->create(clinicRowForDb(['name' => 'Untouched']));

    $this->actingAs($this->doctor)
        ->from(route('doctor.clinics'))
        ->post(route('doctor.clinics.update'), ['clinics' => [
            clinicRow(['id' => (string) $existing->id, 'name' => 'Changed']),
            clinicRow($row),
        ]])
        ->assertRedirect(route('doctor.clinics'))
        ->assertSessionHasErrors(array_map(fn ($field) => "clinics.1.$field", $errors));

    expect($this->doctor->clinics()->pluck('name')->all())->toBe(['Untouched'])
        ->and(DoctorClinicImage::count())->toBe(0);
})->with([
    // A completely empty new clinic is skipped, so one field is left filled in.
    'missing required fields' => [['name' => '', 'location' => ''], ['name', 'location']],
    'missing address' => [['address' => ''], ['address']],
    'text too long' => [['name' => str_repeat('a', 151), 'address' => str_repeat('a', 256)], ['name', 'address']],
    'logo not an image' => [['logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf')], ['logo']],
    'gallery photo not an image' => [['gallery' => [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')]], ['gallery.0']],
    'gallery photo too large' => [['gallery' => [UploadedFile::fake()->image('big.jpg')->size(4097)]], ['gallery.0']],
    'too many photos at once' => [
        ['gallery' => array_map(fn ($i) => UploadedFile::fake()->image("p$i.jpg"), range(1, DoctorClinic::MAX_IMAGES + 1))],
        ['gallery'],
    ],
]);

test('a failed save shows the error and keeps what was typed', function () {
    $this->actingAs($this->doctor)
        ->from(route('doctor.clinics'))
        ->followingRedirects()
        ->post(route('doctor.clinics.update'), ['clinics' => [
            5 => clinicRow(['name' => 'Typed Clinic', 'address' => '']),
        ]])
        ->assertOk()
        ->assertSee('Please fix the highlighted fields below.')
        ->assertSee('value="Typed Clinic"', false)
        ->assertSee('name="clinics[5][name]"', false)
        ->assertSee('The address field is required.');
});

test('a doctor cannot change another doctor\'s clinic or remove its photos', function () {
    $other = User::factory()->doctor()->create();
    $theirs = $other->clinics()->create(clinicRowForDb(['name' => 'Their Clinic']));
    [$theirPhoto] = addClinicPhotos($theirs, 1);

    $this->actingAs($this->doctor)
        ->post(route('doctor.clinics.update'), ['clinics' => [
            clinicRow(['id' => (string) $theirs->id, 'name' => 'Hijacked']),
        ]])
        ->assertSessionHasErrors('clinics.0.id');

    // Their photo id sent with this doctor's own clinic is ignored.
    $this->post(route('doctor.clinics.update'), ['clinics' => [
        clinicRow(['remove_images' => [(string) $theirPhoto->id]]),
    ]])->assertSessionHasNoErrors();

    expect($theirs->fresh()->name)->toBe('Their Clinic')
        ->and(DoctorClinicImage::find($theirPhoto->id))->not->toBeNull()
        ->and($this->doctor->clinics()->count())->toBe(1);
    Storage::disk('public')->assertExists($theirPhoto->image);
});

test('patients and guests cannot save clinics', function () {
    $patient = User::factory()->create();

    $this->actingAs($patient)
        ->post(route('doctor.clinics.update'), ['clinics' => [clinicRow()]])
        ->assertRedirect(route('dashboard'));

    auth()->logout();
    $this->post(route('doctor.clinics.update'), ['clinics' => [clinicRow()]])
        ->assertRedirect(route('login'));

    expect(DoctorClinic::count())->toBe(0);
});

test('files larger than the server accepts go back to the page with a message', function () {
    $this->actingAs($this->doctor)
        ->withServerVariables(['CONTENT_LENGTH' => (string) (1024 ** 4)]) // 1 TB, over any post_max_size
        ->post(route('doctor.clinics.update'), ['clinics' => [clinicRow()]])
        ->assertRedirect(route('doctor.clinics').'?upload=too-large');

    expect(DoctorClinic::count())->toBe(0);

    $this->withServerVariables([]) // back to a normal request
        ->get(route('doctor.clinics').'?upload=too-large')
        ->assertOk()
        ->assertSee('The files you chose were too large to send together');

    $this->get(route('doctor.clinics'))
        ->assertOk()
        ->assertDontSee('The files you chose were too large to send together');
});
