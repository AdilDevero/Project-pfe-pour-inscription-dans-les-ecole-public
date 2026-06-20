@extends('layouts.app')

@section('title', 'Modifier la Note — ' . $grade->element_pedagogique)

@section('content')
@php
    $profile  = $grade->user->studentProfile;
    $fullName = $profile
        ? $profile->first_name . ' ' . $profile->last_name
        : $grade->user->name;
    $massar   = $profile->massar_code ?? '—';

    $resultLabels = [
        'V'   => ['Validé',          'var(--success)',  'var(--success-light)'],
        'NV'  => ['Non Validé',      'var(--danger)',   'var(--danger-light)'],
        'AC'  => ['Admis Compensé',  'var(--warning)',  'var(--warning-light)'],
        'VAR' => ['VAR',             'var(--info)',     'var(--info-light)'],
        'MV'  => ['Mention Bien',    '#7c3aed',         '#ede9fe'],
        'EX'  => ['Exempté',         '#0891b2',         '#cffafe'],
    ];
    $currentRes = $resultLabels[$grade->resultat] ?? null;
@endphp

<div class="container section-padding" style="max-width:780px;">

    {{-- ── Breadcrumb ── --}}
    <div style="margin-bottom:28px;">
        <a href="{{ route('admin.grades.student', $grade->user_id) }}"
           style="font-weight:600; display:inline-flex; align-items:center; gap:5px;
                  margin-bottom:14px; color:var(--primary); text-decoration:none; font-size:0.92rem;">
            <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
            Retour à la fiche de {{ $fullName }}
        </a>

        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <div>
                <h1 style="font-size:1.9rem; color:var(--primary); margin-bottom:4px;">Modifier la Note</h1>
                <p style="color:var(--text-muted); font-size:0.93rem;">
                    Mise à jour de la note <strong>{{ $grade->element_pedagogique }}</strong>
                    — {{ $grade->semestre }}
                </p>
            </div>
            {{-- Current result badge --}}
            @if($currentRes)
                <span style="padding:6px 16px; border-radius:50px; font-size:0.85rem; font-weight:700;
                             background:{{ $currentRes[2] }}; color:{{ $currentRes[1] }}; border:1px solid {{ $currentRes[1] }};">
                    {{ $currentRes[0] }}
                </span>
            @endif
        </div>
    </div>

    {{-- ── Student info card ── --}}
    <div style="background:var(--primary-light); border:1px solid rgba(0,98,65,0.2); border-radius:var(--radius);
                padding:16px 20px; margin-bottom:28px; display:flex; flex-wrap:wrap; gap:20px; align-items:center;">
        <div style="width:44px; height:44px; background:var(--primary); border-radius:50%;
                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i data-lucide="user" style="width:20px;height:20px;color:white;"></i>
        </div>
        <div style="flex:1; min-width:0;">
            <div style="font-weight:700; font-size:1.05rem; color:var(--dark);">{{ $fullName }}</div>
            <div style="font-size:0.85rem; color:var(--text-muted); margin-top:2px;">
                Massar : <strong>{{ $massar }}</strong>
                &nbsp;·&nbsp; {{ $grade->user->email }}
            </div>
        </div>
        <div style="text-align:right; font-size:0.85rem; color:var(--text-muted);">
            <div>Dernière modif. : {{ $grade->updated_at->format('d/m/Y à H:i') }}</div>
            <div>Créé le : {{ $grade->created_at->format('d/m/Y') }}</div>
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

    {{-- ── Edit form ── --}}
    <form action="{{ route('admin.grades.update.form', $grade->id) }}" method="POST" id="edit-grade-form">
        @csrf
        @method('PUT')

        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                    padding:30px; box-shadow:var(--shadow-sm);">

            <h2 style="font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:22px;
                       display:flex; align-items:center; gap:8px; padding-bottom:14px;
                       border-bottom:1px solid var(--border);">
                <i data-lucide="book-open" style="width:17px;height:17px;color:var(--primary);"></i>
                Informations de l'épreuve
            </h2>

            {{-- Row 1 : Semestre + Matière --}}
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:20px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label for="annee_scolaire" style="font-weight:600;">Année scolaire</label>
                    <select name="annee_scolaire" id="annee_scolaire" class="input-control" required>
                        <option value="2022-2023" {{ (old('annee_scolaire', $grade->annee_scolaire) === '2022-2023') ? 'selected' : '' }}>2022-2023</option>
                        <option value="2023-2024" {{ (old('annee_scolaire', $grade->annee_scolaire) === '2023-2024') ? 'selected' : '' }}>2023-2024</option>
                        <option value="2024-2025" {{ (old('annee_scolaire', $grade->annee_scolaire) === '2024-2025') ? 'selected' : '' }}>2024-2025</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="semestre" style="font-weight:600;">
                        Semestre <span style="color:var(--danger);">*</span>
                    </label>
                    <select name="semestre" id="semestre" class="input-control" required>
                        @foreach($semestres as $s)
                            <option value="{{ $s }}" {{ (old('semestre', $grade->semestre) === $s) ? 'selected' : '' }}>
                                {{ $s }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="element_pedagogique" style="font-weight:600;">
                        Matière <span style="color:var(--danger);">*</span>
                    </label>
                    <select name="element_pedagogique" id="element_pedagogique" class="input-control" required>
                        @foreach($modules as $m)
                            <option value="{{ $m }}" {{ (old('element_pedagogique', $grade->element_pedagogique) === $m) ? 'selected' : '' }}>
                                {{ $m }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <h2 style="font-size:1rem; font-weight:700; color:var(--dark); margin-bottom:22px;
                       display:flex; align-items:center; gap:8px; padding-bottom:14px;
                       border-bottom:1px solid var(--border); margin-top:28px;">
                <i data-lucide="clipboard-list" style="width:17px;height:17px;color:var(--primary);"></i>
                Notes
            </h2>

            {{-- Row 2 : Notes --}}
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-bottom:20px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_ss1" style="font-weight:600;">
                        Note SS1
                        <span style="font-weight:400; color:var(--text-muted); font-size:0.85rem;">&nbsp;/20</span>
                    </label>
                    <input type="number" name="note_ss1" id="note_ss1" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_ss1', $grade->note_ss1) }}"
                           placeholder="0.000"
                           style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_ss2" style="font-weight:600;">
                        Note SS2
                        <span style="font-weight:400; color:var(--text-muted); font-size:0.85rem;">&nbsp;/20</span>
                    </label>
                    <input type="number" name="note_ss2" id="note_ss2" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_ss2', $grade->note_ss2) }}"
                           placeholder="0.000"
                           style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="note_finale" style="font-weight:600;">
                        Note Finale
                        <span style="font-weight:400; color:var(--text-muted); font-size:0.85rem;">&nbsp;/20</span>
                    </label>
                    <input type="number" name="note_finale" id="note_finale" class="input-control"
                           step="0.001" min="0" max="20"
                           value="{{ old('note_finale', $grade->note_finale) }}"
                           placeholder="auto"
                           style="text-align:center; font-weight:700;">
                    <small style="color:var(--text-muted); font-size:0.78rem; display:block; margin-top:4px;">
                        Calculée automatiquement si laissée vide.
                    </small>
                </div>

            </div>

            {{-- Row 3 : Pts Jury + Résultat --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:8px;">

                <div class="form-group" style="margin-bottom:0;">
                    <label for="pts_jury" style="font-weight:600;">Points Jury</label>
                    <input type="number" name="pts_jury" id="pts_jury" class="input-control"
                           step="0.01" min="0"
                           value="{{ old('pts_jury', $grade->pts_jury) }}"
                           placeholder="0.00"
                           style="text-align:center;">
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="resultat" style="font-weight:600;">Résultat</label>
                    <select name="resultat" id="resultat" class="input-control">
                        @foreach($resultats as $r)
                            <option value="{{ $r }}" {{ (old('resultat', $grade->resultat) === $r) ? 'selected' : '' }}>
                                {{ $r ?: '— Aucun —' }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

        </div>

        {{-- ── Live preview bar ── --}}
        <div id="preview-bar"
             style="background:white; border:1px solid var(--border); border-radius:var(--radius);
                    padding:16px 22px; margin-top:16px; display:flex; align-items:center;
                    gap:24px; flex-wrap:wrap; box-shadow:var(--shadow-sm); font-size:0.9rem;">
            <span style="color:var(--text-muted); font-weight:600;">Aperçu :</span>
            <span>SS1 : <strong id="prev-ss1" style="color:var(--dark);">—</strong></span>
            <span>SS2 : <strong id="prev-ss2" style="color:var(--dark);">—</strong></span>
            <span style="font-size:1.05rem;">
                Finale :
                <strong id="prev-finale" style="color:var(--primary); font-size:1.15rem;">—</strong>
                <span style="color:var(--text-muted); font-size:0.82rem;">/20</span>
            </span>
            <span id="prev-mention" style="display:none; padding:3px 12px; border-radius:50px; font-size:0.8rem; font-weight:700;"></span>
        </div>

        {{-- ── Action buttons ── --}}
        <div style="display:flex; gap:12px; justify-content:space-between; align-items:center;
                    margin-top:24px; flex-wrap:wrap;">

            {{-- Delete button on the left --}}
            <form action="{{ route('admin.grades.destroy', $grade->id) }}" method="POST"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer la note de {{ addslashes($grade->element_pedagogique) }} ({{ $grade->semestre }}) pour {{ addslashes($fullName) }} ?')">
                @csrf @method('DELETE')
                <button type="submit"
                        style="display:inline-flex; align-items:center; gap:7px; padding:11px 22px;
                               border:1px solid #fca5a5; background:var(--danger-light); color:var(--danger);
                               border-radius:var(--radius-sm); font-weight:600; cursor:pointer; font-size:0.9rem;
                               transition:var(--transition);"
                        onmouseover="this.style.background='var(--danger)';this.style.color='white'"
                        onmouseout="this.style.background='var(--danger-light)';this.style.color='var(--danger)'">
                    <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                    Supprimer la note
                </button>
            </form>

            {{-- Save / Cancel on the right --}}
            <div style="display:flex; gap:10px;">
                <a href="{{ route('admin.grades.student', $grade->user_id) }}"
                   class="btn btn-secondary" style="padding:11px 24px;">
                    Annuler
                </a>
                <button type="submit" class="btn btn-primary"
                        style="padding:11px 28px; display:inline-flex; align-items:center; gap:8px;">
                    <i data-lucide="save" style="width:17px;height:17px;"></i>
                    Enregistrer les modifications
                </button>
            </div>

        </div>

    </form>

</div>
@endsection

@section('scripts')
<script>
(function () {
    const ss1Input    = document.getElementById('note_ss1');
    const ss2Input    = document.getElementById('note_ss2');
    const finaleInput = document.getElementById('note_finale');

    const prevSs1    = document.getElementById('prev-ss1');
    const prevSs2    = document.getElementById('prev-ss2');
    const prevFinale = document.getElementById('prev-finale');
    const prevMention = document.getElementById('prev-mention');

    // Track if finale was manually set
    finaleInput.addEventListener('input', () => { finaleInput.dataset.manual = '1'; });

    function update() {
        const s1 = ss1Input.value.trim() !== ''    ? parseFloat(ss1Input.value)    : null;
        const s2 = ss2Input.value.trim() !== ''    ? parseFloat(ss2Input.value)    : null;
        let   fn = finaleInput.value.trim() !== '' ? parseFloat(finaleInput.value) : null;

        // Auto-compute if not manually set
        if (!finaleInput.dataset.manual) {
            if (s1 !== null && s2 !== null)      fn = (s1 + s2) / 2;
            else if (s1 !== null)                fn = s1;
            else if (s2 !== null)                fn = s2;
            else                                 fn = null;
            if (fn !== null) finaleInput.value = fn.toFixed(3);
            else             finaleInput.value = '';
        }

        // Preview bar
        prevSs1.textContent    = s1 !== null ? s1.toFixed(2)  : '—';
        prevSs2.textContent    = s2 !== null ? s2.toFixed(2)  : '—';
        prevFinale.textContent = fn !== null ? fn.toFixed(2)  : '—';

        // Color + mention
        if (fn !== null) {
            if (fn >= 16)      { prevFinale.style.color = '#15803d'; showMention('Très bien',  '#15803d', '#dcfce7'); }
            else if (fn >= 14) { prevFinale.style.color = 'var(--success)'; showMention('Bien',        'var(--success)', 'var(--success-light)'); }
            else if (fn >= 12) { prevFinale.style.color = 'var(--info)';    showMention('Assez bien', 'var(--info)', 'var(--info-light)'); }
            else if (fn >= 10) { prevFinale.style.color = 'var(--primary)'; showMention('Passable',   'var(--primary)', 'var(--primary-light)'); }
            else if (fn >= 7)  { prevFinale.style.color = 'var(--warning)'; showMention('Insuffisant','var(--warning)', 'var(--warning-light)'); }
            else               { prevFinale.style.color = 'var(--danger)';  showMention('Échec',      'var(--danger)',  'var(--danger-light)'); }
        } else {
            prevFinale.style.color = 'var(--primary)';
            prevMention.style.display = 'none';
        }
    }

    function showMention(text, color, bg) {
        prevMention.textContent    = text;
        prevMention.style.color    = color;
        prevMention.style.background = bg;
        prevMention.style.display  = 'inline-block';
    }

    ss1Input.addEventListener('input',    update);
    ss2Input.addEventListener('input',    update);
    finaleInput.addEventListener('input', update);

    // Run once on load to populate the preview bar
    update();
})();
</script>
@endsection
