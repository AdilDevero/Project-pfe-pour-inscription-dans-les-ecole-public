@extends('layouts.app')

@section('title', 'Nouvelle Convocation aux Examens')

@section('content')
<div class="container section-padding">

    {{-- Page Header --}}
    <div style="margin-bottom: 30px;">
        <a href="{{ route('admin.convocation.index') }}" style="font-weight:600; display:inline-flex; align-items:center; gap:4px; margin-bottom:10px; color:var(--primary); text-decoration:none;">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Retour à la liste
        </a>
        <h1 style="font-size:2.2rem; color:var(--primary);">Nouvelle Convocation aux Examens</h1>
        <p style="color:var(--text-muted);">Remplissez le formulaire pour générer et télécharger la convocation d'un élève.</p>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.convocation.store') }}" method="POST" id="convocation-form">
        @csrf

        {{-- ── Section 1 : Informations générales ── --}}
        <div style="background:#fff; border:1px solid var(--border); border-radius:var(--radius); padding:28px; margin-bottom:24px;">
            <h2 style="font-size:1.1rem; font-weight:700; color:var(--dark); margin-bottom:20px; display:flex; align-items:center; gap:8px;">
                <i data-lucide="user" style="width:18px;height:18px;color:var(--primary);"></i>
                Informations de l'élève
            </h2>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">

                <div class="form-group">
                    <label for="student_id" style="font-weight:600;">Élève <span style="color:var(--danger);">*</span></label>
                    <select name="student_id" id="student_id" class="input-control" required>
                        <option value="">-- Sélectionner un élève --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }} — {{ $student->email }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="group_name" style="font-weight:600;">Groupe / Classe <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="group_name" id="group_name" class="input-control"
                           placeholder="ex. 2ème Bac Sciences Ex. — Groupe A"
                           value="{{ old('group_name') }}" required>
                </div>

                <div class="form-group">
                    <label for="exam_session" style="font-weight:600;">Session d'examen <span style="color:var(--danger);">*</span></label>
                    <select name="exam_session" id="exam_session" class="input-control" required>
                        <option value="">-- Sélectionner la session --</option>
                        <option value="Session de Juin {{ date('Y') }}"   {{ old('exam_session') == 'Session de Juin '.date('Y')   ? 'selected' : '' }}>Session de Juin {{ date('Y') }}</option>
                        <option value="Session de Juillet {{ date('Y') }}" {{ old('exam_session') == 'Session de Juillet '.date('Y') ? 'selected' : '' }}>Session de Juillet {{ date('Y') }}</option>
                        <option value="Session de Rattrapage {{ date('Y') }}" {{ old('exam_session') == 'Session de Rattrapage '.date('Y') ? 'selected' : '' }}>Session de Rattrapage {{ date('Y') }}</option>
                        <option value="Session Ordinaire {{ date('Y') }}" {{ old('exam_session') == 'Session Ordinaire '.date('Y') ? 'selected' : '' }}>Session Ordinaire {{ date('Y') }}</option>
                        <option value="custom">Autre (préciser ci-dessous)</option>
                    </select>
                    <input type="text" name="exam_session_custom" id="exam_session_custom" class="input-control"
                           placeholder="Ex. Session Spéciale Décembre 2026"
                           value="{{ old('exam_session_custom') }}"
                           style="margin-top:8px; display:none;">
                </div>

                <div class="form-group">
                    <label for="exam_location" style="font-weight:600;">Lieu des examens</label>
                    <input type="text" name="exam_location" id="exam_location" class="input-control"
                           placeholder="ex. Lycée Mohamed El Kaghat — Salle principale"
                           value="{{ old('exam_location') }}">
                    <small style="color:var(--text-muted);">Laisser vide pour utiliser l'établissement par défaut.</small>
                </div>

            </div>
        </div>

        {{-- ── Section 2 : Matières ── --}}
        <div style="background:#fff; border:1px solid var(--border); border-radius:var(--radius); padding:28px; margin-bottom:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
                <h2 style="font-size:1.1rem; font-weight:700; color:var(--dark); display:flex; align-items:center; gap:8px; margin:0;">
                    <i data-lucide="book-open" style="width:18px;height:18px;color:var(--primary);"></i>
                    Matières & Calendrier des Épreuves
                </h2>
                <div style="display:flex; gap:8px;">
                    <button type="button" id="select-all-btn" class="btn btn-secondary" style="padding:7px 14px; font-size:0.85rem;">
                        Tout sélectionner
                    </button>
                    <button type="button" id="deselect-all-btn" class="btn btn-secondary" style="padding:7px 14px; font-size:0.85rem;">
                        Tout désélectionner
                    </button>
                </div>
            </div>

            <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:16px;">
                Cochez les matières à inclure dans la convocation, puis renseignez la date, l'heure et la salle pour chaque épreuve.
            </p>

            <div id="modules-container">
                @foreach($modules as $idx => $mod)
                <div class="module-row" data-index="{{ $idx }}"
                     style="border:1px solid var(--border); border-radius:var(--radius); padding:14px 16px; margin-bottom:10px; transition:var(--transition);">

                    {{-- Checkbox row --}}
                    <div style="display:flex; align-items:center; gap:10px;">
                        <input type="checkbox"
                               class="module-checkbox"
                               id="mod_chk_{{ $idx }}"
                               data-index="{{ $idx }}"
                               style="width:18px; height:18px; cursor:pointer; accent-color:var(--primary);">
                        <label for="mod_chk_{{ $idx }}"
                               style="font-weight:600; font-size:0.97rem; cursor:pointer; flex:1; margin:0;">
                            {{ $mod }}
                        </label>
                        {{-- Hidden name field submitted only when checked --}}
                        <input type="hidden" class="mod-name-field" name="" value="{{ $mod }}" disabled>
                    </div>

                    {{-- Detail fields (hidden until checked) --}}
                    <div class="module-details" id="mod_details_{{ $idx }}"
                         style="display:none; margin-top:14px; padding-top:14px; border-top:1px dashed var(--border);">
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
                            <div>
                                <label style="font-size:0.85rem; font-weight:600; display:block; margin-bottom:4px;">
                                    Date de l'épreuve <span style="color:var(--danger);">*</span>
                                </label>
                                <input type="date"
                                       class="input-control mod-date"
                                       name=""
                                       min="{{ date('Y-m-d') }}"
                                       style="width:100%;">
                            </div>
                            <div>
                                <label style="font-size:0.85rem; font-weight:600; display:block; margin-bottom:4px;">Heure de début</label>
                                <input type="time"
                                       class="input-control mod-time"
                                       name=""
                                       placeholder="08:00"
                                       style="width:100%;">
                            </div>
                            <div>
                                <label style="font-size:0.85rem; font-weight:600; display:block; margin-bottom:4px;">Salle / Amphi</label>
                                <input type="text"
                                       class="input-control mod-room"
                                       name=""
                                       placeholder="ex. Salle 12"
                                       style="width:100%;">
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <p id="no-module-warning" style="display:none; color:var(--danger); font-size:0.9rem; margin-top:8px;">
                <i data-lucide="alert-circle" style="width:14px;height:14px;display:inline;"></i>
                Veuillez sélectionner au moins une matière.
            </p>
        </div>

        {{-- ── Actions ── --}}
        <div style="display:flex; gap:12px; justify-content:flex-end; flex-wrap:wrap;">
            <a href="{{ route('admin.convocation.index') }}" class="btn btn-secondary" style="padding:12px 28px;">
                Annuler
            </a>
            <button type="submit" class="btn btn-primary" style="padding:12px 28px; display:inline-flex; align-items:center; gap:8px;">
                <i data-lucide="file-down" style="width:18px;height:18px;"></i>
                Générer & Télécharger le PDF
            </button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const rows = document.querySelectorAll('.module-row');

    // ── Wire up each module row ──────────────────────────────────────────
    rows.forEach(row => {
        const idx        = row.dataset.index;
        const checkbox   = row.querySelector('.module-checkbox');
        const details    = document.getElementById('mod_details_' + idx);
        const nameField  = row.querySelector('.mod-name-field');
        const dateField  = row.querySelector('.mod-date');
        const timeField  = row.querySelector('.mod-time');
        const roomField  = row.querySelector('.mod-room');

        checkbox.addEventListener('change', function () {
            if (this.checked) {
                details.style.display = 'block';
                row.style.borderColor = 'var(--primary)';
                row.style.background  = '#f0faf4';
                // Enable / rename fields so they submit
                nameField.name  = `modules[${idx}][name]`;
                nameField.removeAttribute('disabled');
                dateField.name  = `modules[${idx}][exam_date]`;
                timeField.name  = `modules[${idx}][start_time]`;
                roomField.name  = `modules[${idx}][room]`;
            } else {
                details.style.display = 'none';
                row.style.borderColor = '';
                row.style.background  = '';
                // Disable so they don't submit
                nameField.name = '';
                nameField.setAttribute('disabled', 'disabled');
                dateField.name = '';
                timeField.name = '';
                roomField.name = '';
            }
            lucide.createIcons();
        });
    });

    // ── Select / Deselect all ────────────────────────────────────────────
    document.getElementById('select-all-btn').addEventListener('click', function () {
        rows.forEach(row => {
            const cb = row.querySelector('.module-checkbox');
            if (!cb.checked) { cb.checked = true; cb.dispatchEvent(new Event('change')); }
        });
    });
    document.getElementById('deselect-all-btn').addEventListener('click', function () {
        rows.forEach(row => {
            const cb = row.querySelector('.module-checkbox');
            if (cb.checked) { cb.checked = false; cb.dispatchEvent(new Event('change')); }
        });
    });

    // ── Custom session input toggle ──────────────────────────────────────
    const sessionSelect = document.getElementById('exam_session');
    const sessionCustom = document.getElementById('exam_session_custom');
    sessionSelect.addEventListener('change', function () {
        if (this.value === 'custom') {
            sessionCustom.style.display = 'block';
            sessionCustom.required = true;
            // Override the select value on submit via hidden field
        } else {
            sessionCustom.style.display = 'none';
            sessionCustom.required = false;
        }
    });

    // ── Form submission guard ────────────────────────────────────────────
    document.getElementById('convocation-form').addEventListener('submit', function (e) {
        const anyChecked = [...document.querySelectorAll('.module-checkbox')].some(c => c.checked);
        if (!anyChecked) {
            e.preventDefault();
            document.getElementById('no-module-warning').style.display = 'block';
            window.scrollTo({ top: document.getElementById('modules-container').offsetTop - 80, behavior: 'smooth' });
            return;
        }

        // If custom session, copy its value into the select before submit
        if (sessionSelect.value === 'custom') {
            const customVal = sessionCustom.value.trim();
            if (!customVal) {
                e.preventDefault();
                sessionCustom.focus();
                return;
            }
            // Inject a hidden input to replace the select value
            const hidden = document.createElement('input');
            hidden.type  = 'hidden';
            hidden.name  = 'exam_session';
            hidden.value = customVal;
            this.appendChild(hidden);
            sessionSelect.removeAttribute('name');
        }

        document.getElementById('no-module-warning').style.display = 'none';
    });
})();
</script>
@endsection
