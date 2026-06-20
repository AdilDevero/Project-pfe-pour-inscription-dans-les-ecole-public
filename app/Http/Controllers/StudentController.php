<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\EnrollmentApplication;
use App\Models\StudentProfile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $profile = StudentProfile::where('user_id', $user->id)->first();

        if (! $profile) {
            return redirect()->route('student.apply');
        }

        $application = EnrollmentApplication::where('student_profile_id', $profile->id)
            ->with('documents')
            ->first();

        return view('student.dashboard', compact('profile', 'application'));
    }

    public function showApply()
    {
        $user = Auth::user();
        $profile = StudentProfile::where('user_id', $user->id)
            ->with(['activeApplication.documents'])
            ->first();

        $tracks = [
            '1ere anne lycee',
            '2eme anne lycee',
            '1ere anne bac',
            '2eme anne bac',

        ];

        return view('student.apply', compact('profile', 'tracks'));
    }

    public function submitApply(Request $request)
    {
        $user = Auth::user();
        $profile = StudentProfile::where('user_id', $user->id)->first();
        $isUpdate = ($profile !== null);

        // Validation Rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'first_name_ar' => 'nullable|string|max:255',
            'last_name_ar' => 'nullable|string|max:255',
            'cin' => 'nullable|string|max:50',
            'massar_code' => 'required|string|max:50',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'guardian_name' => 'required|string|max:255',
            'guardian_cin' => 'required|string|max:50',
            'guardian_phone' => 'required|string|max:50',
            'guardian_relation' => 'required|string|in:Père,Mère,Tuteur,Autre',
            'previous_school' => 'required|string|max:255',
            'bac_year' => 'required|integer|min:2000|max:'.date('Y'),
            'bac_grade' => 'required|numeric|between:10,20',
            'chosen_track' => 'required|string|max:255',
        ];

        // File upload rules (required on new application, optional on edit/resubmission)
        $fileTypes = ['photo', 'birth_certificate', 'cin_copy', 'academic_transcript'];
        foreach ($fileTypes as $fileType) {
            $rules[$fileType] = $isUpdate ? 'nullable|file|mimes:jpeg,png,pdf|max:2048' : 'required|file|mimes:jpeg,png,pdf|max:2048';
        }

        $validated = $request->validate($rules);

        // 1. Create or Update Student Profile
        if ($isUpdate) {
            $profile->update($validated);
        } else {
            $validated['user_id'] = $user->id;
            $profile = StudentProfile::create($validated);
        }

        // 2. Create or Reset Enrollment Application
        $application = EnrollmentApplication::where('student_profile_id', $profile->id)->first();
        if (! $application) {
            $application = EnrollmentApplication::create([
                'student_profile_id' => $profile->id,
                'status' => 'pending',
                'submitted_at' => Carbon::now(),
            ]);
        } else {
            // If it was rejected or put on hold, resubmitting shifts it back to pending
            $application->update([
                'status' => 'pending',
                'rejection_reason' => null,
                'submitted_at' => Carbon::now(),
            ]);
        }

        // 3. Document Upload Handling
        foreach ($fileTypes as $fileType) {
            if ($request->hasFile($fileType)) {
                $file = $request->file($fileType);
                $originalName = $file->getClientOriginalName();
                // Store in public/documents folder
                $path = $file->store('documents', 'public');

                // Delete old document of same type if exists
                $oldDoc = Document::where('enrollment_application_id', $application->id)
                    ->where('type', $fileType)
                    ->first();
                if ($oldDoc) {
                    Storage::disk('public')->delete($oldDoc->file_path);
                    $oldDoc->delete();
                }

                // Create new document entry
                Document::create([
                    'enrollment_application_id' => $application->id,
                    'type' => $fileType,
                    'file_path' => $path,
                    'file_name' => $originalName,
                ]);
            }
        }

        return redirect()->route('student.dashboard')->with('success', 'Votre demande d\'inscription a été soumise avec succès.');
    }

    public function downloadReceipt()
    {
        $user = Auth::user();
        $profile = StudentProfile::where('user_id', $user->id)->first();

        if (! $profile) {
            return redirect()->route('student.apply');
        }

        $application = EnrollmentApplication::where('student_profile_id', $profile->id)
            ->where('status', 'validated')
            ->first();

        if (! $application) {
            return redirect()->route('student.dashboard')->with('error', 'Le reçu de préinscription n\'est disponible que pour les dossiers validés.');
        }

        return view('student.receipt', compact('profile', 'application'));
    }
}
