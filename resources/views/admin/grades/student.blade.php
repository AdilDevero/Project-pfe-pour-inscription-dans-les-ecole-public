@extends('layouts.app')

@section('title', "Notes de " . ($student->studentProfile ? $student->studentProfile->first_name . ' ' . $student->studentProfile->last_name : $student->name))

@section('content')
@php
    $profile  = $student->studentProfile;
    $fullName = $profile ? $profile->first_name . ' ' . $profile->last_name : $student->name;
    $massar   = $profile->massar_code ?? '—';
    $class    = $assignment ? $assignment->class_name   : '—';
    $year     = $assignment ? $assignment->academic_year : '—';
@endphp

<div class="container section-padding">

    {{-- ── Header ── --}}
    <div style="margin-bottom:30px;">
        <a href="{{ route('admin.grades.index') }}" style="font-weight:600; display:inline-flex; align-items:center; gap:4px; margin-bottom:12px; color:var(--primary); text-decoration:none;">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Retour aux notes
        </a>

        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px;">
            <div>
                <h1 style="font-size:2rem; color:var(--primary); margin-bottom:4px;">{{ $fullName }}</h1>
                <div style="display:flex; flex-wrap:wrap; gap:12px; margin-top:8px;">
                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--text-muted);">
                        <i data-lucide="hash" style="width:13px;height:13px;"></i> Massar : <strong style="color:var(--dark);">{{ $massar }}</strong>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--text-muted);">
                        <i data-lucide="users" style="width:13px;height:13px;"></i> Classe : <strong style="color:var(--dark);">{{ $class }}</strong>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--text-muted);">
                        <i data-lucide="calendar" style="width:13px;height:13px;"></i> Année : <strong style="color:var(--dark);">{{ $year }}</strong>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:6px; font-size:0.88rem; color:var(--text-muted);">
                        <i data-lucide="mail" style="width:13px;height:13px;"></i> {{ $student->email }}
                    </span>
                </div>
            </div>
            <button onclick="document.getElementById('add-grade-panel').classList.toggle('hidden')"
                    class="btn btn-primary"
                    style="display:inline-flex; align-items:center; gap:8px; padding:11px 22px;">
                <i data-lucide="plus" style="width:17px;height:17px;"></i>
                Ajouter une note
            </button>
        </div>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:20px;">
            <ul style="margin:0;padding-left:20px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    {{-- ── Add-grade panel (collapsible) ── --}}
    <div id="add-grade-panel" class="hidden"
         style="background:white; border:1px solid var(--primary); border-radius:var(--radius);
                padding:28px; margin-bottom:28px; box-shadow:var(--shadow);">

        <h2 style="font-size:1.05rem; font-weight:700; color:var(--primary); margin-bottom:20px;
                   display:flex; align-items:center; gap:8px;">
            <i data-lucide="plus-circle" style="width:18px;height:18px;"></i>
            Ajouter / mettre à jour une note pour {{ $fullName }}
        </h2>

        <form action="{{ route('admin.grades.student.store', $student->id) }}" method="POST">
            @csrf

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px,1fr)); gap:16px; margin-bottom:20px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Semestre <span style="color:var(--danger);">*</span></label>
                    <select name="semestre" class="input-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach($semestres as $s)
                            <option value="{{ $s }}" {{ old('semestre') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Matière <span style="color:var(--danger);">*</span></label>
                    <select name="element_pedagogique" class="input-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach($modules as $m)
                            <option value="{{ $m }}" {{ old('element_pedagogique') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Note SS1 <span style="color:var(--text-muted); font-weight:400;">/20</span></label>
                    <input type="number" name="note_ss1" id="add_ss1" class="input-control"
                           step="0.001" min="0" max="20" value="{{ old('note_ss1') }}"
                           placeholder="0.000">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Note SS2 <span style="color:var(--text-muted); font-weight:400;">/20</span></label>
                    <input type="number" name="note_ss2" id="add_ss2" class="input-control"
                           step="0.001" min="0" max="20" value="{{ old('note_ss2') }}"
                           placeholder="0.000">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Note Finale <span style="color:var(--text-muted); font-weight:400;">/20</span></label>
                    <input type="number" name="note_finale" id="add_finale" class="input-control"
                           step="0.001" min="0" max="20" value="{{ old('note_finale') }}"
                           placeholder="auto">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Pts Jury</label>
                    <input type="number" name="pts_jury" class="input-control"
                           step="0.01" min="0" value="{{ old('pts_jury') }}"
                           placeholder="0.00">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label style="font-weight:600; font-size:0.85rem;">Résultat</label>
                    <select name="resultat" class="input-control">
                        @foreach($resultats as $r)
                            <option value="{{ $r }}" {{ old('resultat') === $r ? 'selected' : '' }}>{{ $r ?: '—' }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('add-grade-panel').classList.add('hidden')"
                        class="btn btn-secondary" style="padding:10px 22px;">Annuler</button>
                <button type="submit" class="btn btn-primary" style="padding:10px 24px; display:inline-flex; align-items:center; gap:7px;">
                    <i data-lucide="save" style="width:16px;height:16px;"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

    {{-- ── Per-semestre grade tables ── --}}
    @if($gradesBySemestre->isEmpty())
        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                    padding:60px 20px; text-align:center; color:var(--text-muted); box-shadow:var(--shadow-sm);">
            <i data-lucide="clipboard-list" style="width:48px;height:48px;display:block;margin:0 auto 14px;color:var(--border);"></i>
            <p style="font-size:1rem; font-weight:600; color:var(--dark); margin-bottom:6px;">Aucune note enregistrée</p>
            <p style="font-size:0.9rem;">Cliquez sur <strong>Ajouter une note</strong> pour commencer la saisie.</p>
        </div>
    @else
        @foreach($gradesBySemestre->sortKeys() as $sem => $rows)
            @php $stat = $semestreStats[$sem]; @endphp

            <div style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                        margin-bottom:24px; overflow:hidden; box-shadow:var(--shadow-sm);">

                {{-- Semestre header --}}
                <div style="background:linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                            padding:16px 22px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                    <h3 style="color:white; font-size:1.05rem; font-weight:700; margin:0; display:flex; align-items:center; gap:8px;">
                        <i data-lucide="book-open" style="width:17px;height:17px;"></i>
                        Semestre {{ $sem }}
                    </h3>
                    <div style="display:flex; gap:20px;">
                        <span style="color:rgba(255,255,255,0.85); font-size:0.85rem;">
                            {{ $stat['count'] }} matière(s)
                        </span>
                        @if($stat['avg'] !== null)
                            @php $avgColor = $stat['avg'] >= 10 ? '#4ade80' : ($stat['avg'] >= 7 ? '#fbbf24' : '#f87171'); @endphp
                            <span style="color:white; font-weight:700; font-size:0.95rem;">
                                Moy. : <span style="color:{{ $avgColor }};">{{ number_format($stat['avg'], 2) }}/20</span>
                            </span>
                            <span style="color:rgba(255,255,255,0.8); font-size:0.85rem;">
                                {{ $stat['pass'] }}/{{ $stat['count'] }} validées
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Grades table --}}
                <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; font-size:0.9rem;">
                    <thead>
                        <tr style="background:#f8fafc; border-bottom:1px solid var(--border);">
                            <th style="padding:11px 16px; text-align:left; font-weight:700;">Matière</th>
                            <th style="padding:11px 12px; text-align:center; font-weight:700; white-space:nowrap;">SS1 /20</th>
                            <th style="padding:11px 12px; text-align:center; font-weight:700; white-space:nowrap;">SS2 /20</th>
                            <th style="padding:11px 12px; text-align:center; font-weight:700; white-space:nowrap;">Finale /20</th>
                            <th style="padding:11px 12px; text-align:center; font-weight:700;">Pts Jury</th>
                            <th style="padding:11px 12px; text-align:center; font-weight:700;">Résultat</th>
                            <th style="padding:11px 16px; text-align:center; font-weight:700;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($rows->sortBy('numero_module') as $grade)
                        <tr style="border-bottom:1px solid #f1f5f9;" id="row-{{ $grade->id }}"
                            onmouseover="this.style.background='#fafbfc'" onmouseout="this.style.background='white'">

                            {{-- View mode --}}
                            <td style="padding:12px 16px; font-weight:600;">{{ $grade->element_pedagogique }}</td>

                            <td style="padding:12px 12px; text-align:center;">
                                <span class="view-cell">{{ $grade->note_ss1 !== null ? number_format($grade->note_ss1, 2) : '—' }}</span>
                                <input type="number" class="input-control edit-cell" style="display:none; width:75px; text-align:center; padding:5px 6px;"
                                       step="0.001" min="0" max="20" value="{{ $grade->note_ss1 }}" data-field="note_ss1">
                            </td>
                            <td style="padding:12px 12px; text-align:center;">
                                <span class="view-cell">{{ $grade->note_ss2 !== null ? number_format($grade->note_ss2, 2) : '—' }}</span>
                                <input type="number" class="input-control edit-cell" style="display:none; width:75px; text-align:center; padding:5px 6px;"
                                       step="0.001" min="0" max="20" value="{{ $grade->note_ss2 }}" data-field="note_ss2">
                            </td>
                            <td style="padding:12px 12px; text-align:center; font-weight:700;">
                                @php
                                    $fc = $grade->note_finale !== null
                                        ? ($grade->note_finale >= 10 ? 'var(--success)' : ($grade->note_finale >= 7 ? 'var(--warning)' : 'var(--danger)'))
                                        : 'var(--text-muted)';
                                @endphp
                                <span class="view-cell" style="color:{{ $fc }};">
                                    {{ $grade->note_finale !== null ? number_format($grade->note_finale, 2) : '—' }}
                                </span>
                                <input type="number" class="input-control edit-cell" style="display:none; width:75px; text-align:center; padding:5px 6px;"
                                       step="0.001" min="0" max="20" value="{{ $grade->note_finale }}" data-field="note_finale">
                            </td>
                            <td style="padding:12px 12px; text-align:center;">
                                <span class="view-cell">{{ $grade->pts_jury !== null ? number_format($grade->pts_jury, 2) : '—' }}</span>
                                <input type="number" class="input-control edit-cell" style="display:none; width:65px; text-align:center; padding:5px 6px;"
                                       step="0.01" min="0" value="{{ $grade->pts_jury }}" data-field="pts_jury">
                            </td>
                            <td style="padding:12px 12px; text-align:center;">
                                @php
                                    $resMap = ['V'=>['Validé','var(--success)','var(--success-light)'],'NV'=>['Non Validé','var(--danger)','var(--danger-light)'],'AC'=>['Admis Compensé','var(--warning)','var(--warning-light)'],'VAR'=>['VAR','var(--info)','var(--info-light)'],'MV'=>['Mention Bien','#7c3aed','#ede9fe)'],'EX'=>['Exempté','#0891b2','#cffafe']];
                                    $ri = $resMap[$grade->resultat] ?? null;
                                @endphp
                                <span class="view-cell">
                                    @if($ri)
                                        <span style="padding:3px 9px; border-radius:50px; font-size:0.78rem; font-weight:600; background:{{ $ri[2] }}; color:{{ $ri[1] }};">{{ $ri[0] }}</span>
                                    @else
                                        <span style="color:var(--text-muted);">—</span>
                                    @endif
                                </span>
                                <select class="input-control edit-cell" style="display:none; width:90px; padding:5px 6px; font-size:0.82rem;" data-field="resultat">
                                    @foreach($resultats as $r)
                                        <option value="{{ $r }}" {{ $grade->resultat === $r ? 'selected' : '' }}>{{ $r ?: '—' }}</option>
                                    @endforeach
                                </select>
                            </td>

                            {{-- Actions --}}
                            <td style="padding:10px 16px; text-align:center;">
                                <div style="display:inline-flex; gap:6px; align-items:center;">

                                    {{-- Edit → standalone edit page --}}
                                    <a href="{{ route('admin.grades.edit', $grade->id) }}"
                                       title="Modifier"
                                       style="display:inline-flex; align-items:center; justify-content:center;
                                              width:32px; height:32px; border-radius:6px;
                                              border:1px solid var(--border); background:#f9fafb; color:var(--text-muted);
                                              transition:var(--transition); text-decoration:none;"
                                       onmouseover="this.style.background='var(--primary-light)';this.style.color='var(--primary)';this.style.borderColor='var(--primary)'"
                                       onmouseout="this.style.background='#f9fafb';this.style.color='var(--text-muted)';this.style.borderColor='var(--border)'">
                                        <i data-lucide="edit-2" style="width:14px;height:14px;"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST"
                                          onsubmit="return confirm('Supprimer la note de {{ addslashes($grade->element_pedagogique) }} ({{ $sem }}) ?')"
                                          style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Supprimer"
                                                style="display:inline-flex; align-items:center; justify-content:center;
                                                       width:32px; height:32px; border-radius:6px; cursor:pointer;
                                                       border:1px solid #fca5a5; background:var(--danger-light); color:var(--danger);
                                                       transition:var(--transition);">
                                            <i data-lucide="trash-2" style="width:14px;height:14px;"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        @endforeach
    @endif

</div>

@endsection

@section('scripts')
<script>
(function () {
    // ── Add-form: auto-compute finale from SS1+SS2 ───────────────────────
    const addSs1    = document.getElementById('add_ss1');
    const addSs2    = document.getElementById('add_ss2');
    const addFinale = document.getElementById('add_finale');

    function autoFinale() {
        if (addFinale.dataset.manual) return;
        const s1 = addSs1.value.trim() !== '' ? parseFloat(addSs1.value) : null;
        const s2 = addSs2.value.trim() !== '' ? parseFloat(addSs2.value) : null;
        if (s1 !== null && s2 !== null) addFinale.value = ((s1 + s2) / 2).toFixed(3);
        else if (s1 !== null)           addFinale.value = s1.toFixed(3);
        else if (s2 !== null)           addFinale.value = s2.toFixed(3);
        else                            addFinale.value = '';
    }
    if (addSs1) { addSs1.addEventListener('input', autoFinale); addSs2.addEventListener('input', autoFinale); }
    if (addFinale) addFinale.addEventListener('input', () => { addFinale.dataset.manual = '1'; });

    // ── Open add panel if validation failed ─────────────────────────────
    @if($errors->any())
        const panel = document.getElementById('add-grade-panel');
        if (panel) panel.classList.remove('hidden');
    @endif
})();
</script>

{{-- CSRF token for fetch ──────────────────────────────────────── --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .hidden { display: none !important; }
</style>
@endsection
