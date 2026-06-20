<?php

namespace App\Http\Controllers;

use App\Models\ClassAssignment;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;

class ExamGradeController extends Controller
{
    // ── Supported modules per track ───────────────────────────────────────
    private static array $modules = [
        'Mathématiques',
        'Langue Arabe',
        'Langue Française',
        'Langue Anglaise',
        'Histoire & Géographie',
        'Éducation Islamique',
        'Philosophie',
        'Sciences de la Vie et de la Terre',
        'Physique-Chimie',
        'Économie',
        'Comptabilité',
        'Informatique',
        'Éducation Physique',
    ];

    private static array $semestres = [
        'S1-2026', 'S2-2026',
        'S1-2025', 'S2-2025',
        'S1-2024', 'S2-2024',
    ];

    private static array $resultats = ['', 'V', 'NV', 'AC', 'VAR', 'MV', 'EX'];

    // ─────────────────────────────────────────────────────────────────────
    // INDEX — searchable student list with grade counts
    // ─────────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $search        = $request->input('search');
        $selectedClass = $request->input('class_name');
        $selectedYear  = $request->input('academic_year', '2026/2027');

        $classes       = ClassAssignment::distinct()->orderBy('class_name')->pluck('class_name');
        $academicYears = ClassAssignment::distinct()->orderBy('academic_year', 'desc')->pluck('academic_year');

        // All students query
        $query = User::where('role', 'student')
            ->with(['studentProfile', 'grades' => fn($q) => $q->where('is_header', false)]);

        if ($search) {
            $query->where(fn($q) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('studentProfile', fn($sp) =>
                      $sp->where('first_name', 'like', "%{$search}%")
                         ->orWhere('last_name',   'like', "%{$search}%")
                         ->orWhere('massar_code', 'like', "%{$search}%")
                  )
            );
        }

        if ($selectedClass) {
            $query->whereHas('classAssignments', fn($q) =>
                $q->where('class_name', $selectedClass)
                  ->where('academic_year', $selectedYear)
            );
        }

        $students = $query->orderBy('name')->paginate(20)->withQueryString();

        // Global stats
        $stats = [
            'total_entries'   => Grade::where('is_header', false)->count(),
            'graded_students' => Grade::where('is_header', false)->distinct('user_id')->count('user_id'),
            'avg_finale'      => round(Grade::where('is_header', false)->whereNotNull('note_finale')->avg('note_finale') ?? 0, 2),
        ];

        return view('admin.grades.index', compact(
            'students', 'stats', 'classes', 'academicYears',
            'search', 'selectedClass', 'selectedYear'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────
    // STORE — bulk save grades for a class × semestre × module
    // ─────────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'class_name'          => 'required|string|max:100',
            'academic_year'       => 'required|string|max:20',
            'semestre'            => 'required|string|max:20',
            'element_pedagogique' => 'required|string|max:100',
            'grades'              => 'required|array',
            'grades.*.user_id'    => 'required|exists:users,id',
            'grades.*.note_ss1'   => 'nullable|numeric|min:0|max:20',
            'grades.*.note_ss2'   => 'nullable|numeric|min:0|max:20',
            'grades.*.note_finale'=> 'nullable|numeric|min:0|max:20',
            'grades.*.pts_jury'   => 'nullable|numeric|min:0',
            'grades.*.resultat'   => 'nullable|string|max:10',
        ]);

        $sem     = $request->semestre;
        $mod     = $request->element_pedagogique;
        $annee   = (int) explode('-', $sem)[1];
        $numMod  = array_search($mod, self::$modules) + 1;

        foreach ($request->grades as $row) {
            $userId = $row['user_id'];

            // Auto-compute note_finale if not provided
            $ss1 = isset($row['note_ss1']) && $row['note_ss1'] !== '' ? (float) $row['note_ss1'] : null;
            $ss2 = isset($row['note_ss2']) && $row['note_ss2'] !== '' ? (float) $row['note_ss2'] : null;
            $finale = isset($row['note_finale']) && $row['note_finale'] !== ''
                ? (float) $row['note_finale']
                : ($ss1 !== null && $ss2 !== null ? round(($ss1 + $ss2) / 2, 3) : $ss1 ?? $ss2);

            Grade::updateOrCreate(
                [
                    'user_id'             => $userId,
                    'semestre'            => $sem,
                    'element_pedagogique' => $mod,
                ],
                [
                    'annee'               => $annee,
                    'numero_module'       => $numMod,
                    'note_ss1'            => $ss1,
                    'note_ss2'            => $ss2,
                    'note_finale'         => $finale,
                    'pts_jury'            => isset($row['pts_jury']) && $row['pts_jury'] !== '' ? (float) $row['pts_jury'] : null,
                    'resultat'            => $row['resultat'] ?? null,
                    'is_header'           => false,
                ]
            );
        }

