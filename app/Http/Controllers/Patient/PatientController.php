<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\Patient\PatientPasswordUpdateRequest;
use App\Http\Requests\Patient\PatientProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PatientController extends Controller
{
     public function PatientLogout(Request $request) {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

     public function PatientSetting(Request $request){
        $patient = $request->user();
        $bloodGroups = PatientProfileUpdateRequest::BLOOD_GROUPS;

        return view('patient.dashboard.setting.patient_setting', compact('patient', 'bloodGroups'));
    }
    // End Method

     public function PatientSettingUpdate(PatientProfileUpdateRequest $request){
        $patient = $request->user();
        $data = $request->safe()->except(['photo', 'remove_photo']);
        $data['date_of_birth'] = Carbon::createFromFormat('d/m/Y', $data['date_of_birth'])->startOfDay();
        $oldPhoto = $patient->profile_photo;

        // Store a new photo first, so a failed upload changes nothing.
        $newPhoto = $request->hasFile('photo')
            ? $request->file('photo')->store('patient-photos', 'public')
            : null;

        try {
            $patient->fill($data);

            if ($patient->isDirty('email')) {
                $patient->email_verified_at = null;
            }

            if ($newPhoto) {
                $patient->profile_photo = $newPhoto;
            } elseif ($request->boolean('remove_photo')) {
                $patient->profile_photo = null;
            }

            $patient->save();
        } catch (Throwable $e) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // Remove the old photo file once it is no longer used.
        if ($oldPhoto && $oldPhoto !== $patient->profile_photo) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('patient.setting')->with('success', 'Profile updated successfully.');
    }
    // End Method

     public function PatientChangePassword(){
       return view('patient.dashboard.setting.change_password');
    }
    // End Method

     public function PatientPasswordUpdate(PatientPasswordUpdateRequest $request){
        $patient = $request->user();

        // The current password was checked against this patient's own saved password.
        // The "hashed" cast on User stores the new one as a hash.
        $patient->password = $request->validated('password');
        $patient->save();

        // Sign the patient out everywhere: this browser, other devices and "remember me".
        Auth::guard('web')->logout();

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))
                ->table(config('session.table', 'sessions'))
                ->where('user_id', $patient->id)
                ->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Your password has been changed. Please log in with your new password.');
    }
    // End Method 

     public function PatientInvoices(){

        return view('patient.dashboard.invoices.patient_invoices');
    }
    // End Method



} 


?>