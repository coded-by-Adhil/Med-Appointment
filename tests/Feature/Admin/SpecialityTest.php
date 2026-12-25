<?php

use App\Models\Admin;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

function admin(): Admin
{
    return Admin::factory()->create();
}

test('guests, patients and doctors cannot open the specialities page', function () {
    $this->get('/agent/spcialities')->assertRedirect(route('agent.login'));

    $this->actingAs(User::factory()->create())
        ->get('/agent/spcialities')->assertRedirect(route('agent.login'));

    $this->actingAs(User::factory()->doctor()->create())
        ->get('/agent/spcialities')->assertRedirect(route('agent.login'));

    $this->post('/agent/spcialities', ['name' => 'Hack'])->assertRedirect(route('agent.login'));
    expect(Speciality::count())->toBe(0);
});

test('admin sees the specialities list with the table plugin loaded', function () {
    Speciality::create(['name' => 'Cardiology']);

    $this->actingAs(admin(), 'admin')
        ->get('/agent/spcialities')
        ->assertOk()
        ->assertSee('Cardiology')
        ->assertSee('#SP', false)
        ->assertSee('datatables/jquery.dataTables.min.js', false)
        ->assertDontSee('sadhfls');
});

test('admin can add a speciality with an image', function () {
    $this->actingAs(admin(), 'admin')
        ->post('/agent/spcialities', [
            'name' => 'Neurology',
            'image' => UploadedFile::fake()->image('neuro.png', 64, 64),
        ])
        ->assertRedirect()
        ->assertSessionHas('success', 'Speciality added successfully.');

    $speciality = Speciality::where('name', 'Neurology')->firstOrFail();
    expect($speciality->image)->not->toBeNull();
    Storage::disk('public')->assertExists($speciality->image);
});

test('admin can add a speciality without an image', function () {
    $this->actingAs(admin(), 'admin')
        ->post('/agent/spcialities', ['name' => 'Urology'])
        ->assertSessionHas('success');

    expect(Speciality::where('name', 'Urology')->value('image'))->toBeNull();

    $this->get('/agent/spcialities')->assertOk()->assertSee('Urology');
});

test('adding validates the name and the image', function () {
    Speciality::create(['name' => 'Dentist']);
    $admin = admin();

    $this->actingAs($admin, 'admin')
        ->post('/agent/spcialities', ['name' => '', 'form_type' => 'add'])
        ->assertSessionHasErrors('name');

    $this->post('/agent/spcialities', ['name' => 'Dentist', 'form_type' => 'add'])
        ->assertSessionHasErrors('name');

    $this->post('/agent/spcialities', [
        'name' => 'Ortho',
        'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
        'form_type' => 'add',
    ])->assertSessionHasErrors('image');

    expect(Speciality::count())->toBe(1);
});

test('after a failed add the page reopens the add form with the error', function () {
    $this->actingAs(admin(), 'admin')
        ->from('/agent/spcialities')
        ->post('/agent/spcialities', ['name' => '', 'form_type' => 'add'])
        ->assertRedirect('/agent/spcialities');

    $this->get('/agent/spcialities')
        ->assertOk()
        ->assertSee('The name field is required.')
        ->assertSee("getElementById('Add_Specialities_details')).show()", false);
});

test('admin can rename a speciality and replace its image', function () {
    Storage::disk('public')->put('specialities/old.png', 'old');
    $speciality = Speciality::create(['name' => 'Cardio', 'image' => 'specialities/old.png']);

    $this->actingAs(admin(), 'admin')
        ->put("/agent/spcialities/{$speciality->id}", [
            'name' => 'Cardiology',
            'image' => UploadedFile::fake()->image('new.png'),
        ])
        ->assertSessionHas('success', 'Speciality updated successfully.');

    $speciality->refresh();
    expect($speciality->name)->toBe('Cardiology')
        ->and($speciality->image)->not->toBe('specialities/old.png');
    Storage::disk('public')->assertMissing('specialities/old.png');
    Storage::disk('public')->assertExists($speciality->image);
});

test('updating keeps its own name and image when nothing new is sent', function () {
    $speciality = Speciality::create(['name' => 'Cardiology', 'image' => 'specialities/keep.png']);

    $this->actingAs(admin(), 'admin')
        ->put("/agent/spcialities/{$speciality->id}", ['name' => 'Cardiology'])
        ->assertSessionHasNoErrors();

    expect($speciality->fresh()->image)->toBe('specialities/keep.png');
});

test('updating cannot take another speciality\'s name', function () {
    Speciality::create(['name' => 'Dentist']);
    $speciality = Speciality::create(['name' => 'Cardiology']);

    $this->actingAs(admin(), 'admin')
        ->put("/agent/spcialities/{$speciality->id}", ['name' => 'Dentist', 'form_type' => 'edit', 'edit_id' => $speciality->id])
        ->assertSessionHasErrors('name');

    expect($speciality->fresh()->name)->toBe('Cardiology');
});

test('admin can delete a speciality and its image file', function () {
    Storage::disk('public')->put('specialities/gone.png', 'x');
    $speciality = Speciality::create(['name' => 'Temp', 'image' => 'specialities/gone.png']);

    $this->actingAs(admin(), 'admin')
        ->delete("/agent/spcialities/{$speciality->id}")
        ->assertSessionHas('success', 'Speciality deleted successfully.');

    expect(Speciality::find($speciality->id))->toBeNull();
    Storage::disk('public')->assertMissing('specialities/gone.png');
});

test('deleting a speciality keeps the doctors who had it', function () {
    $speciality = Speciality::create(['name' => 'Dentist']);
    $doctor = User::factory()->doctor()->create();
    $doctor->speciality_id = $speciality->id;
    $doctor->save();

    $this->actingAs(admin(), 'admin')->delete("/agent/spcialities/{$speciality->id}");

    expect($doctor->fresh())->not->toBeNull()
        ->and($doctor->fresh()->speciality_id)->toBeNull();
});