        return redirect()->route('admin.grades.index', [
            'class_name'          => $request->class_name,
            'academic_year'       => $request->academic_year,
            'semestre'            => $sem,
            'element_pedagogique' => $mod,
        ])->with('success', 'Notes enregistrées avec succès.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // NOTE FORM — dedicated add-note page for one student
    // ─────────────────────────────────────────────────────────────────────
    public function noteForm(int $studentId)
    {
        $student    = User::where('role', 'student')->with(['studentProfile', 'classAssignments'])->findOrFail($studentId);
        $assignment = $student->classAssignments->sortByDesc('created_at')->first();
        $modules    = self::$modules;
        $semestres  = self::$semestres;
        $resultats  = self::$resultats;

        return view('admin.grades.note_form', compact(
            'student', 'assignment', 'modules', 'semestres', 'resultats'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────
    // SHOW STUDENT — full grade sheet for one student
    // ─────────────────────────────────────────────────────────────────────
    public function showStudent(Request $request, int $studentId)
    {
        $student = User::where('role', 'student')->with(['studentProfile', 'grades' => fn($q) => $q->where('is_header', false)->orderBy('semestre')->orderBy('numero_module')])->findOrFail($studentId);

        // Class assignment for context
        $assignment = ClassAssignment::where('user_id', $studentId)->latest('created_at')->first();

        // Group grades by semestre
        $gradesBySemestre = $student->grades->groupBy('semestre');

        // Per-semestre averages
        $semestreStats = [];
        foreach ($gradesBySemestre as $sem => $rows) {
            $withNote = $rows->filter(fn($g) => $g->note_finale !== null);
            $semestreStats[$sem] = [
                'count' => $rows->count(),
                'avg'   => $withNote->count() ? round($withNote->avg('note_finale'), 2) : null,
                'pass'  => $withNote->count() ? $withNote->filter(fn($g) => $g->note_finale >= 10)->count() : 0,
            ];
        }

        $modules   = self::$modules;
        $semestres = self::$semestres;
        $resultats = self::$resultats;

        return view('admin.grades.student', compact(
            'student', 'assignment', 'gradesBySemestre', 'semestreStats',
            'modules', 'semestres', 'resultats'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────
    // STORE FOR STUDENT — add a single grade row for one student
    // ─────────────────────────────────────────────────────────────────────
    public function storeForStudent(Request $request, int $studentId)
    {
        User::where('role', 'student')->findOrFail($studentId); // 404 if not a student

        $request->validate([
            'semestre'            => 'required|string|max:20',
            'element_pedagogique' => 'required|string|max:100',
            'note_ss1'            => 'nullable|numeric|min:0|max:20',
            'note_ss2'            => 'nullable|numeric|min:0|max:20',
            'note_finale'         => 'nullable|numeric|min:0|max:20',
            'pts_jury'            => 'nullable|numeric|min:0',
            'resultat'            => 'nullable|string|max:10',
        ]);

        $sem    = $request->semestre;
        $mod    = $request->element_pedagogique;
        $annee  = (int) explode('-', $sem)[1];
        $numMod = (array_search($mod, self::$modules) !== false) ? array_search($mod, self::$modules) + 1 : 0;

        $ss1    = $request->filled('note_ss1')    ? (float) $request->note_ss1    : null;
        $ss2    = $request->filled('note_ss2')    ? (float) $request->note_ss2    : null;
        $finale = $request->filled('note_finale')
            ? (float) $request->note_finale
            : ($ss1 !== null && $ss2 !== null ? round(($ss1 + $ss2) / 2, 3) : $ss1 ?? $ss2);

        Grade::updateOrCreate(
            ['user_id' => $studentId, 'semestre' => $sem, 'element_pedagogique' => $mod],
            [
                'annee'         => $annee,
                'numero_module' => $numMod,
                'note_ss1'      => $ss1,
                'note_ss2'      => $ss2,
                'note_finale'   => $finale,
                'pts_jury'      => $request->filled('pts_jury') ? (float) $request->pts_jury : null,
                'resultat'      => $request->resultat ?: null,
                'is_header'     => false,
            ]
        );

        return redirect()->route('admin.grades.student', $studentId)
            ->with('success', 'Note enregistrée avec succès.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // EDIT — standalone full-page edit form
    // ─────────────────────────────────────────────────────────────────────
    public function edit(int $id)
    {
        $grade   = Grade::with(['user.studentProfile' => fn($q) => $q])->findOrFail($id);

        // Ensure the owner is a student
        abort_if($grade->user->role !== 'student', 404);
        $modules = self::$modules;
        $semestres = self::$semestres;
        $resultats = self::$resultats;

        // back URL: prefer student sheet
        $backUrl = url()->previous() ?: route('admin.grades.student', $grade->user_id);

        return view('admin.grades.edit', compact('grade', 'modules', 'semestres', 'resultats', 'backUrl'));
    }

    // ─────────────────────────────────────────────────────────────────────
    // UPDATE FROM FORM — handles PUT from the standalone edit page
    // ─────────────────────────────────────────────────────────────────────
    public function updateFromForm(Request $request, int $id)
    {
        $grade = Grade::with('user')->findOrFail($id);
        abort_if($grade->user->role !== 'student', 404);

        $request->validate([
            'semestre'            => 'required|string|max:20',
            'element_pedagogique' => 'required|string|max:100',
            'note_ss1'            => 'nullable|numeric|min:0|max:20',
            'note_ss2'            => 'nullable|numeric|min:0|max:20',
            'note_finale'         => 'nullable|numeric|min:0|max:20',
            'pts_jury'            => 'nullable|numeric|min:0',
            'resultat'            => 'nullable|string|max:10',
        ]);

        $sem    = $request->semestre;
        $mod    = $request->element_pedagogique;
        $annee  = (int) explode('-', $sem)[1];
        $numMod = (array_search($mod, self::$modules) !== false) ? array_search($mod, self::$modules) + 1 : $grade->numero_module;

        $ss1    = $request->filled('note_ss1')    ? (float) $request->note_ss1    : null;
        $ss2    = $request->filled('note_ss2')    ? (float) $request->note_ss2    : null;
        $finale = $request->filled('note_finale')
            ? (float) $request->note_finale
            : ($ss1 !== null && $ss2 !== null ? round(($ss1 + $ss2) / 2, 3) : $grade->note_finale);

        $grade->update([
            'semestre'            => $sem,
            'element_pedagogique' => $mod,
            'annee'               => $annee,
            'numero_module'       => $numMod,
            'note_ss1'            => $ss1,
            'note_ss2'            => $ss2,
            'note_finale'         => $finale,
            'pts_jury'            => $request->filled('pts_jury') ? (float) $request->pts_jury : null,
            'resultat'            => $request->resultat ?: null,
        ]);

        return redirect()->route('admin.grades.student', $grade->user_id)
            ->with('success', 'Note mise à jour avec succès.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // UPDATE — inline single-row edit (PATCH via fetch/JS)
    // ─────────────────────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);

        $request->validate([
            'note_ss1'    => 'nullable|numeric|min:0|max:20',
            'note_ss2'    => 'nullable|numeric|min:0|max:20',
            'note_finale' => 'nullable|numeric|min:0|max:20',
            'pts_jury'    => 'nullable|numeric|min:0',
            'resultat'    => 'nullable|string|max:10',
        ]);

        $ss1    = $request->filled('note_ss1')    ? (float) $request->note_ss1    : null;
        $ss2    = $request->filled('note_ss2')    ? (float) $request->note_ss2    : null;
        $finale = $request->filled('note_finale')
            ? (float) $request->note_finale
            : ($ss1 !== null && $ss2 !== null ? round(($ss1 + $ss2) / 2, 3) : $grade->note_finale);

        $grade->update([
            'note_ss1'    => $ss1,
            'note_ss2'    => $ss2,
            'note_finale' => $finale,
            'pts_jury'    => $request->filled('pts_jury') ? (float) $request->pts_jury : null,
            'resultat'    => $request->resultat ?? null,
        ]);

        return redirect()->back()->with('success', 'Note mise à jour.');
    }

    // ─────────────────────────────────────────────────────────────────────
    // DESTROY — delete a single grade row
    // ─────────────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        $grade = Grade::with('user')->findOrFail($id);
        abort_if($grade->user->role !== 'student', 404);
        $grade->delete();
        return redirect()->back()->with('success', 'Note supprimée.');
    }
}
