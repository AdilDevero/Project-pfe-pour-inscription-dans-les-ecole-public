@extends('layouts.app')

@section('title', 'Dossier #' . $application->id)

@section('content')
<div class="container section-padding">
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <a href="{{ route('admin.dashboard') }}" style="font-weight: 600; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 10px;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Retour au tableau de bord
            </a>
            <h1 style="font-size: 2.2rem; color: var(--dark);">Dossier de Candidature #{{ $application->id }}</h1>
            <p style="color: var(--text-muted);">Soumis le {{ $application->submitted_at ? $application->submitted_at->format('d/m/Y à H:i') : $application->created_at->format('d/m/Y') }}</p>
        </div>
        <div>
            <span class="badge badge-{{ $application->status }}" style="font-size: 0.95rem; padding: 8px 16px;">
                @if($application->status === 'pending') En attente de traitement
                @elseif($application->status === 'validated') Validé / Inscrit
                @elseif($application->status === 'rejected') Rejeté
                @elseif($application->status === 'waiting_list') Sur liste d'attente
                @endif
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="split-view">
        <!-- Left Column: Student Details -->
        <div>
            <!-- Personal Info Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">1. Informations Personnelles</h3>
                </div>
                <div class="card-body">
                    <div class="student-info-section">
                        <div class="info-item">
                            <span class="info-label">Prénom (Français)</span>
                            <span class="info-value">{{ $application->studentProfile->first_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Nom (Français)</span>
                            <span class="info-value">{{ $application->studentProfile->last_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">الاسم الشخصي (العربية)</span>
                            <span class="info-value arabic">{{ $application->studentProfile->first_name_ar ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">الاسم العائلي (العربية)</span>
                            <span class="info-value arabic">{{ $application->studentProfile->last_name_ar ?? 'N/A' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Date & Lieu de Naissance</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($application->studentProfile->birth_date)->format('d/m/Y') }} à {{ $application->studentProfile->birth_place }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">CIN (Étudiant)</span>
                            <span class="info-value">{{ $application->studentProfile->cin ?? 'Non renseigné' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">N&deg; de Téléphone</span>
                            <span class="info-value">{{ $application->studentProfile->phone }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Adresse Email</span>
                            <span class="info-value">{{ $application->studentProfile->user->email }}</span>
                        </div>
                        <div class="info-item" style="grid-column: span 2;">
                            <span class="info-label">Adresse Résidentielle</span>
                            <span class="info-value">{{ $application->studentProfile->address }}, {{ $application->studentProfile->city }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parent Info Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">2. Informations du Parent / Tuteur</h3>
                </div>
                <div class="card-body">
                    <div class="student-info-section">
                        <div class="info-item">
                            <span class="info-label">Nom du Tuteur</span>
                            <span class="info-value">{{ $application->studentProfile->guardian_name }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Lien de Parenté</span>
                            <span class="info-value">{{ $application->studentProfile->guardian_relation }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">CIN du Tuteur</span>
                            <span class="info-value">{{ $application->studentProfile->guardian_cin }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Téléphone du Tuteur</span>
                            <span class="info-value">{{ $application->studentProfile->guardian_phone }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Info Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">3. Informations Scolaires & Baccalauréat</h3>
                </div>
                <div class="card-body">
                    <div class="student-info-section">
                        <div class="info-item">
                            <span class="info-label">Code Massar (CNE)</span>
                            <span class="info-value" style="font-weight: 700; color: var(--primary);">{{ $application->studentProfile->massar_code }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Filière Demandée</span>
                            <span class="info-value" style="font-weight: 700; color: var(--primary);">{{ $application->studentProfile->chosen_track }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Lycée d'Origine</span>
                            <span class="info-value">{{ $application->studentProfile->previous_school }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Année du Bac &amp; Moyenne</span>
                            <span class="info-value">Année {{ $application->studentProfile->bac_year }} | Note : <strong>{{ number_format($application->studentProfile->bac_grade, 2) }} / 20</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Document List & Action Menu -->
        <div>
            <!-- Action Actions Menu -->
            <div class="card" style="border-top: 4px solid var(--primary);">
                <div class="card-header">
                    <h3 class="card-title">Décision Administrative</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.status', $application->id) }}" method="POST" id="decision-form">
                        @csrf
                        @method('PATCH')
                        
                        <div class="form-group">
                            <label for="status">Changer le Statut</label>
                            <select name="status" id="status-select" class="input-control" onchange="toggleRejectionReason(this.value)" required>
                                <option value="pending" {{ $application->status === 'pending' ? 'selected' : '' }}>En attente de traitement</option>
                                <option value="validated" {{ $application->status === 'validated' ? 'selected' : '' }}>Valider le dossier (Accepter)</option>
                                <option value="waiting_list" {{ $application->status === 'waiting_list' ? 'selected' : '' }}>Placer sur liste d'attente</option>
                                <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejeter le dossier</option>
                            </select>
                        </div>

                        <!-- Rejection reason input (conditionally displayed) -->
                        <div class="form-group" id="rejection-reason-group" style="display: {{ $application->status === 'rejected' ? 'block' : 'none' }};">
                            <label for="rejection_reason" style="color: var(--danger);">Motif de Rejet (Obligatoire)</label>
                            <textarea name="rejection_reason" id="rejection_reason" class="input-control" rows="3" placeholder="Indiquez clairement la raison du rejet pour informer le candidat (ex: relevé de notes illisible, document manquant...)">{{ old('rejection_reason', $application->rejection_reason) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="admin_notes">Notes Internes (Administration)</label>
                            <textarea name="admin_notes" id="admin_notes" class="input-control" rows="3" placeholder="Notes visibles uniquement par l'administration...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            Enregistrer la décision
                        </button>
                    </form>
                </div>
            </div>

            <!-- Documents Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Pièces Jointes</h3>
                </div>
                <div class="card-body" style="padding: 16px;">
                    @forelse($application->documents as $doc)
                        <div class="document-item">
                            <div class="document-info">
                                <div class="document-icon">
                                    @if($doc->type === 'photo') <i data-lucide="image"></i>
                                    @elseif($doc->type === 'birth_certificate') <i data-lucide="file-text"></i>
                                    @elseif($doc->type === 'cin_copy') <i data-lucide="credit-card"></i>
                                    @elseif($doc->type === 'academic_transcript') <i data-lucide="award"></i>
                                    @else <i data-lucide="file"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="document-title" style="max-width: 160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" title="{{ $doc->file_name }}">{{ $doc->file_name }}</div>
                                    <div class="document-size" style="font-size: 0.7rem; color: var(--primary); font-weight: 700; text-transform: uppercase;">
                                        @if($doc->type === 'photo') Photo d'identité
                                        @elseif($doc->type === 'birth_certificate') Extrait Acte Naissance
                                        @elseif($doc->type === 'cin_copy') Photocopie CIN
                                        @elseif($doc->type === 'academic_transcript') Relevé de Notes
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <a href="{{ asset('storage/' . $doc->file_path) }}" class="action-link" title="Ouvrir le document dans un nouvel onglet" target="_blank">
                                <i data-lucide="external-link" style="width: 16px; height: 16px;"></i>
                            </a>
                        </div>
                    @empty
                        <p style="text-align: center; color: var(--text-muted); font-size: 0.9rem; padding: 15px;">Aucun document téléchargé.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleRejectionReason(status) {
        const group = document.getElementById('rejection-reason-group');
        const reasonInput = document.getElementById('rejection_reason');
        if (status === 'rejected') {
            group.style.display = 'block';
            reasonInput.setAttribute('required', 'required');
        } else {
            group.style.display = 'none';
            reasonInput.removeAttribute('required');
        }
    }
</script>
@endsection
