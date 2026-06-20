<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Http\Request;

class AdminDocumentController extends Controller
{
    /**
     * GET /api/admin/documents
     * List all document requests (admin only).
     */
    public function index()
    {
        $requests = DocumentRequest::with('user:id,name,email')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($r) => [
                'id'            => $r->id,
                'user'          => $r->user ? ['id' => $r->user->id, 'name' => $r->user->name, 'email' => $r->user->email] : null,
                'document_type' => $r->document_type,
                'delivery_mode' => $r->delivery_mode,
                'copies'        => $r->copies,
                'status'        => $r->status,
                'admin_notes'   => $r->admin_notes,
                'created_at'    => $r->created_at,
                'updated_at'    => $r->updated_at,
            ]);

        return response()->json(['success' => true, 'requests' => $requests]);
    }

    /**
     * PATCH /api/admin/documents/{id}/status
     * Update the status of a document request.
     *
     * Body: { "status": "processing"|"ready"|"delivered", "admin_notes": "..." }
     */
    public function updateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status'      => 'required|in:pending,processing,ready,delivered',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $doc = DocumentRequest::findOrFail($id);
        $doc->status      = $data['status'];
        $doc->admin_notes = $data['admin_notes'] ?? $doc->admin_notes;

        // Stamp ready_at the first time the document becomes ready
        if ($data['status'] === 'ready' && $doc->ready_at === null) {
            $doc->ready_at = now();
        }

        $doc->save();

        return response()->json([
            'success' => true,
            'request' => $doc,
        ]);
    }

    /**
     * PATCH /api/admin/documents/{id}/ready
     * Convenience shortcut — mark a document as ready in one call.
     */
    public function markReady(Request $request, int $id)
    {
        $request->merge(['status' => 'ready']);
        return $this->updateStatus($request, $id);
    }
}
