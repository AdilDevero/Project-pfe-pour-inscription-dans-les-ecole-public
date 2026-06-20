<?php

namespace App\Http\Controllers;

use App\Models\Convocation;
use Illuminate\Http\Request;

class MobileConvocationController extends Controller
{
    /**
     * GET /api/mobile/convocations
     * Returns all convocations for the authenticated student.
     *
     * Response shape:
     * {
     *   "success": true,
     *   "convocations": [
     *     {
     *       "id": 1,
     *       "group_name": "Groupe A",
     *       "exam_session": "Printemps 2026",
     *       "exam_location": "Salle 12",
     *       "modules": [
     *         { "name": "Mathématiques", "exam_date": "2026-07-15", "heure": "09:00" },
     *         ...
     *       ]
     *     }
     *   ]
     * }
     */
    public function index(Request $request)
    {
        $convocations = Convocation::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($c) => [
                'id'            => $c->id,
                'group_name'    => $c->group_name,
                'exam_session'  => $c->exam_session,
                'exam_location' => $c->exam_location,
                'modules'       => $c->modules ?? [],
            ]);

        return response()->json([
            'success'       => true,
            'convocations'  => $convocations,
        ]);
    }
}
