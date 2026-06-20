@extends('layouts.app')

@section('title', 'Tableau de Bord Candidat')

@section('content')
<div class="container section-padding">
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 2.2rem; color: var(--primary);">Espace Candidat</h1>
            <p style="color: var(--text-muted);">Suivez l'état d'avancement de votre dossier d'inscription en temps réel.</p>
        </div>
        <div>
            @if($application && $application->status === 'validated')
                <a href="{{ route('student.receipt') }}" class="btn btn-primary" style="background-color: var(--success);" target="_blank">
                    <i data-lucide="printer"></i> Télécharger le Reçu d'Inscription
                </a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid-2-1">
        <!-- Left Column: Timeline Status -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Statut de la Candidature</h3>
                    @if($application)
                        <span class="badge badge-{{ $application->status }}">
                            @if($application->status === 'pending') En attente
                            @elseif($application->status === 'validated') Validé
                            @elseif($application->status === 'rejected') Rejeté
                            @elseif($application->status === 'waiting_list') Liste d'attente
                            @endif
                        </span>
                    @endif
                </div>
                <div class="card-body">
                    <!-- Tracker Timeline -->
                    <div class="timeline-tracker">
                        <!-- Step 1: Submission -->
                        <div class="timeline-node success">
                            <div class="timeline-node-circle">
                                <i data-lucide="check" style="width: 18px; height: 18px;"></i>
                            </div>
                            <div class="timeline-node-content">
                                <h4 style="color: var(--success); font-weight: 700;">Étape 1 : Dossier Soumis</h4>
                                <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;">
                                    Votre demande a été enregistrée le {{ $application->submitted_at ? $application->submitted_at->format('d/m/Y à H:i') : $application->created_at->format('d/m/Y') }}.
                                </p>
                            </div>
                        </div>

                        <!-- Step 2: Under Review -->
                        <div class="timeline-node {{ $application->status !== 'pending' ? 'success' : 'active' }}">
                            <div class="timeline-node-circle">
                                @if($application->status !== 'pending')
                                    <i data-lucide="check" style="width: 18px; height: 18px;"></i>
                                @else
                                    <i data-lucide="loader" style="width: 18px; height: 18px; animation: spin 2s linear infinite;"></i>
                                @endif
                            </div>
                            <div class="timeline-node-content">
                                <h4 style="color: {{ $application->status !== 'pending' ? 'var(--success)' : 'var(--primary)' }}; font-weight: 700;">Étape 2 : Traitement Administratif</h4>
                                <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;">
                                    @if($application->status !== 'pending')
                                        Dossier vérifié par le secrétariat général le {{ $application->reviewed_at ? $application->reviewed_at->format('d/m/Y') : '' }}.
                                    @else
                                        Votre dossier est actuellement en cours de vérification par les services administratifs.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Step 3: Final Decision -->
                        @if($application->status === 'pending')
                            <div class="timeline-node">
                                <div class="timeline-node-circle">
                                    <i data-lucide="circle" style="width: 18px; height: 18px;"></i>
                                </div>
                                <div class="timeline-node-content">
                                    <h4>Étape 3 : Décision Académique</h4>
                                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 4px;">
                                        La décision finale sera affichée après validation complète des documents.
                                    </p>
                                </div>
                            </div>
                        @elseif($application->status === 'validated')
                            <div class="timeline-node success">
                                <div class="timeline-node-circle">
                                    <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                                </div>
                                <div class="timeline-node-content" style="border-left: 4px solid var(--success);">
                                    <h4 style="color: var(--success); font-weight: 700;">Étape 3 : Candidature Validée</h4>
                                    <p style="font-size: 0.9rem; margin-top: 8px;">
                                        Félicitations! Votre préinscription à la filière <strong>{{ $profile->chosen_track }}</strong> a été validée avec succès.
                                    </p>
                                    @if($application->admin_notes)
                                        <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 8px; border-left: 2px solid var(--success); padding-left: 10px; font-style: italic;">
                                            Note de l'administration : "{{ $application->admin_notes }}"
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @elseif($application->status === 'waiting_list')
                            <div class="timeline-node info">
                                <div class="timeline-node-circle">
                                    <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                                </div>
                                <div class="timeline-node-content" style="border-left: 4px solid var(--info);">
                                    <h4 style="color: var(--info); font-weight: 700;">Étape 3 : Placé sur Liste d'Attente</h4>
                                    <p style="font-size: 0.9rem; margin-top: 8px;">
                                        Votre dossier remplit les conditions, mais vous êtes actuellement sur la liste d'attente en raison du nombre limité de places disponibles dans la filière <strong>{{ $profile->chosen_track }}</strong>.
                                    </p>
                                    @if($application->admin_notes)
                                        <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 8px; border-left: 2px solid var(--info); padding-left: 10px; font-style: italic;">
                                            Note de l'administration : "{{ $application->admin_notes }}"
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @elseif($application->status === 'rejected')
                            <div class="timeline-node danger">
                                <div class="timeline-node-circle">
                                    <i data-lucide="x-circle" style="width: 18px; height: 18px;"></i>
                                </div>
                                <div class="timeline-node-content" style="border-left: 4px solid var(--danger);">
                                    <h4 style="color: var(--danger); font-weight: 700;">Étape 3 : Candidature Rejetée</h4>
                                    <p style="font-size: 0.9rem; margin-top: 8px;">
                                        Désolé, votre dossier d'inscription a été rejeté par le comité d'admission.
                                    </p>
                                    <div style="background-color: var(--danger-light); padding: 12px; border-radius: var(--radius-sm); border: 1px solid rgba(198, 40, 40, 0.1); margin-top: 10px;">
                                        <span style="font-size: 0.8rem; font-weight: 700; color: var(--danger); text-transform: uppercase; display: block;">Motif de rejet :</span>
                                        <p style="font-size: 0.85rem; color: var(--danger); font-weight: 500;">
                                            {{ $application->rejection_reason }}
                                        </p>
                                    </div>
                                    <div style="margin-top: 15px;">
                                        <a href="{{ route('student.apply') }}" class="btn btn-primary btn-block" style="background-color: var(--primary);">
                                            <i data-lucide="edit-3"></i> Corriger mon dossier & Soumettre à nouveau
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Profile Details -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Résumé du Dossier</h3>
                    <a href="{{ route('student.apply') }}" class="action-link" title="Modifier les informations" style="width: auto; height: auto; padding: 6px 12px; border-radius: var(--radius-sm); font-size: 0.8rem; font-weight: 600;">
                        <i data-lucide="edit" style="width:14px;height:14px;vertical-align:middle;margin-right:4px;"></i> Modifier
                    </a>
                </div>
                <div class="card-body">
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight:600; text-transform:uppercase; display:block;">Nom Complet</span>
                            <span style="font-weight:600; color: var(--dark);">{{ $profile->first_name }} {{ $profile->last_name }}</span>
                            <span style="direction: rtl; text-align: right; display: block; font-size: 1.05rem; font-weight:600; color: var(--primary);">{{ $profile->first_name_ar }} {{ $profile->last_name_ar }}</span>
                        </div>
                        <hr style="border: 0; border-top: 1px solid var(--border);">
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight:600; text-transform:uppercase; display:block;">Code Massar</span>
                            <span style="font-weight:600; color: var(--dark);">{{ $profile->massar_code }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight:600; text-transform:uppercase; display:block;">CIN</span>
                            <span style="font-weight:600; color: var(--dark);">{{ $profile->cin ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight:600; text-transform:uppercase; display:block;">Filière Demandée</span>
                            <span style="font-weight:700; color: var(--primary);">{{ $profile->chosen_track }}</span>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight:600; text-transform:uppercase; display:block;">Moyenne du l'année precedente</span>
                            <span style="font-weight:600; color: var(--dark);">{{ number_format($profile->bac_grade, 2) }} / 20</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Uploaded list -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pièces Jointes</h3>
                </div>
                <div class="card-body" style="padding: 16px;">
                    @if($application && $application->documents->count() > 0)
                        @foreach($application->documents as $doc)
                            <div class="document-item" style="padding: 10px; margin-bottom: 8px;">
                                <div class="document-info" style="gap: 8px;">
                                    <div class="document-icon" style="font-size: 1.2rem;">
                                        @if($doc->type === 'photo') <i data-lucide="image" style="width:18px;height:18px;"></i>
                                        @elseif($doc->type === 'birth_certificate') <i data-lucide="file-text" style="width:18px;height:18px;"></i>
                                        @else <i data-lucide="file" style="width:18px;height:18px;"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <span class="document-title" style="font-size: 0.8rem; display:block; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $doc->file_name }}</span>
                                        <span class="document-size" style="font-size: 0.7rem; text-transform: uppercase; color: var(--primary); font-weight: 700;">
                                            @if($doc->type === 'photo') Photo d'identité
                                            @elseif($doc->type === 'birth_certificate') Extrait de Naissance
                                            @elseif($doc->type === 'cin_copy') Photocopie CIN
                                            @elseif($doc->type === 'academic_transcript') Relevé de notes
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ asset('storage/' . $doc->file_path) }}" class="action-link" style="width:28px;height:28px;" target="_blank">
                                    <i data-lucide="external-link" style="width:14px;height:14px;"></i>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p style="color: var(--text-muted); font-size: 0.85rem; text-align: center; padding: 10px;">Aucun document téléchargé.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection
