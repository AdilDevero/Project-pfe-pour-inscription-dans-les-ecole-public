@extends('layouts.app')

@section('title', 'Documents — Administration')

@section('content')
<div class="container section-padding">

    {{-- Page header --}}
    <div style="margin-bottom: 30px; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size: 2.2rem; color: var(--primary); margin-bottom:4px;">Pièces Justificatives</h1>
            <p style="color: var(--text-muted);">Documents soumis par les candidats lors de leur demande d'inscription.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px;">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Retour au tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <section class="admin-metrics" style="margin-bottom:30px;">
        <div class="metric-card m-total">
            <div class="metric-info">
                <h4>Total Documents</h4>
                <div class="number">{{ $documents->total() }}</div>
            </div>
            <div class="metric-icon"><i data-lucide="file-text"></i></div>
        </div>
        @foreach($types as $type)
        <div class="metric-card">
            <div class="metric-info">
                <h4>{{ ucfirst(str_replace('_', ' ', $type)) }}</h4>
                <div class="number" style="color: var(--primary);">
                    {{ \App\Models\Document::where('type', $type)->count() }}
                </div>
            </div>
            <div class="metric-icon" style="color: var(--primary);"><i data-lucide="file"></i></div>
        </div>
        @endforeach
    </section>

    {{-- Filters --}}
    <section class="filter-bar" style="margin-bottom:24px;">
        <form action="{{ route('admin.documents') }}" method="GET" class="filter-form">
            <div class="form-group" style="margin-bottom:0;">
                <label for="search">Rechercher</label>
                <input type="text" name="search" id="search" class="input-control"
                    value="{{ request('search') }}"
                    placeholder="Nom, prénom, code Massar...">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label for="type">Type de document</label>
                <select name="type" id="type" class="input-control">
                    <option value="">Tous les types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="flex-grow:1; padding:12px;">
                    Filtrer
                </button>
                @if(request()->anyFilled(['search', 'type']))
                    <a href="{{ route('admin.documents') }}" class="btn btn-secondary"
                        style="padding:12px; display:inline-flex; align-items:center; justify-content:center;" title="Réinitialiser">
                        <i data-lucide="rotate-ccw" style="width:18px;height:18px;"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    {{-- Table --}}
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Candidat</th>
                    <th>Code Massar</th>
                    <th>Type de Document</th>
                    <th>Nom du fichier</th>
                    <th>Dossier d'inscription</th>
                    <th>Date d'ajout</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    @php
                        $profile = $doc->enrollmentApplication->studentProfile ?? null;
                        $appId   = $doc->enrollment_application_id;
                    @endphp
                    <tr>
                        <td style="color:var(--text-muted); font-size:.85rem;">{{ $doc->id }}</td>
                        <td>
                            @if($profile)
                                <div style="font-weight:600; color:var(--dark);">
                                    {{ $profile->first_name }} {{ $profile->last_name }}
                                </div>
                                <div style="font-size:.8rem; color:var(--text-muted);">
                                    {{ $profile->user->email ?? '—' }}
                                </div>
                            @else
                                <span style="color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td style="font-weight:500;">
                            {{ $profile->massar_code ?? '—' }}
                        </td>
                        <td>
                            <span class="badge" style="background:var(--primary-light, #eef2ff); color:var(--primary); padding:4px 10px; border-radius:20px; font-size:.8rem; font-weight:600; text-transform:capitalize;">
                                {{ str_replace('_', ' ', $doc->type) }}
                            </span>
                        </td>
                        <td style="font-size:.85rem; color:var(--dark); word-break:break-all;">
                            {{ $doc->file_name }}
                        </td>
                        <td>
                            <a href="{{ route('admin.show', $appId) }}"
                               style="color:var(--primary); font-weight:500; font-size:.85rem; text-decoration:none;">
                                Dossier #{{ $appId }}
                                <span class="badge badge-{{ $doc->enrollmentApplication->status ?? 'pending' }}" style="margin-left:4px; font-size:.75rem;">
                                    @switch($doc->enrollmentApplication->status ?? 'pending')
                                        @case('pending') En attente @break
                                        @case('validated') Validé @break
                                        @case('rejected') Rejeté @break
                                        @case('waiting_list') Attente @break
                                        @default {{ $doc->enrollmentApplication->status }}
                                    @endswitch
                                </span>
                            </a>
                        </td>
                        <td style="font-size:.85rem; color:var(--text-muted); white-space:nowrap;">
                            {{ $doc->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td>
                            <div class="action-links">
                                <a href="{{ asset('storage/'.$doc->file_path) }}"
                                   target="_blank"
                                   class="action-link"
                                   title="Visualiser le document"
                                   style="color:var(--primary);">
                                    <i data-lucide="eye" style="width:16px;height:16px;"></i>
                                </a>
                                <a href="{{ asset('storage/'.$doc->file_path) }}"
                                   download="{{ $doc->file_name }}"
                                   class="action-link"
                                   title="Télécharger"
                                   style="color:var(--success);">
                                    <i data-lucide="download" style="width:16px;height:16px;"></i>
                                </a>
                                <a href="{{ route('admin.show', $appId) }}"
                                   class="action-link"
                                   title="Voir le dossier"
                                   style="color:var(--info);">
                                    <i data-lucide="folder-open" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding:40px;">
                            <i data-lucide="inbox" style="width:48px;height:48px; display:block; margin:0 auto 10px; color:var(--border);"></i>
                            Aucun document trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($documents->hasPages())
        <div class="pagination-wrapper" style="margin-top:24px; display:flex; justify-content:space-between; align-items:center; background-color:white; padding:16px 20px; border-radius:var(--radius); border:1px solid var(--border);">
            <div style="font-size:.9rem; color:var(--text-muted);">
                Affichage de {{ $documents->firstItem() ?? 0 }} à {{ $documents->lastItem() ?? 0 }} sur {{ $documents->total() }} documents
            </div>
            <div style="display:flex; gap:8px;">
                @if($documents->onFirstPage())
                    <span class="btn btn-secondary" style="cursor:not-allowed; opacity:.5; padding:8px 16px; font-size:.85rem;">Précédent</span>
                @else
                    <a href="{{ $documents->previousPageUrl() }}" class="btn btn-secondary" style="padding:8px 16px; font-size:.85rem;">Précédent</a>
                @endif

                @if($documents->hasMorePages())
                    <a href="{{ $documents->nextPageUrl() }}" class="btn btn-primary" style="padding:8px 16px; font-size:.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor:not-allowed; opacity:.5; padding:8px 16px; font-size:.85rem;">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
