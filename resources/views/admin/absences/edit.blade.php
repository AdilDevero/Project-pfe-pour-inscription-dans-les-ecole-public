@extends('layouts.app')

@section('title', 'Modifier l\'Absence — Administration')

@section('content')
<div class="container section-padding">

    {{-- Header --}}
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 2.2rem; color: var(--primary); margin-bottom: 4px;">Modifier l'Absence</h1>
            <p style="color: var(--text-muted);">
                Élève : <strong>{{ $absence->user->studentProfile ? $absence->user->studentProfile->first_name . ' ' . $absence->user->studentProfile->last_name : $absence->user->name }}</strong>
            </p>
        </div>
        <a href="{{ route('admin.absences.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Retour à la liste
        </a>
    </div>

    @if($errors->any())
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fca5a5; padding: 14px 18px; border-radius: var(--radius); color: #b91c1c;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 28px; align-items: start;">

        {{-- Left: Edit Form --}}
        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
            <div style="padding: 20px 24px; border-bottom: 1px solid var(--border);">
                <h2 style="font-size: 1.15rem; font-weight: 700; color: var(--dark); display: flex; align-items: center; gap: 8px; margin: 0;">
                    <i data-lucide="edit-2" style="width: 18px; height: 18px; color: var(--primary);"></i>
                    Détails de l'absence
                </h2>
            </div>
            <form action="{{ route('admin.absences.update', $absence->id) }}" method="POST" style="padding: 24px;">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label style="font-size: 0.8rem; font-weight: 700;">Date <span style="color: var(--danger);">*</span></label>
                        <input type="date" name="date" class="input-control" value="{{ old('date', $absence->date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label style="font-size: 0.8rem; font-weight: 700;">Créneau <span style="color: var(--danger);">*</span></label>
                        <select name="time_slot" class="input-control" required>
                            @foreach($timeSlots as $slot)
                                <option value="{{ $slot }}" {{ old('time_slot', $absence->time_slot) === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 700;">Matière</label>
                    <select name="subject" class="input-control">
                        <option value="">-- Aucune --</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s }}" {{ old('subject', $absence->subject) === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                <hr style="border: 0; border-top: 1px solid var(--border); margin: 24px 0;">

                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 700;">Statut <span style="color: var(--danger);">*</span></label>
                    <div style="display: flex; gap: 12px; margin-top: 6px;">
                        <label style="display: flex; align-items: center; gap: 8px; padding: 12px 20px; border: 2px solid var(--border); border-radius: var(--radius); cursor: pointer; flex: 1; transition: all 0.2s; text-transform: none; font-size: 0.95rem; font-weight: 500;" id="label-unjustified">
                            <input type="radio" name="status" value="unjustified" {{ old('status', $absence->status) === 'unjustified' ? 'checked' : '' }} onchange="toggleJustification()" style="accent-color: var(--danger);">
                            <i data-lucide="x-circle" style="width: 18px; height: 18px; color: var(--danger);"></i>
                            Non justifiée
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; padding: 12px 20px; border: 2px solid var(--border); border-radius: var(--radius); cursor: pointer; flex: 1; transition: all 0.2s; text-transform: none; font-size: 0.95rem; font-weight: 500;" id="label-justified">
                            <input type="radio" name="status" value="justified" {{ old('status', $absence->status) === 'justified' ? 'checked' : '' }} onchange="toggleJustification()" style="accent-color: var(--success);">
                            <i data-lucide="check-circle-2" style="width: 18px; height: 18px; color: var(--success);"></i>
                            Justifiée
                        </label>
                    </div>
                </div>

                <div class="form-group" id="justificationBlock" style="display: {{ old('status', $absence->status) === 'justified' ? 'block' : 'none' }};">
                    <label style="font-size: 0.8rem; font-weight: 700;">Motif de justification <span style="color: var(--danger);">*</span></label>
                    <select name="justification_reason" class="input-control">
                        <option value="">-- Choisir un motif --</option>
                        @php
                            $reasons = ['Certificat médical', 'Motif familial', 'Billet de rentrée administratif', 'Panne de transport', 'Autre motif justifié'];
                        @endphp
                        @foreach($reasons as $reason)
                            <option value="{{ $reason }}" {{ old('justification_reason', $absence->justification_reason) === $reason ? 'selected' : '' }}>{{ $reason }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="font-size: 0.8rem; font-weight: 700;">Commentaires</label>
                    <textarea name="comments" class="input-control" rows="3" placeholder="Remarques internes (optionnel)">{{ old('comments', $absence->comments) }}</textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                    <a href="{{ route('admin.absences.index') }}" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 28px;">
                        <i data-lucide="save" style="width: 16px; height: 16px;"></i> Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

        {{-- Right: Summary Card --}}
        <div>
            <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border); background: var(--primary-light);">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--primary); margin: 0;">Informations de l'Élève</h3>
                </div>
                <div style="padding: 20px 24px; display: flex; flex-direction: column; gap: 16px;">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Nom Complet</span>
                        <span style="font-weight: 600; color: var(--dark);">
                            {{ $absence->user->studentProfile ? $absence->user->studentProfile->first_name . ' ' . $absence->user->studentProfile->last_name : $absence->user->name }}
                        </span>
                    </div>
                    @if($absence->user->studentProfile)
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Code Massar</span>
                            <span style="font-weight: 600; color: var(--dark);">{{ $absence->user->studentProfile->massar_code }}</span>
                        </div>
                    @endif
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Classe</span>
                        <span style="font-weight: 600; color: var(--primary);">{{ $absence->class_name }}</span>
                    </div>
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Année Scolaire</span>
                        <span style="font-weight: 500;">{{ $absence->academic_year }}</span>
                    </div>
                    <hr style="border: 0; border-top: 1px solid var(--border);">
                    <div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Date d'enregistrement</span>
                        <span style="font-weight: 500; font-size: 0.9rem;">{{ $absence->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                    @if($absence->justified_at)
                        <div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; display: block;">Justifiée le</span>
                            <span style="font-weight: 500; font-size: 0.9rem; color: var(--success);">{{ $absence->justified_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Delete Card --}}
            <div style="background: white; border: 1px solid rgba(198, 40, 40, 0.15); border-radius: var(--radius); overflow: hidden; margin-top: 20px; box-shadow: var(--shadow-sm);">
                <div style="padding: 20px 24px;">
                    <h3 style="font-size: 0.95rem; font-weight: 700; color: var(--danger); margin-bottom: 8px;">Zone de suppression</h3>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 16px;">Supprimer définitivement cet enregistrement d'absence.</p>
                    <form action="{{ route('admin.absences.destroy', $absence->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette absence ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="width: 100%; padding: 10px; font-size: 0.9rem;">
                            <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i> Supprimer l'absence
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleJustification() {
        const status = document.querySelector('input[name="status"]:checked').value;
        const block = document.getElementById('justificationBlock');
        block.style.display = status === 'justified' ? 'block' : 'none';
    }
</script>
@endsection
