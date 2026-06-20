<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MobileAbsenceController extends Controller
{
    /**
     * GET /api/mobile/absences
     * Returns all absences for the authenticated student.
     */
    public function index(Request $request)
    {
        $absences = Absence::where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->get()
            ->map(fn ($a) => [
                'id'                   => $a->id,
                'academic_year'        => $a->academic_year,
                'class_name'           => $a->class_name,
                'date'                 => $a->date?->format('Y-m-d'),
                'time_slot'            => $a->time_slot,
                'subject'              => $a->subject,
                'status'               => $a->status,          // unjustified | justified
                'justification_reason' => $a->justification_reason,
                'comments'             => $a->comments,
                'justified_at'         => $a->justified_at?->toISOString(),
                'attachment_url'       => $a->attachment_path
                    ? url(Storage::url($a->attachment_path))
                    : null,
            ]);

        return response()->json([
            'success'  => true,
            'absences' => $absences,
        ]);
    }

    /**
     * POST /api/mobile/absences/{id}/justify
     * Submit a justification for an absence.
     *
     * multipart/form-data:
     *   reason   string  required
     *   file     file    optional  (jpeg|png|jpg|gif|pdf) max 5 MB
     */
    public function justify(Request $request, int $id)
    {
        $absence = Absence::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($absence->status === 'justified') {
            return response()->json([
                'success' => false,
                'message' => 'Cette absence est déjà justifiée.',
            ], 422);
        }

        $data = $request->validate([
            'reason' => 'required|string|max:1000',
            'file'   => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store(
                'absences/justifications/' . $request->user()->id,
                'public'
            );
        }

        $absence->update([
            'status'                => 'justified',
            'justification_reason'  => $data['reason'],
            'attachment_path'       => $path,
            'justified_at'          => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Justification soumise avec succès.',
            'absence' => [
                'id'                   => $absence->id,
                'status'               => $absence->status,
                'justification_reason' => $absence->justification_reason,
                'justified_at'         => $absence->justified_at?->toISOString(),
                'attachment_url'       => $path
                    ? url(Storage::url($path))
                    : null,
            ],
        ]);
    }
}
