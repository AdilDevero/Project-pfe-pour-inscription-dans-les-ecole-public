<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\ClassAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    /**
     * Display a listing of absences with filters.
     */
    public function index(Request $request)
    {
        $query = Absence::with(['user.studentProfile', 'justifiedBy']);

        // Stats calculation
        $stats = [
            'total'       => Absence::count(),
            'justified'   => Absence::where('status', 'justified')->count(),
            'unjustified' => Absence::where('status', 'unjustified')->count(),
        ];
        $stats['rate'] = $stats['total'] > 0 ? round(($stats['justified'] / $stats['total']) * 100, 1) : 0;

        // Apply filters
        if ($request->filled('class_name')) {
            $query->where('class_name', $request->class_name);
        }
        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('studentProfile', function ($sp) use ($search) {
                      $sp->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name', 'like', "%{$search}%")
                         ->orWhere('massar_code', 'like', "%{$search}%");
                  });
            });
        }

        $absences = $query->orderBy('date', 'desc')
            ->orderBy('time_slot')
            ->paginate(15)
            ->withQueryString();

        // Get filter data options
        $classes = ClassAssignment::distinct()->orderBy('class_name')->pluck('class_name');
        $academicYears = ClassAssignment::distinct()->orderBy('academic_year', 'desc')->pluck('academic_year');

        return view('admin.absences.index', compact('absences', 'stats', 'classes', 'academicYears'));
    }

    /**
     * Show the form for creating new absences (bulk record by class).
     */
    public function create(Request $request)
    {
        $classes = ClassAssignment::distinct()->orderBy('class_name')->pluck('class_name');
        $academicYears = ClassAssignment::distinct()->orderBy('academic_year', 'desc')->pluck('academic_year');

        $selectedClass = $request->input('class_name');
        $selectedYear = $request->input('academic_year', '2026/2027');
        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));
        $selectedSlot = $request->input('time_slot', 'Matin');

        $students = collect();
        if ($selectedClass) {
            $students = ClassAssignment::with('user.studentProfile')
                ->where('class_name', $selectedClass)
                ->where('academic_year', $selectedYear)
                ->get()
                ->sortBy(function ($assignment) {
                    return $assignment->user->studentProfile
                        ? $assignment->user->studentProfile->last_name . ' ' . $assignment->user->studentProfile->first_name
                        : $assignment->user->name;
                });
        }

        $subjects = [
            'Mathématiques', 'Physique-Chimie', 'Sciences de la Vie et de la Terre (SVT)',
            'Français', 'Langue Arabe', 'Langue Anglaise', 'Histoire-Géographie',
            'Éducation Islamique', 'Philosophie', 'Économie', 'Comptabilité',
            'Informatique', 'Éducation Physique'
        ];

        $timeSlots = [
            'Matin', 'Après-midi', 'Journée entière',
            '08:30 - 10:30', '10:30 - 12:30', '14:30 - 16:30', '16:30 - 18:30'
        ];

        return view('admin.absences.create', compact(
            'classes', 'academicYears', 'selectedClass', 'selectedYear',
            'selectedDate', 'selectedSlot', 'students', 'subjects', 'timeSlots'
        ));
    }

    /**
     * Store bulk absences.
     */
    public function store(Request $request)
    {
        $request->validate([
            'academic_year' => 'required|string|max:20',
            'class_name'    => 'required|string|max:100',
            'date'          => 'required|date',
            'time_slot'     => 'required|string|max:50',
            'subject'       => 'nullable|string|max:100',
            'absent_students' => 'nullable|array',
            'absent_students.*' => 'exists:users,id',
            'comments'      => 'nullable|array',
        ]);

        $absentIds = $request->input('absent_students', []);
        $comments = $request->input('comments', []);

        if (empty($absentIds)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Veuillez sélectionner au moins un élève absent.');
        }

        $count = 0;
        foreach ($absentIds as $studentId) {
            // Check if record already exists
            $exists = Absence::where([
                'user_id'   => $studentId,
                'date'      => $request->date,
                'time_slot' => $request->time_slot
            ])->exists();

            if (!$exists) {
                Absence::create([
                    'user_id'       => $studentId,
                    'academic_year' => $request->academic_year,
                    'class_name'    => $request->class_name,
                    'date'          => $request->date,
                    'time_slot'     => $request->time_slot,
                    'subject'       => $request->subject,
                    'status'        => 'unjustified',
                    'comments'      => $comments[$studentId] ?? null,
                ]);
                $count++;
            }
        }

        return redirect()->route('admin.absences.index', [
            'class_name'    => $request->class_name,
            'academic_year' => $request->academic_year,
        ])->with('success', "$count absence(s) enregistrée(s) avec succès.");
    }

    /**
     * Show the form for editing an absence record.
     */
    public function edit($id)
    {
        $absence = Absence::with('user.studentProfile')->findOrFail($id);
        
        $subjects = [
            'Mathématiques', 'Physique-Chimie', 'Sciences de la Vie et de la Terre (SVT)',
            'Français', 'Langue Arabe', 'Langue Anglaise', 'Histoire-Géographie',
            'Éducation Islamique', 'Philosophie', 'Économie', 'Comptabilité',
            'Informatique', 'Éducation Physique'
        ];

        $timeSlots = [
            'Matin', 'Après-midi', 'Journée entière',
            '08:30 - 10:30', '10:30 - 12:30', '14:30 - 16:30', '16:30 - 18:30'
        ];

        return view('admin.absences.edit', compact('absence', 'subjects', 'timeSlots'));
    }

    /**
     * Update an absence record.
     */
    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $request->validate([
            'date'                 => 'required|date',
            'time_slot'            => 'required|string|max:50',
            'subject'              => 'nullable|string|max:100',
            'status'               => 'required|in:unjustified,justified',
            'justification_reason' => 'required_if:status,justified|nullable|string|max:1000',
            'comments'             => 'nullable|string|max:1000',
        ]);

        $data = [
            'date'      => $request->date,
            'time_slot' => $request->time_slot,
            'subject'   => $request->subject,
            'status'    => $request->status,
            'comments'  => $request->comments,
        ];

        if ($request->status === 'justified') {
            $data['justification_reason'] = $request->justification_reason;
            // Only update justification metadata if status changed or wasn't set before
            if ($absence->status !== 'justified') {
                $data['justified_by'] = Auth::id();
                $data['justified_at'] = Carbon::now();
            }
        } else {
            $data['justification_reason'] = null;
            $data['justified_by'] = null;
            $data['justified_at'] = null;
        }

        $absence->update($data);

        return redirect()->route('admin.absences.index')
            ->with('success', 'L\'absence a été mise à jour avec succès.');
    }

    /**
     * Justify an absence quickly (inline action / modal post).
     */
    public function justify(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $request->validate([
            'justification_reason' => 'required|string|max:1000',
        ]);

        $absence->update([
            'status'               => 'justified',
            'justification_reason' => $request->justification_reason,
            'justified_by'         => Auth::id(),
            'justified_at'         => Carbon::now(),
        ]);

        return redirect()->back()
            ->with('success', 'Absence justifiée avec succès.');
    }

    /**
     * Delete an absence record.
     */
    public function destroy($id)
    {
        $absence = Absence::findOrFail($id);
        $absence->delete();

        return redirect()->back()
            ->with('success', 'Absence supprimée avec succès.');
    }
}
