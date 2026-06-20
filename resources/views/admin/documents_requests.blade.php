@extends('layouts.app')

@section('title', 'Demandes de Documents')

@section('content')
<div class="container section-padding">

    {{-- Page Header --}}
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <a href="{{ route('admin.dashboard') }}" style="font-weight: 600; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 10px;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Retour au tableau de bord
            </a>
            <h1 style="font-size: 2.2rem; color: var(--primary);">Demandes de Documents</h1>
            <p style="color: var(--text-muted);">Gérez toutes les demandes de documents des étudiants (attestations, relevés de notes, etc.).</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Statistics Cards --}}
    <section class="admin-metrics" style="margin-bottom: 30px;">
        <div class="metric-card m-total">
            <div class="metric-info">
                <h4>Total Demandes</h4>
                <div class="number">{{ $stats['total'] }}</div>
            </div>
            <div class="metric-icon"><i data-lucide="file-text"></i></div>
        </div>

        <div class="metric-card m-pending">
            <div class="metric-info">
                <h4>En attente</h4>
                <div class="number" style="color: var(--warning);">{{ $stats['pending'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--warning);"><i data-lucide="clock"></i></div>
        </div>

        <div class="metric-card m-waiting_list">
            <div class="metric-info">
                <h4>En traitement</h4>
                <div class="number" style="color: var(--info);">{{ $stats['processing'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--info);"><i data-lucide="loader"></i></div>
        </div>

        <div class="metric-card m-validated">
            <div class="metric-info">
                <h4>Prêts</h4>
                <div class="number" style="color: var(--success);">{{ $stats['ready'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--success);"><i data-lucide="check-circle-2"></i></div>
        </div>

        <div class="metric-card m-rejected">
            <div class="metric-info">
                <h4>Livrés</h4>
                <div class="number" style="color: #6366f1;">{{ $stats['delivered'] }}</div>
            </div>
            <div class="metric-icon" style="color: #6366f1;"><i data-lucide="package-check"></i></div>
        </div>
    </section>

    {{-- Filter & Search Bar --}}
    <section class="filter-bar">
        <form action="{{ route('admin.document_requests') }}" method="GET" class="filter-form">

            <div class="form-group" style="margin-bottom: 0;">
                <label for="search">Rechercher</label>
                <input type="text" name="search" id="search" class="input-control"
                       value="{{ request('search') }}" placeholder="Nom ou email de l'étudiant...">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="status">Statut</label>
                <select name="status" id="status" class="input-control">
                    <option value="">Tous les statuts</option>
                    <option value="pending"    {{ request('status') === 'pending'    ? 'selected' : '' }}>En attente</option>
                    <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>En traitement</option>
                    <option value="ready"      {{ request('status') === 'ready'      ? 'selected' : '' }}>Prêt</option>
                    <option value="delivered"  {{ request('status') === 'delivered'  ? 'selected' : '' }}>Livré</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="document_type">Type de document</label>
                <select name="document_type" id="document_type" class="input-control">
                    <option value="">Tous les types</option>
                    <option value="attestation_inscription" {{ request('document_type') === 'attestation_inscription' ? 'selected' : '' }}>Attestation d'inscription</option>
                    <option value="releve_notes"            {{ request('document_type') === 'releve_notes'            ? 'selected' : '' }}>Relevé de notes</option>
                    <option value="certificat_scolarite"    {{ request('document_type') === 'certificat_scolarite'    ? 'selected' : '' }}>Certificat de scolarité</option>
                    <option value="autre"                   {{ request('document_type') === 'autre'                   ? 'selected' : '' }}>Autre</option>
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex-grow:1; padding:12px;">
                    Filtrer
                </button>
                @if(request()->anyFilled(['search', 'status', 'document_type']))
                    <a href="{{ route('admin.document_requests') }}" class="btn btn-secondary"
                       style="padding:12px; display:inline-flex; align-items:center; justify-content:center;" title="Réinitialiser">
                        <i data-lucide="rotate-ccw" style="width:18px;height:18px;"></i>
                    </a>
                @endif
            </div>

        </form>
    </section>

    {{-- Requests Table --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Étudiant</th>
                    <th>Type de Document</th>
                    <th>Motif</th>
                    <th>Livraison</th>
                    <th>Copies</th>
                    <th>Date de Demande</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        {{-- ID --}}
                        <td style="color: var(--text-muted); font-size: 0.85rem;">#{{ $req->id }}</td>

                        {{-- Student --}}
                        <td>
                            <div style="font-weight: 600; color: var(--dark);">{{ $req->user->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $req->user->email }}</div>
                        </td>

                        {{-- Document type --}}
                        <td>
                            @php
                                $docLabels = [
                                    'attestation_inscription' => ['label' => "Attestation d'inscription", 'icon' => 'file-badge'],
                                    'releve_notes'            => ['label' => 'Relevé de notes',            'icon' => 'award'],
                                    'certificat_scolarite'    => ['label' => 'Certificat de scolarité',    'icon' => 'graduation-cap'],
                                ];
                                $docInfo = $docLabels[$req->document_type]
                                    ?? ['label' => ucwords(str_replace('_', ' ', $req->document_type)), 'icon' => 'file'];
                            @endphp
                            <div style="display:inline-flex; align-items:center; gap:6px;">
                                <i data-lucide="{{ $docInfo['icon'] }}" style="width:15px;height:15px;color:var(--primary);flex-shrink:0;"></i>
                                <span style="font-weight:500;">{{ $docInfo['label'] }}</span>
                            </div>
                        </td>

                        {{-- Purpose --}}
                        <td style="color: var(--text-muted); font-size: 0.85rem; max-width:180px;">
                            {{ $req->purpose ? \Illuminate\Support\Str::limit($req->purpose, 55) : '—' }}
                        </td>

                        {{-- Delivery mode --}}
                        <td>
                            @php
                                $deliveryMap = [
                                    'pickup' => ['label' => 'Retrait',  'icon' => 'store'],
                                    'email'  => ['label' => 'E-mail',   'icon' => 'mail'],
                                    'post'   => ['label' => 'Courrier', 'icon' => 'send'],
                                ];
                                $dm = $deliveryMap[$req->delivery_mode] ?? ['label' => $req->delivery_mode, 'icon' => 'package'];
                            @endphp
                            <span style="display:inline-flex;align-items:center;gap:5px;font-size:0.85rem;">
                                <i data-lucide="{{ $dm['icon'] }}" style="width:14px;height:14px;"></i>
                                {{ $dm['label'] }}
                            </span>
                        </td>

                        {{-- Copies --}}
                        <td style="text-align:center;font-weight:600;">{{ $req->copies }}</td>

                        {{-- Date --}}
                        <td>{{ $req->created_at->format('d/m/Y H:i') }}</td>

                        {{-- Status badge --}}
                        <td>
                            @php
                                $statusMap = [
                                    'pending'    => ['label' => 'En attente',    'class' => 'badge-pending'],
                                    'processing' => ['label' => 'En traitement', 'class' => 'badge-waiting_list'],
                                    'ready'      => ['label' => 'Prêt',          'class' => 'badge-validated'],
                                    'delivered'  => ['label' => 'Livré',         'class' => 'badge-rejected'],
                                ];
                                $s = $statusMap[$req->status] ?? ['label' => $req->status, 'class' => 'badge-pending'];
                            @endphp
                            <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>

                        {{-- Action --}}
                        <td>
                            <div class="action-links" style="display:flex;gap:8px;align-items:center;">
                                {{-- Status update button --}}
                                <button type="button"
                                    class="action-link"
                                    title="Mettre à jour le statut"
                                    onclick="openStatusModal({{ $req->id }}, '{{ $req->status }}', '{{ addslashes($req->user->name) }}', '{{ addslashes($req->admin_notes ?? '') }}')">
                                    <i data-lucide="settings-2" style="width:16px;height:16px;"></i>
                                </button>

                                {{-- PDF icon — always visible, active only when ready --}}
                                @if($req->status === 'ready')
                                    <a href="{{ route('admin.document_request.download', $req->id) }}"
                                       class="action-link"
                                       title="Télécharger le PDF officiel"
                                       target="_blank"
                                       style="display:inline-flex;align-items:center;justify-content:center;
                                              width:32px;height:32px;border-radius:6px;
                                              color:var(--danger);background:#fff0f0;border:1px solid #fca5a5;
                                              transition:var(--transition);"
                                       onmouseover="this.style.background='#fee2e2'"
                                       onmouseout="this.style.background='#fff0f0'">
                                        <i data-lucide="file-text" style="width:16px;height:16px;"></i>
                                    </a>
                                @else
                                    <span title="Document pas encore prêt (statut : {{ $req->status }})"
                                          style="display:inline-flex;align-items:center;justify-content:center;
                                                 width:32px;height:32px;border-radius:6px;
                                                 color:#cbd5e1;background:#f8fafc;border:1px solid #e2e8f0;
                                                 cursor:not-allowed;">
                                        <i data-lucide="file-text" style="width:16px;height:16px;"></i>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; color:var(--text-muted); padding:50px;">
                            <i data-lucide="inbox" style="width:48px;height:48px;display:block;margin:0 auto 12px auto;color:var(--border);"></i>
                            Aucune demande de document ne correspond à vos critères.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($requests->hasPages())
        <div class="pagination-wrapper" style="margin-top:24px;display:flex;justify-content:space-between;align-items:center;background-color:white;padding:16px 20px;border-radius:var(--radius);border:1px solid var(--border);">
            <div style="font-size:0.9rem;color:var(--text-muted);">
                Affichage de {{ $requests->firstItem() ?? 0 }} à {{ $requests->lastItem() ?? 0 }} sur {{ $requests->total() }} demandes
            </div>
            <div style="display:flex;gap:8px;">
                @if($requests->onFirstPage())
                    <span class="btn btn-secondary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;">Précédent</span>
                @else
                    <a href="{{ $requests->previousPageUrl() }}" class="btn btn-secondary" style="padding:8px 16px;font-size:0.85rem;">Précédent</a>
                @endif

                @if($requests->hasMorePages())
                    <a href="{{ $requests->nextPageUrl() }}" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;background-color:var(--primary-dark);">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>

{{-- ─── Status-update Modal ─────────────────────────────────────────────── --}}
<div id="status-modal"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:var(--radius);padding:32px;width:100%;max-width:460px;
                box-shadow:0 20px 60px rgba(0,0,0,0.2);position:relative;">

        <button onclick="closeStatusModal()"
                style="position:absolute;top:16px;right:16px;background:none;border:none;cursor:pointer;color:var(--text-muted);">
            <i data-lucide="x" style="width:20px;height:20px;"></i>
        </button>

        <h3 style="margin-bottom:4px;color:var(--dark);">Mettre à jour le statut</h3>
        <p id="modal-student-name" style="color:var(--text-muted);font-size:0.9rem;margin-bottom:22px;"></p>

        <form id="status-modal-form" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="modal-status">Nouveau Statut</label>
                <select name="status" id="modal-status" class="input-control" required>
                    <option value="pending">En attente</option>
                    <option value="processing">En traitement</option>
                    <option value="ready">Prêt à retirer / livrer</option>
                    <option value="delivered">Livré</option>
                </select>
            </div>

            <div class="form-group">
                <label for="modal-notes">Notes administratives <span style="color:var(--text-muted);font-weight:400;">(optionnel)</span></label>
                <textarea name="admin_notes" id="modal-notes" class="input-control" rows="3"
                    placeholder="Instructions ou précisions pour l'étudiant..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Enregistrer</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openStatusModal(id, currentStatus, studentName, adminNotes) {
        document.getElementById('status-modal-form').action = '/admin/document-request/' + id + '/status';
        document.getElementById('modal-status').value       = currentStatus;
        document.getElementById('modal-student-name').textContent = 'Demande de : ' + studentName;
        document.getElementById('modal-notes').value        = adminNotes;
        const modal = document.getElementById('status-modal');
        modal.style.display = 'flex';
        lucide.createIcons();
    }

    function closeStatusModal() {
        document.getElementById('status-modal').style.display = 'none';
    }

    document.getElementById('status-modal').addEventListener('click', function(e) {
        if (e.target === this) closeStatusModal();
    });
</script>
@endsection
