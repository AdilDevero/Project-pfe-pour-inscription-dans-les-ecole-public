@extends('layouts.app')

@section('title', 'Administration')

@section('content')
<div class="container section-padding">
    <div style="margin-bottom: 30px;">
        <h1 style="font-size: 2.2rem; color: var(--primary);">Espace d'Administration</h1>
        <p style="color: var(--text-muted);">Gérez les demandes d'inscription, vérifiez les pièces jointes et validez les dossiers.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Metrics Row -->
    <section class="admin-metrics">
        <div class="metric-card m-total">
            <div class="metric-info">
                <h4>Total Dossiers</h4>
                <div class="number">{{ $stats['total'] }}</div>
            </div>
            <div class="metric-icon"><i data-lucide="folder"></i></div>
        </div>
        <div class="metric-card m-pending">
            <div class="metric-info">
                <h4>En attente</h4>
                <div class="number" style="color: var(--warning);">{{ $stats['pending'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--warning);"><i data-lucide="loader"></i></div>
        </div>
        <div class="metric-card m-validated">
            <div class="metric-info">
                <h4>Validés</h4>
                <div class="number" style="color: var(--success);">{{ $stats['validated'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--success);"><i data-lucide="check-circle-2"></i></div>
        </div>
        <div class="metric-card m-waiting_list">
            <div class="metric-info">
                <h4>Liste d'attente</h4>
                <div class="number" style="color: var(--info);">{{ $stats['waiting_list'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--info);"><i data-lucide="clock"></i></div>
        </div>
        <div class="metric-card m-rejected">
            <div class="metric-info">
                <h4>Rejetés</h4>
                <div class="number" style="color: var(--danger);">{{ $stats['rejected'] }}</div>
            </div>
            <div class="metric-icon" style="color: var(--danger);"><i data-lucide="x-circle"></i></div>
        </div>
    </section>

    <!-- Filter & Search Bar -->
    <section class="filter-bar">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="filter-form">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="search">Rechercher</label>
                <input type="text" name="search" id="search" class="input-control" value="{{ request('search') }}" placeholder="Nom, CIN, Massar...">
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status">Statut</label>
                <select name="status" id="status" class="input-control">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="validated" {{ request('status') === 'validated' ? 'selected' : '' }}>Validé</option>
                    <option value="waiting_list" {{ request('status') === 'waiting_list' ? 'selected' : '' }}>Liste d'attente</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejeté</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="track">Filière</label>
                <select name="track" id="track" class="input-control">
                    <option value="">Toutes les filières</option>
                    @foreach($tracks as $track)
                        <option value="{{ $track }}" {{ request('track') === $track ? 'selected' : '' }}>{{ $track }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex-grow:1; padding:12px;">
                    Filtrer
                </button>
                @if(request()->anyFilled(['search', 'status', 'track']))
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="padding:12px; display:inline-flex; align-items:center; justify-content:center;" title="Réinitialiser">
                        <i data-lucide="rotate-ccw" style="width:18px;height:18px;"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Applications Table -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Candidat</th>
                    <th>Massar / CIN</th>
                    <th>Moyenne de l'année précédente</th>
                    <th>Filière Demandée</th>
                    <th>Date de Soumission</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: var(--dark);">
                                {{ $app->studentProfile->first_name }} {{ $app->studentProfile->last_name }}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">
                                {{ $app->studentProfile->user->email }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">{{ $app->studentProfile->massar_code }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">CIN: {{ $app->studentProfile->cin ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ number_format($app->studentProfile->bac_grade, 2) }}</span> / 20
                        </td>
                        <td style="font-weight: 500; color: var(--primary);">
                            {{ $app->studentProfile->chosen_track }}
                        </td>
                        <td>
                            {{ $app->submitted_at ? $app->submitted_at->format('d/m/Y H:i') : $app->created_at->format('d/m/Y') }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $app->status }}">
                                @if($app->status === 'pending') En attente
                                @elseif($app->status === 'validated') Validé
                                @elseif($app->status === 'rejected') Rejeté
                                @elseif($app->status === 'waiting_list') Liste d'attente
                                @endif
                            </span>
                        </td>
                        <td>
                            <div class="action-links">
                                <a href="{{ route('admin.show', $app->id) }}" class="action-link" title="Traiter le dossier">
                                    <i data-lucide="eye" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 40px;">
                            <i data-lucide="inbox" style="width: 48px; height: 48px; display:block; margin: 0 auto 10px auto; color: var(--border);"></i>
                            Aucun dossier d'inscription ne correspond à vos critères de recherche.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Custom Pagination -->
    @if($applications->hasPages())
        <div class="pagination-wrapper" style="margin-top: 24px; display:flex; justify-content:space-between; align-items:center; background-color:white; padding:16px 20px; border-radius:var(--radius); border:1px solid var(--border);">
            <div style="font-size: 0.9rem; color: var(--text-muted);">
                Affichage de {{ $applications->firstItem() ?? 0 }} à {{ $applications->lastItem() ?? 0 }} sur {{ $applications->total() }} dossiers
            </div>
            <div style="display: flex; gap: 8px;">
                @if($applications->onFirstPage())
                    <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 8px 16px; font-size: 0.85rem;">Précédent</span>
                @else
                    <a href="{{ $applications->previousPageUrl() }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">Précédent</a>
                @endif

                @if($applications->hasMorePages())
                    <a href="{{ $applications->nextPageUrl() }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor: not-allowed; opacity: 0.5; padding: 8px 16px; font-size: 0.85rem; background-color: var(--primary-dark);">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
