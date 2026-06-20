<?php

namespace App\Http\Controllers;

use App\Models\ClassAssignment;
use App\Models\DocumentRequest;
use App\Models\EnrollmentApplication;
use App\Models\Timetable;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Convocation;

class AdminController extends Controller
{
    // ── Enrollment dashboard ──────────────────────────────────────────────
    public function dashboard(Request $request)
    {
        $stats = [
            'total'        => EnrollmentApplication::count(),
            'pending'      => EnrollmentApplication::where('status', 'pending')->count(),
            'validated'    => EnrollmentApplication::where('status', 'validated')->count(),
            'rejected'     => EnrollmentApplication::where('status', 'rejected')->count(),
            'waiting_list' => EnrollmentApplication::where('status', 'waiting_list')->count(),
        ];

        $query = EnrollmentApplication::with('studentProfile');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('track')) {
            $query->whereHas('studentProfile', fn($q) =>
                $q->where('chosen_track', $request->track));
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('studentProfile', fn($q) =>
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name',   'like', "%{$search}%")
                  ->orWhere('massar_code', 'like', "%{$search}%")
                  ->orWhere('cin',         'like', "%{$search}%"));
        }

        $applications = $query->orderBy('submitted_at', 'desc')->paginate(10)->withQueryString();
        $tracks = ['1ere anne lycee', '2eme anne lycee', '1ere anne bac', '2eme anne bac'];

