<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class MobileGradeController extends Controller
{
    /**
     * GET /api/mobile/grades
     * Returns all grades grouped by semestre for the authenticated user.
     */
    public function index(Request $request)
    {
        $grades = Grade::where('user_id', $request->user()->id)
            ->orderBy('semestre')
            ->orderBy('numero_module')
            ->get();

        // Group by semestre
        $grouped = $grades->groupBy('semestre')->map(function ($rows, $semestre) {
            $header  = $rows->firstWhere('is_header', true);
            $modules = $rows->where('is_header', false)->values();

            return [
                'semestre'    => $semestre,
                'annee'       => $rows->first()->annee,
                'note_finale' => $header?->note_finale,
                'resultat'    => $header?->resultat,
                'modules'     => $modules->map(fn ($r) => [
                    'id'                   => $r->id,
                    'numero_module'        => $r->numero_module,
                    'element_pedagogique'  => $r->element_pedagogique,
                    'note_ss1'             => $r->note_ss1,
                    'note_ss2'             => $r->note_ss2,
                    'note_finale'          => $r->note_finale,
                    'resultat'             => $r->resultat,
                    'pts_jury'             => $r->pts_jury,
                    'is_header'            => $r->is_header,
                    'reclamation_status'   => $r->reclamation_status,
                    'note_trouvee'         => $r->note_trouvee,
                    'reponse'              => $r->reponse,
                ]),
            ];
        })->values();

        return response()->json(['success' => true, 'semestres' => $grouped]);
    }
}
