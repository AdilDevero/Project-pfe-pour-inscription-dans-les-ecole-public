@extends('layouts.app')

@section('title', 'Ajouter une Note — ' . ($student->studentProfile ? $student->studentProfile->first_name . ' ' . $student->studentProfile->last_name : $student->name))

@section('content')
@php
    $profile  = $student->studentProfile;
    $fullName = $profile ? $profile->first_name . ' ' . $profile->last_name : $student->name;
    $massar   = $profile->massar_code ?? '—';
    $class    = $assignment ? $assignment->class_name    : '—';
    $year     = $assignment ? $assignment->academic_year : '—';
@endphp

<div class="container section-padding" style="max-width:820px;">

    {{-- ── Breadcrumb ── --}}
    <div style="margin-bottom:28px;">
        <a href="{{ route('admin.grades.index') }}"
           style="font-weight:600; display:inline-flex; align-items:center; gap:5px;
                  margin-bottom:14px; color:var(--primary); text-decoration:none; font-size:0.92rem;">
            <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
            Retour à la liste des élèves
        </a>

        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
            <div>
                <h1 style="font-size:2rem; color:var(--primary); margin-bottom:4px;">Ajouter une Note</h1>
                <p style="color:var(--text-muted); font-size:0.93rem;">
                    Saisissez une nouvelle note d'examen pour <strong>{{ $fullName }}</strong>.
                </p>
            </div>
            <a href="{{ route('admin.grades.student', $student->id) }}"
               style="display:inline-flex; align-items:center; gap:7px; padding:10px 18px;
                      border:1px solid var(--border); border-radius:var(--radius-sm); background:white;
                      color:var(--text-muted); font-size:0.88rem; font-weight:600; text-decoration:none;
                      transition:var(--transition);"
               onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'">
                <i data-lucide="clipboard-list" style="width:15px;height:15px;"></i>
                Voir toutes les notes
            </a>
        </div>
    </div>

    {{-- ── Student info card ── --}}
    <div style="background:var(--primary-light); border:1px solid rgba(0,98,65,0.2);
                border-radius:var(--radius); padding:16px 22px; margin-bottom:28px;
                display:flex; flex-wrap:wrap; gap:20px; align-items:center;">
        <div style="width:46px;height:46px;background:var(--primary);border-radius:50%;
                    display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i data-lucide="user" style="width:22px;height:22px;color:white;"></i>
        </div>
        <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:1.05rem; color:var(--dark);">{{ $fullName }}</div>
            <div style="font-size:0.85rem; color:var(--text-muted); margin-top:3px; display:flex; flex-wrap:wrap; gap:14px;">
                <span><i data-lucide="hash" style="width:12px;height:12px;display:inline;"></i> Massar : <strong>{{ $massar }}</strong></span>
                <span><i data-lucide="users" style="width:12px;height:12px;display:inline;"></i> Classe : <strong>{{ $class }}</strong></span>
                <span><i data-lucide="calendar" style="width:12px;height:12px;display:inline;"></i> {{ $year }}</span>
                <span><i data-lucide="mail" style="width:12px;height:12px;display:inline;"></i> {{ $student->email }}</span>
            </div>
        </div>
    </div>

    {{-- ── Alerts ── --}}
    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:20px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- ── Form ── --}}
    <form action="{{ route('admin.grades.student.store', $student->id) }}" method="POST" id="note-form">
        @csrf

        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                    padding:30px; box-shadow:var(--shadow-sm);">

            {{-- Section 1: Épreuve --}}
            <h2 style="font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:20px;
                       display:flex; align-items:center; gap:8px; padding-bottom:14px;
                       border-bottom:1px solid var(--border);">
                <i data-lucide="book-open" style="width:17px;height:17px;color:var(--primary);"></i>
                Épreuve
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:28px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="semestre" style="font-weight:600;">
                        Semestre <span style="color:var(--danger);">*</span>
                    </label>
                    <select name="semestre" id="semestre" class="input-control" required>
                        <option value="">— Choisir —</option>
                        @foreach($semestres as $s)
                            <option value="{{ $s }}" {{ old('semestre') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="element_pedagogique" style="font-weight:600;">
                        Matière <span style="color:var(--danger);">*</span>
                    </label>
                    <select name="element_pedagogique" id="element_pedagogique" class="input-control" required>
                        <option value="">— Choisir —</option>
                        @foreach($modules as $m)
                            <option value="{{ $m }}" {{ old('element_pedagogique') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Section 2: Notes --}}
            <h2 style="font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:20px;
                       display:flex; align-items:center; gap:8px; padding-bottom:14px;
                       border-bottom:1px solid var(--border);">
                <i data-lucide="clipboard-list" style="width:17px;height:17px;color:var(--primary);"></i>
                Notes
            </h2>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:20px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_ss1" style="font-weight:600;">
                        Note SS1 <span style="color:var(--text-muted); font-weight:400;">/20</span>
                    </label>
                    <input type="number" name="note_ss1" id="note_ss1" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_ss1') }}"
                           placeholder="0.000" style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_ss2" style="font-weight:600;">
                        Note SS2 <span style="color:var(--text-muted); font-weight:400;">/20</span>
                    </label>
                    <input type="number" name="note_ss2" id="note_ss2" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_ss2') }}"
                           placeholder="0.000" style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_finale" style="font-weight:600;">
                        Note Finale <span style="color:var(--text-muted); font-weight:400;">/20</span>
                    </label>
                    <input type="number" name="note_finale" id="note_finale" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_finale') }}"
                           placeholder="auto" style="text-align:center; font-weight:700;">
                    <small style="color:var(--text-muted); font-size:0.78rem; margin-top:3px; display:block;">
                        Calculée automatiquement si laissée vide.
                    </small>
                </div>

            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="pts_jury" style="font-weight:600;">Points Jury</label>
                    <input type="number" name="pts_jury" id="pts_jury" class="input-control"
                           step="0.01" min="0"
                           value="{{ old('pts_jury') }}"
                           placeholder="0.00" style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="resultat" style="font-weight:600;">Résultat</label>
                    <select name="resultat" id="resultat" class="input-control">
                        @foreach($resultats as $r)
                            <option value="{{ $r }}" {{ old('resultat') === $r ? 'selected' : '' }}>
                                {{ $r ?: '— Aucun —' }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

        </div>

        {{-- ── Live preview ── --}}
        <div id="preview-bar"
             style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                    padding:14px 22px; margin-top:14px; display:flex; align-items:center;
                    gap:24px; flex-wrap:wrap; box-shadow:var(--shadow-sm); font-size:0.9rem;">
            <span style="color:var(--text-muted); font-weight:600; font-size:0.82rem; text-transform:uppercase;">Aperçu :</span>
            <span>SS1 : <strong id="prev-ss1" style="color:var(--dark);">—</strong></span>
            <span>SS2 : <strong id="prev-ss2" style="color:var(--dark);">—</strong></span>
            <span>
                Finale : <strong id="prev-finale" style="font-size:1.1rem; color:var(--primary);">—</strong>
                <span style="color:var(--text-muted); font-size:0.82rem;">/20</span>
            </span>
            <span id="prev-mention"
                  style="display:none; padding:3px 12px; border-radius:50px; font-size:0.8rem; font-weight:700;"></span>
        </div>

        {{-- ── Actions ── --}}
        <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:24px; flex-wrap:wrap;">
            <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary" style="padding:11px 24px;">
                Annuler
            </a>
            <button type="submit" class="btn btn-primary"
                    style="padding:11px 28px; display:inline-flex; align-items:center; gap:8px;">
                <i data-lucide="save" style="width:17px;height:17px;"></i>
                Enregistrer la note
            </button>
        </div>

    </form>

</div>
@endsection

@section('scripts')
<script>
(function () {
    const ss1    = document.getElementById('note_ss1');
    const ss2    = document.getElementById('note_ss2');
    const finale = document.getElementById('note_finale');
    const pSs1   = document.getElementById('prev-ss1');
    const pSs2   = document.getElementById('prev-ss2');
    const pFin   = document.getElementById('prev-finale');
    const pMen   = document.getElementById('prev-mention');

    finale.addEventListener('input', () => { finale.dataset.manual = '1'; });

    function update() {
        const v1 = ss1.value.trim() !== ''    ? parseFloat(ss1.value)    : null;
        const v2 = ss2.value.trim() !== ''    ? parseFloat(ss2.value)    : null;
        let   fn = finale.value.trim() !== '' ? parseFloat(finale.value) : null;

        if (!finale.dataset.manual) {
            if      (v1 !== null && v2 !== null) fn = (v1 + v2) / 2;
            else if (v1 !== null)                fn = v1;
            else if (v2 !== null)                fn = v2;
            else                                 fn = null;
            finale.value = fn !== null ? fn.toFixed(3) : '';
        }

        pSs1.textContent = v1 !== null ? v1.toFixed(2) : '—';
        pSs2.textContent = v2 !== null ? v2.toFixed(2) : '—';
        pFin.textContent = fn !== null ? fn.toFixed(2) : '—';

        if (fn !== null) {
            if (fn >= 16)      setMention(pFin,'#15803d','Très bien','#dcfce7');
            else if (fn >= 14) setMention(pFin,'var(--success)','Bien','var(--success-light)');
            else if (fn >= 12) setMention(pFin,'var(--info)','Assez bien','var(--info-light)');
            else if (fn >= 10) setMention(pFin,'var(--primary)','Passable','var(--primary-light)');
            else if (fn >= 7)  setMention(pFin,'var(--warning)','Insuffisant','var(--warning-light)');
            else               setMention(pFin,'var(--danger)','Échec','var(--danger-light)');
        } else {
            pFin.style.color = 'var(--primary)';
            pMen.style.display = 'none';
        }
    }

    function setMention(finEl, color, label, bg) {
        finEl.style.color      = color;
        pMen.textContent       = label;
        pMen.style.color       = color;
        pMen.style.background  = bg;
        pMen.style.display     = 'inline-block';
    }

    ss1.addEventListener('input', update);
    ss2.addEventListener('input', update);
    finale.addEventListener('input', update);
    update();
})();
</script>
@endsection
