<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MobileDocumentController extends Controller
{
    public function index(Request $request)
    {
        $requests = DocumentRequest::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')->get();
        return response()->json(['success' => true, 'requests' => $requests]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'document_type' => 'required|string|in:attestation_inscription,releve_notes,certificat_scolarite,recepisse_candidature',
            'purpose'       => 'nullable|string|max:500',
            'delivery_mode' => 'required|string|in:pickup,email,post',
            'copies'        => 'required|integer|min:1|max:10',
        ]);
        $doc = DocumentRequest::create([
            'user_id'       => $request->user()->id,
            'document_type' => $data['document_type'],
            'purpose'       => $data['purpose'] ?? null,
            'delivery_mode' => $data['delivery_mode'],
            'copies'        => $data['copies'],
            'status'        => 'pending',
        ]);
        return response()->json(['success' => true, 'request' => $doc], 201);
    }

    public function destroy(Request $request, int $id)
    {
        $doc = DocumentRequest::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')->firstOrFail();
        $doc->delete();
        return response()->json(['success' => true]);
    }

    public function download(Request $request, int $id)
    {
        $docRequest = DocumentRequest::with(['user.studentProfile'])
            ->where('id', $id)->where('user_id', $request->user()->id)->firstOrFail();

        if ($docRequest->status !== 'ready') {
            return response()->json(['success'=>false,'message'=>"Le document n'est pas encore prêt."], 403);
        }

        $pdf = Pdf::loadView('admin.document_request_pdf', compact('docRequest'))
            ->setPaper('A4', 'portrait')
            ->setOptions(['isHtml5ParserEnabled'=>true,'isRemoteEnabled'=>false,'defaultFont'=>'DejaVu Sans','dpi'=>150]);

        $docLabels = [
            'attestation_inscription' => 'Attestation_Inscription',
            'releve_notes'            => 'Releve_Notes',
            'certificat_scolarite'    => 'Certificat_Scolarite',
            'recepisse_candidature'   => 'Recepisse_Candidature',
        ];
        $typeLabel   = $docLabels[$docRequest->document_type] ?? 'Document';
        $studentName = $docRequest->user->studentProfile
            ? strtoupper($docRequest->user->studentProfile->last_name)
            : str_replace(' ', '_', $docRequest->user->name);
        $filename = $typeLabel.'_'.$studentName.'_'.now()->format('Ymd').'.pdf';
        return $pdf->download($filename);
    }
}