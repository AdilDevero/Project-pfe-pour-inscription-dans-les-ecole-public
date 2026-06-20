@extends('layouts.app')

@section('title', "Notes d'Examens — Administration")

@section('content')
<div class="container section-padding">

    {{-- ── Header ── --}}
    <div style="margin-bottom:30px;">
        <a href="{{ route('admin.dashboard') }}" style="font-weight:600; display:inline-flex; align-items:center; gap:4px; margin-bottom:10px; color:var(--primary); text-decoration:none;">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Tableau de bord
        </a>
        <h1 style="font-size:2.2rem; color:var(--primary);">Notes d'Examens</h1>
        <p style="color:var(--text-muted);">Sélectionnez un élève pour ajouter, modifier ou consulter ses notes.</p>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    {{-- ── Stats ── --}}
    <section style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr)); gap:20px; margin-bottom:30px;">
        <div style="background:white; border:1px solid var(--border); border-left:5px solid var(--primary); border-radius:var(--radius); padding:20px; display:flex; justify-content:space-between; align-items:center; box-shadow:var(--shadow-sm);">
            <div>
                <h4 style="font-size:0.82rem; color:var(--text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Entrées de notes</h4>
                <div style="font-size:1.8rem; font-weight:800; color:var(--dark);">{{ $stats['total_entries'] }}</div>
            </div>
            <div style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i data-lucide="clipboard-list" style="width:20px;height:20px;"></i>
            </div>
        </div>
        <div style="background:white; border:1px solid var(--border); border-left:5px solid var(--info); border-radius:var(--radius); padding:20px; display:flex; justify-content:space-between; align-items:center; box-shadow:var(--shadow-sm);">
            <div>
                <h4 style="font-size:0.82rem; color:var(--text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Élèves notés</h4>
                <div style="font-size:1.8rem; font-weight:800; color:var(--info);">{{ $stats['graded_students'] }}</div>
            </div>
            <div style="width:44px;height:44px;background:var(--info-light);color:var(--info);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i data-lucide="users" style="width:20px;height:20px;"></i>
            </div>
        </div>
        <div style="background:white; border:1px solid var(--border); border-left:5px solid var(--success); border-radius:var(--radius); padding:20px; display:flex; justify-content:space-between; align-items:center; box-shadow:var(--shadow-sm);">
            <div>
                <h4 style="font-size:0.82rem; color:var(--text-muted); text-transform:uppercase; font-weight:600; margin-bottom:4px;">Moyenne générale</h4>
                <div style="font-size:1.8rem; font-weight:800; color:var(--success);">
                    {{ $stats['avg_finale'] ? number_format($stats['avg_finale'], 2).'/20' : '—' }}
                </div>
            </div>
            <div style="width:44px;height:44px;background:var(--success-light);color:var(--success);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i data-lucide="trending-up" style="width:20px;height:20px;"></i>
            </div>
        </div>
    </section>

    {{-- ── Search & Filter ── --}}
    <section style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:20px; margin-bottom:24px; box-shadow:var(--shadow-sm);">
        <form action="{{ route('admin.grades.index') }}" method="GET"
              style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:16px; align-items:end;">

            <div class="form-group" style="margin-bottom:0;">
                <label style="font-size:0.75rem; font-weight:700;">Rechercher un élève</label>
                <input type="text" name="search" class="input-control"
                       value="{{ $search }}" placeholder="Nom, email, Massar…">
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label style="font-size:0.75rem; font-weight:700;">Filtrer par classe</label>
                <select name="class_name" class="input-control">
                    <option value="">— Toutes les classes —</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ $selectedClass === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:0;">
                <label style="font-size:0.75rem; font-weight:700;">Année scolaire</label>
                <select name="academic_year" class="input-control">
                    @foreach($academicYears as $y)
                        <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="submit" class="btn btn-primary" style="padding:11px 18px; height:44px;">
                    Filtrer
                </button>
                @if($search || $selectedClass)
                    <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary"
                       style="padding:11px 13px; display:inline-flex; align-items:center; justify-content:center; height:44px;" title="Réinitialiser">
                        <i data-lucide="rotate-ccw" style="width:17px;height:17px;"></i>
                    </a>
                @endif
            </div>

        </form>
    </section>

    {{-- ── Student list ── --}}
    <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-sm);">
        <table style="width:100%; border-collapse:collapse; font-size:0.92rem;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:2px solid var(--border); font-size:0.82rem; color:var(--text-muted); font-weight:700; text-transform:uppercase; letter-spacing:0.4px;">
                    <th style="padding:14px 18px; text-align:left;">Élève</th>
                    <th style="padding:14px 12px; text-align:left;">Massar</th>
                    <th style="padding:14px 12px; text-align:left;">Classe</th>
                    <th style="padding:14px 12px; text-align:center;">Notes saisies</th>
                    <th style="padding:14px 12px; text-align:center;">Moy. Générale</th>
                    <th style="padding:14px 18px; text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($students as $student)
                @php
                    $profile  = $student->studentProfile;
                    $fullName = $profile
                        ? $profile->first_name . ' ' . $profile->last_name
                        : $student->name;
                    $massar   = $profile->massar_code ?? '—';
                    $assignment = $student->classAssignments->sortByDesc('created_at')->first();
                    $class    = $assignment ? $assignment->class_name : '—';

                    $gradeRows = $student->grades->where('is_header', false);
                    $gradeCount = $gradeRows->count();
                    $avg = $gradeCount && $gradeRows->whereNotNull('note_finale')->count()
                        ? round($gradeRows->whereNotNull('note_finale')->avg('note_finale'), 2)
                        : null;
                @endphp
                <tr style="border-bottom:1px solid #f1f5f9; transition:background 0.15s;"
                    onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='white'">

                    <td style="padding:14px 18px;">
                        <div style="font-weight:600; color:var(--dark);">{{ $fullName }}</div>
                        <div style="font-size:0.78rem; color:var(--text-muted);">{{ $student->email }}</div>
                    </td>

                    <td style="padding:14px 12px; font-size:0.83rem; color:var(--text-muted);">{{ $massar }}</td>

                    <td style="padding:14px 12px;">
                        @if($class !== '—')
                            <span style="display:inline-block; padding:3px 10px; background:var(--primary-light);
                                         color:var(--primary); border-radius:50px; font-size:0.78rem; font-weight:600;">
                                {{ $class }}
                            </span>
                        @else
                            <span style="color:var(--text-muted); font-size:0.83rem;">—</span>
                        @endif
                    </td>

                    <td style="padding:14px 12px; text-align:center;">
                        @if($gradeCount > 0)
                            <span style="display:inline-flex; align-items:center; gap:4px; padding:3px 10px;
                                         background:var(--success-light); color:var(--success);
                                         border-radius:50px; font-size:0.8rem; font-weight:700;">
                                <i data-lucide="check" style="width:11px;height:11px;"></i>
                                {{ $gradeCount }}
                            </span>
                        @else
                            <span style="color:var(--text-muted); font-size:0.83rem;">—</span>
                        @endif
                    </td>

                    <td style="padding:14px 12px; text-align:center; font-weight:700;">
                        @if($avg !== null)
                            @php $fc = $avg >= 10 ? 'var(--success)' : ($avg >= 7 ? 'var(--warning)' : 'var(--danger)'); @endphp
                            <span style="color:{{ $fc }};">{{ number_format($avg, 2) }}/20</span>
                        @else
                            <span style="color:var(--text-muted);">—</span>
                        @endif
                    </td>

                    <td style="padding:12px 18px; text-align:center;">
                        <div style="display:inline-flex; gap:8px; align-items:center;">

                            {{-- Add note --}}
                            <a href="{{ route('admin.grades.note_form', $student->id) }}"
                               title="Ajouter une note"
                               style="display:inline-flex; align-items:center; gap:5px;
                                      padding:6px 14px; border-radius:6px; font-size:0.82rem; font-weight:600;
                                      background:var(--primary); color:white; text-decoration:none;
                                      border:1px solid var(--primary); transition:var(--transition);"
                               onmouseover="this.style.background='var(--primary-dark)'"
                               onmouseout="this.style.background='var(--primary)'">
                                <i data-lucide="plus" style="width:13px;height:13px;"></i>
                                Ajouter
                            </a>

                            {{-- View full sheet --}}
                            <a href="{{ route('admin.grades.student', $student->id) }}"
                               title="Voir la fiche complète"
                               style="display:inline-flex; align-items:center; gap:5px;
                                      padding:6px 12px; border-radius:6px; font-size:0.82rem; font-weight:600;
                                      background:#f9fafb; color:var(--text-muted); text-decoration:none;
                                      border:1px solid var(--border); transition:var(--transition);"
                               onmouseover="this.style.background='var(--primary-light)';this.style.color='var(--primary)';this.style.borderColor='var(--primary)'"
                               onmouseout="this.style.background='#f9fafb';this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'">
                                <i data-lucide="clipboard-list" style="width:13px;height:13px;"></i>
                                Fiche
                            </a>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:60px 20px; color:var(--text-muted);">
                        <i data-lucide="users" style="width:48px;height:48px;display:block;margin:0 auto 12px;color:var(--border);"></i>
                        <p style="font-size:1rem; font-weight:600; color:var(--dark); margin-bottom:6px;">Aucun élève trouvé</p>
                        @if($search || $selectedClass)
                            <p style="font-size:0.9rem;">Aucun résultat pour votre recherche.</p>
                        @else
                            <p style="font-size:0.9rem;">Aucun élève inscrit pour l'instant.</p>
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- ── Pagination ── --}}
    @if($students->hasPages())
        <div style="margin-top:24px; display:flex; justify-content:space-between; align-items:center;
                    background:white; padding:16px 20px; border-radius:var(--radius);
                    border:1px solid var(--border); box-shadow:var(--shadow-sm);">
            <div style="font-size:0.9rem; color:var(--text-muted);">
                Affichage de {{ $students->firstItem() }} à {{ $students->lastItem() }} sur {{ $students->total() }} élèves
            </div>
            <div style="display:flex; gap:8px;">
                @if($students->onFirstPage())
                    <span class="btn btn-secondary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;">Précédent</span>
                @else
                    <a href="{{ $students->previousPageUrl() }}" class="btn btn-secondary" style="padding:8px 16px;font-size:0.85rem;">Précédent</a>
                @endif
                @if($students->hasMorePages())
                    <a href="{{ $students->nextPageUrl() }}" class="btn btn-primary" style="padding:8px 16px;font-size:0.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor:not-allowed;opacity:0.5;padding:8px 16px;font-size:0.85rem;">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
