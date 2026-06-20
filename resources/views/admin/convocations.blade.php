@extends('layouts.app')

@section('title', 'Convocations aux Examens')

@section('content')
<div class="container section-padding">

    {{-- Page Header --}}
    <div style="margin-bottom:30px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
            <a href="{{ route('admin.dashboard') }}" style="font-weight:600; display:inline-flex; align-items:center; gap:4px; margin-bottom:10px; color:var(--primary); text-decoration:none;">
                <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Tableau de bord
            </a>
            <h1 style="font-size:2.2rem; color:var(--primary);">Convocations aux Examens</h1>
            <p style="color:var(--text-muted);">Gérez et téléchargez les convocations générées pour les élèves.</p>
        </div>
        <a href="{{ route('admin.convocation.create') }}" class="btn btn-primary"
           style="display:inline-flex; align-items:center; gap:8px; padding:12px 22px;">
            <i data-lucide="plus" style="width:18px;height:18px;"></i>
            Nouvelle Convocation
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Search --}}
    <section class="filter-bar" style="margin-bottom:24px;">
        <form action="{{ route('admin.convocation.index') }}" method="GET" class="filter-form">
            <div class="form-group" style="margin-bottom:0; flex:1;">
                <label for="search">Rechercher</label>
                <input type="text" name="search" id="search" class="input-control"
                       value="{{ request('search') }}"
                       placeholder="Nom d'élève, email ou groupe...">
            </div>
            <div style="display:flex; gap:8px; align-items:flex-end;">
                <button type="submit" class="btn btn-primary" style="padding:12px 20px;">
                    Rechercher
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('admin.convocation.index') }}" class="btn btn-secondary"
                       style="padding:12px; display:inline-flex; align-items:center; justify-content:center;" title="Effacer">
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
                    <th>Élève</th>
                    <th>Groupe / Classe</th>
                    <th>Session</th>
                    <th>Nb. Matières</th>
                    <th>Généré le</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($convocations as $conv)
                <tr>
                    <td style="color:var(--text-muted); font-size:0.85rem;">
                        CONV-{{ str_pad($conv->id, 5, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>
                        <div style="font-weight:600; color:var(--dark);">{{ $conv->student->name }}</div>
                        <div style="font-size:0.8rem; color:var(--text-muted);">{{ $conv->student->email }}</div>
                    </td>
                    <td>{{ $conv->group_name }}</td>
                    <td>
                        <span class="badge badge-waiting_list" style="font-size:0.8rem;">
                            {{ $conv->exam_session ?? 'Session Ordinaire' }}
                        </span>
                    </td>
                    <td style="text-align:center; font-weight:600;">
                        {{ is_array($conv->modules) ? count($conv->modules) : 0 }}
                    </td>
                    <td>{{ $conv->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div style="display:flex; gap:8px; align-items:center; justify-content:center;">
                            {{-- Download PDF --}}
                            <a href="{{ route('admin.convocation.download', $conv->id) }}"
                               title="Télécharger PDF"
                               target="_blank"
                               style="display:inline-flex;align-items:center;justify-content:center;
                                      width:32px;height:32px;border-radius:6px;
                                      color:var(--danger);background:#fff0f0;border:1px solid #fca5a5;
                                      transition:var(--transition);"
                               onmouseover="this.style.background='#fee2e2'"
                               onmouseout="this.style.background='#fff0f0'">
                                <i data-lucide="file-down" style="width:16px;height:16px;"></i>
                            </a>
                            {{-- Delete --}}
                            <form action="{{ route('admin.convocation.destroy', $conv->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer la convocation de {{ addslashes($conv->student->name) }} ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Supprimer"
                                        style="display:inline-flex;align-items:center;justify-content:center;
                                               width:32px;height:32px;border-radius:6px;cursor:pointer;
                                               color:#6b7280;background:#f9fafb;border:1px solid var(--border);
                                               transition:var(--transition);"
                                        onmouseover="this.style.background='#fee2e2';this.style.color='var(--danger)';this.style.borderColor='#fca5a5'"
                                        onmouseout="this.style.background='#f9fafb';this.style.color='#6b7280';this.style.borderColor='var(--border)'">
                                    <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:var(--text-muted); padding:60px 20px;">
                        <i data-lucide="inbox" style="width:48px;height:48px;display:block;margin:0 auto 12px auto;color:var(--border);"></i>
                        @if(request()->filled('search'))
                            Aucune convocation ne correspond à votre recherche.
                        @else
                            Aucune convocation générée pour l'instant.
                            <br><br>
                            <a href="{{ route('admin.convocation.create') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:6px;">
                                <i data-lucide="plus" style="width:16px;height:16px;"></i>
                                Créer la première convocation
                            </a>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($convocations->hasPages())
        <div class="pagination-wrapper" style="margin-top:24px;display:flex;justify-content:space-between;align-items:center;background-color:white;padding:16px 20px;border-radius:var(--radius);border:1px solid var(--border);">
            <div style="font-size:0.9rem;color:var(--text-muted);">
                Affichage de {{ $convocations->firstItem() ?? 0 }} à {{ $convocations->lastItem() ?? 0 }}
                sur {{ $convocations->total() }} convocations
            </div>
            <div style="display:flex;gap:8px;">
                @if($convocations->onFirstPage())
                    <span class="btn btn-secondary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;">Précédent</span>
                @else
                    <a href="{{ $convocations->previousPageUrl() }}" class="btn btn-secondary" style="padding:8px 16px;font-size:0.85rem;">Précédent</a>
                @endif
                @if($convocations->hasMorePages())
                    <a href="{{ $convocations->nextPageUrl() }}" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