        return view('admin.dashboard', compact('stats', 'applications', 'tracks'));
    }

    public function show($id)
    {
        $application = EnrollmentApplication::with(['studentProfile.user', 'documents'])->findOrFail($id);
        return view('admin.show', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = EnrollmentApplication::findOrFail($id);

        $request->validate([
            'status'           => 'required|in:validated,rejected,waiting_list',
            'rejection_reason' => 'required_if:status,rejected|nullable|string|max:1000',
            'admin_notes'      => 'nullable|string|max:1000',
        ]);

        $data = [
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
            'reviewed_at' => Carbon::now(),
        ];
        if ($request->status === 'rejected') {
            $data['rejection_reason'] = $request->rejection_reason;
        } else {
            $data['rejection_reason'] = null;
        }

        $application->update($data);

        $statusText = ['validated' => 'validée', 'rejected' => 'rejetée', 'waiting_list' => "mise en liste d'attente"];
        return redirect()->route('admin.show', $application->id)
            ->with('success', 'La demande a été '.$statusText[$request->status].' avec succès.');
    }

    // ── Document requests list ────────────────────────────────────────────
    public function documentRequests(Request $request)
    {
        $stats = [
            'total'      => DocumentRequest::count(),
            'pending'    => DocumentRequest::where('status', 'pending')->count(),
            'processing' => DocumentRequest::where('status', 'processing')->count(),
            'ready'      => DocumentRequest::where('status', 'ready')->count(),
            'delivered'  => DocumentRequest::where('status', 'delivered')->count(),
        ];

        $query = DocumentRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%"));
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.documents_requests', compact('stats', 'requests'));
    }

    public function updateDocumentRequestStatus(Request $request, $id)
    {
        $docRequest = DocumentRequest::findOrFail($id);

        $request->validate([
            'status'      => 'required|in:pending,processing,ready,delivered',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $data = [
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
        ];
        if ($request->status === 'ready' && ! $docRequest->ready_at) {
            $data['ready_at'] = Carbon::now();
        }

        $docRequest->update($data);

        return redirect()->route('admin.document_requests')
            ->with('success', 'Statut de la demande #'.$id.' mis à jour avec succès.');
    }

    // ── PDF Download (admin + student via API) ────────────────────────────
    /**
     * Admin download — only available when status = ready.
     * GET /admin/document-request/{id}/download
     */
    public function downloadDocumentRequest($id)
    {
        $docRequest = DocumentRequest::with(['user.studentProfile'])->findOrFail($id);

        if ($docRequest->status !== 'ready') {
            abort(403, 'Le document n\'est pas encore prêt. Passez le statut à "Prêt" avant de générer le PDF.');
        }

        $pdf = Pdf::loadView('admin.document_request_pdf', compact('docRequest'))
            ->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => false,
                'defaultFont'          => 'DejaVu Sans',
                'dpi'                  => 150,
            ]);

        $docLabels = [
            'attestation_inscription' => 'Attestation_Inscription',
            'releve_notes'            => 'Releve_Notes',
            'certificat_scolarite'    => 'Certificat_Scolarite',
            'recepisse_candidature'   => 'Recepisse_Candidature',
        ];
        $typeLabel  = $docLabels[$docRequest->document_type] ?? 'Document';
        $studentName = $docRequest->user->studentProfile
            ? strtoupper($docRequest->user->studentProfile->last_name).'_'.$docRequest->user->studentProfile->first_name
            : str_replace(' ', '_', $docRequest->user->name);
        $filename = $typeLabel.'_'.$studentName.'_'.now()->format('Ymd').'.pdf';

        return $pdf->download($filename);
    }

    // ── Documents (enrollment attachments) ───────────────────────────────
    public function documents(Request $request)
    {
        $query = \App\Models\Document::with(['enrollmentApplication.studentProfile']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('enrollmentApplication.studentProfile', fn($q) =>
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name',   'like', "%{$search}%")
                  ->orWhere('massar_code', 'like', "%{$search}%"));
        }

        $documents = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $types = \App\Models\Document::distinct()->pluck('type');

        return view('admin.documents', compact('documents', 'types'));
    }

    // ── Timetable (Emploi du Temps) ───────────────────────────────────────
    public function timetable(Request $request)
    {
        $classes      = Timetable::distinct()->orderBy('class_name')->pluck('class_name');
        $academicYears = Timetable::distinct()->orderBy('academic_year', 'desc')->pluck('academic_year');

        $selectedClass = $request->input('class_name');
        $selectedYear  = $request->input('academic_year', '2026/2027');

        $entries = collect();
        if ($selectedClass) {
            $entries = Timetable::where('class_name', $selectedClass)
                ->where('academic_year', $selectedYear)
                ->orderByRaw("FIELD(day_of_week,'Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi')")
                ->orderBy('start_time')
                ->get();
        }

        $days     = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $subjects = ['Mathématiques','Physique-Chimie','SVT','Français','Arabe','Anglais',
                     'Histoire-Géographie','Éducation Islamique','Économie','Comptabilité',
                     'Informatique','Éducation Physique','Philosophie'];

        return view('admin.timetable', compact(
            'classes', 'academicYears', 'selectedClass', 'selectedYear',
            'entries', 'days', 'subjects'
        ));
    }

    public function storeTimetable(Request $request)
    {
        $request->validate([
            'class_name'    => 'required|string|max:100',
            'academic_year' => 'required|string|max:20',
            'day_of_week'   => 'required|string',
            'start_time'    => 'required|date_format:H:i',
            'end_time'      => 'required|date_format:H:i|after:start_time',
            'subject'       => 'required|string|max:100',
            'teacher_name'  => 'nullable|string|max:100',
            'room'          => 'nullable|string|max:50',
        ]);

        Timetable::create($request->only([
            'class_name','academic_year','day_of_week',
            'start_time','end_time','subject','teacher_name','room',
        ]));

        return redirect()->route('admin.timetable', [
            'class_name'    => $request->class_name,
            'academic_year' => $request->academic_year,
        ])->with('success', 'Créneau ajouté avec succès.');
    }

    public function destroyTimetable($id)
    {
        $entry = Timetable::findOrFail($id);
        $class = $entry->class_name;
        $year  = $entry->academic_year;
        $entry->delete();

        return redirect()->route('admin.timetable', [
            'class_name'    => $class,
            'academic_year' => $year,
        ])->with('success', 'Créneau supprimé.');
    }

    // ── Class Assignments ─────────────────────────────────────────────────
    public function classAssignments(Request $request)
    {
        $selectedYear = $request->input('academic_year', '2026/2027');
        $selectedClass = $request->input('class_name');

        $query = ClassAssignment::with('user')
            ->where('academic_year', $selectedYear);

        if ($selectedClass) {
            $query->where('class_name', $selectedClass);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%"));
        }

        $assignments   = $query->orderBy('class_name')->paginate(20)->withQueryString();
        $classes       = ClassAssignment::distinct()->orderBy('class_name')->pluck('class_name');
        $academicYears = ClassAssignment::distinct()->orderBy('academic_year', 'desc')->pluck('academic_year');

        // Students not yet assigned this year
        $assignedIds   = ClassAssignment::where('academic_year', $selectedYear)->pluck('user_id');
        $students      = \App\Models\User::where('role', 'student')
            ->whereNotIn('id', $assignedIds)
            ->orderBy('name')
            ->get();

        $tracks = ['1ere anne lycee', '2eme anne lycee', '1ere anne bac', '2eme anne bac'];

        return view('admin.class_assignments', compact(
            'assignments', 'classes', 'academicYears',
            'selectedYear', 'selectedClass', 'students', 'tracks'
        ));
    }

    public function storeClassAssignment(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'class_name'    => 'required|string|max:100',
            'academic_year' => 'required|string|max:20',
            'track'         => 'nullable|string|max:100',
            'room'          => 'nullable|string|max:50',
            'notes'         => 'nullable|string|max:500',
        ]);

        ClassAssignment::updateOrCreate(
            ['user_id' => $request->user_id, 'academic_year' => $request->academic_year],
            $request->only(['class_name','track','room','notes'])
        );

        return redirect()->route('admin.class_assignments', [
            'academic_year' => $request->academic_year,
            'class_name'    => $request->class_name,
        ])->with('success', 'Affectation enregistrée avec succès.');
    }

    public function destroyClassAssignment($id)
    {
        $assignment = ClassAssignment::findOrFail($id);
        $year  = $assignment->academic_year;
        $class = $assignment->class_name;
        $assignment->delete();

        return redirect()->route('admin.class_assignments', [
            'academic_year' => $year,
            'class_name'    => $class,
        ])->with('success', 'Affectation supprimée.');
    }

    // ── Convocation aux Examens ───────────────────────────────────────────

    /**
     * List all generated convocations.
     */
    public function convocationIndex(Request $request)
    {
        $query = Convocation::with('student')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            )->orWhere('group_name', 'like', "%{$search}%");
        }

        $convocations = $query->paginate(20)->withQueryString();

        return view('admin.convocations', compact('convocations'));
    }

    /**
     * Show the convocation creation form.
     */
    public function showConvocationForm()
    {
        $students = \App\Models\User::where('role', 'student')->orderBy('name')->get();
        $modules = [
            'Mathématiques',
            'Langue Arabe',
            'Langue Française',
            'Langue Anglaise',
            'Histoire & Géographie',
            'Éducation Islamique',
            'Philosophie',
            'Sciences de la Vie et de la Terre',
            'Physique-Chimie',
            'Économie & Gestion',
            'Comptabilité',
            'Informatique',
            'Éducation Physique',
        ];
        return view('admin.convocation_create', compact('students', 'modules'));
    }

    /**
     * Store a new convocation and redirect to the PDF download.
     */
    public function storeConvocation(Request $request)
    {
        $moduleList = [
            'Mathématiques', 'Langue Arabe', 'Langue Française', 'Langue Anglaise',
            'Histoire & Géographie', 'Éducation Islamique', 'Philosophie',
            'Sciences de la Vie et de la Terre', 'Physique-Chimie',
            'Économie & Gestion', 'Comptabilité', 'Informatique', 'Éducation Physique',
        ];

        $validated = $request->validate([
            'student_id'         => 'required|exists:users,id',
            'group_name'         => 'required|string|max:255',
            'exam_session'       => 'required|string|max:100',
            'exam_location'      => 'nullable|string|max:255',
            'modules'            => 'required|array|min:1',
            'modules.*.name'     => 'required|string|in:' . implode(',', $moduleList),
            'modules.*.exam_date'=> 'required|date|after_or_equal:today',
            'modules.*.start_time' => 'nullable|date_format:H:i',
            'modules.*.room'     => 'nullable|string|max:50',
        ]);

        $modules = collect($validated['modules'])->map(fn($m) => [
            'name'       => $m['name'],
            'exam_date'  => $m['exam_date'],
            'start_time' => $m['start_time'] ?? null,
            'room'       => $m['room'] ?? null,
        ])->values()->toArray();

        $convocation = Convocation::create([
            'user_id'        => $validated['student_id'],
            'group_name'     => $validated['group_name'],
            'exam_session'   => $validated['exam_session'],
            'exam_location'  => $validated['exam_location'] ?? null,
            'modules'        => $modules,
        ]);

        return redirect()->route('admin.convocation.download', $convocation->id)
            ->with('success', 'Convocation générée avec succès.');
    }

    /**
     * Download the convocation as a PDF.
     */
    public function downloadConvocation($id)
    {
        $convocation = Convocation::with('student')->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.convocation_pdf', compact('convocation'))
            ->setPaper('a4', 'portrait');
        $filename = 'convocation_' . str_pad($convocation->id, 5, '0', STR_PAD_LEFT) . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Delete a convocation record.
     */
    public function destroyConvocation($id)
    {
        Convocation::findOrFail($id)->delete();
        return redirect()->route('admin.convocation.index')
            ->with('success', 'Convocation supprimée.');
    }
}