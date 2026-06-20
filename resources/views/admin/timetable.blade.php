@extends('layouts.app')

@section('title', 'Emploi du Temps — Administration')

@section('content')
<div class="container section-padding">

    {{-- Header --}}
    <div style="margin-bottom:30px; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size:2.2rem; color:var(--primary); margin-bottom:4px;">Emploi du Temps</h1>
            <p style="color:var(--text-muted);">Créez et gérez les plannings hebdomadaires par classe.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px;">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Tableau de bord
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:20px; background:#fef2f2; border:1px solid #fca5a5; padding:14px 18px; border-radius:var(--radius); color:#b91c1c;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div style="display:grid; grid-template-columns:1fr 2fr; gap:28px; align-items:start;">

        {{-- ── Left: Add slot form ── --}}
        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:24px;">
            <h2 style="font-size:1.15rem; font-weight:700; color:var(--dark); margin-bottom:20px; display:flex; align-items:center; gap:8px;">
                <i data-lucide="plus-circle" style="width:18px;height:18px; color:var(--primary);"></i>
                Ajouter un créneau
            </h2>

            <form action="{{ route('admin.timetable.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Classe <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="class_name" class="input-control"
                        value="{{ old('class_name', $selectedClass) }}"
                        placeholder="Ex: 1ère Bac - Groupe A"
                        list="classes-list" required>
                    <datalist id="classes-list">
                        @foreach($classes as $c)<option value="{{ $c }}">@endforeach
                    </datalist>
                </div>

                <div class="form-group">
                    <label class="form-label">Année scolaire <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="academic_year" class="input-control"
                        value="{{ old('academic_year', $selectedYear) }}"
                        placeholder="Ex: 2026/2027" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Jour <span style="color:var(--danger);">*</span></label>
                    <select name="day_of_week" class="input-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach($days as $day)
                            <option value="{{ $day }}" {{ old('day_of_week') === $day ? 'selected' : '' }}>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Début <span style="color:var(--danger);">*</span></label>
                        <input type="time" name="start_time" class="input-control"
                            value="{{ old('start_time', '08:00') }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fin <span style="color:var(--danger);">*</span></label>
                        <input type="time" name="end_time" class="input-control"
                            value="{{ old('end_time', '10:00') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Matière <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="subject" class="input-control"
                        value="{{ old('subject') }}"
                        placeholder="Ex: Mathématiques"
                        list="subjects-list" required>
                    <datalist id="subjects-list">
                        @foreach($subjects as $s)<option value="{{ $s }}">@endforeach
                    </datalist>
                </div>

                <div class="form-group">
                    <label class="form-label">Professeur</label>
                    <input type="text" name="teacher_name" class="input-control"
                        value="{{ old('teacher_name') }}"
                        placeholder="Nom du professeur">
                </div>

                <div class="form-group">
                    <label class="form-label">Salle</label>
                    <input type="text" name="room" class="input-control"
                        value="{{ old('room') }}"
                        placeholder="Ex: Salle 12, Labo Physique">
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; margin-top:4px;">
                    <i data-lucide="plus" style="width:16px;height:16px;"></i> Ajouter le créneau
                </button>
            </form>
        </div>

        {{-- ── Right: Filter + Timetable grid ── --}}
        <div>

            {{-- Filter bar --}}
            <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:20px; margin-bottom:24px;">
                <form action="{{ route('admin.timetable') }}" method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
                    <div class="form-group" style="margin-bottom:0; flex:1; min-width:180px;">
                        <label class="form-label">Classe</label>
                        <input type="text" name="class_name" class="input-control"
                            value="{{ $selectedClass }}"
                            placeholder="Ex: 1ère Bac - Groupe A"
                            list="classes-list-filter">
                        <datalist id="classes-list-filter">
                            @foreach($classes as $c)<option value="{{ $c }}">@endforeach
                        </datalist>
                    </div>
                    <div class="form-group" style="margin-bottom:0; flex:1; min-width:140px;">
                        <label class="form-label">Année scolaire</label>
                        <input type="text" name="academic_year" class="input-control"
                            value="{{ $selectedYear }}"
                            list="years-list">
                        <datalist id="years-list">
                            @foreach($academicYears as $y)<option value="{{ $y }}">@endforeach
                            <option value="2026/2027">
                        </datalist>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:11px 22px;">
                        <i data-lucide="search" style="width:16px;height:16px;"></i> Afficher
                    </button>
                </form>
            </div>

            {{-- Timetable grid --}}
            @if($selectedClass)
                <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); overflow:hidden;">
                    <div style="padding:16px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-weight:700; color:var(--dark); font-size:1.05rem;">{{ $selectedClass }}</span>
                            <span style="margin-left:10px; font-size:.85rem; color:var(--text-muted);">{{ $selectedYear }}</span>
                        </div>
                        <span style="font-size:.85rem; color:var(--text-muted);">{{ $entries->count() }} créneau(x)</span>
                    </div>

                    @if($entries->isEmpty())
                        <div style="text-align:center; padding:50px; color:var(--text-muted);">
                            <i data-lucide="calendar-x" style="width:48px;height:48px; display:block; margin:0 auto 12px; color:var(--border);"></i>
                            Aucun créneau pour cette classe. Ajoutez-en via le formulaire.
                        </div>
                    @else
                        @php $byDay = $entries->groupBy('day_of_week'); @endphp
                        @foreach($days as $day)
                            @if(isset($byDay[$day]))
                                <div style="border-bottom:1px solid var(--border);">
                                    <div style="padding:10px 20px; background:var(--primary); color:white; font-weight:600; font-size:.9rem; letter-spacing:.5px; text-transform:uppercase;">
                                        {{ $day }}
                                    </div>
                                    @foreach($byDay[$day] as $slot)
                                        <div style="display:grid; grid-template-columns:110px 1fr auto; gap:16px; align-items:center; padding:14px 20px; border-bottom:1px solid #f3f4f6;">
                                            {{-- Time --}}
                                            <div style="display:flex; align-items:center; gap:6px; color:var(--primary); font-weight:600; font-size:.9rem;">
                                                <i data-lucide="clock" style="width:14px;height:14px;"></i>
                                                {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                            </div>
                                            {{-- Info --}}
                                            <div>
                                                <div style="font-weight:600; color:var(--dark);">{{ $slot->subject }}</div>
                                                <div style="font-size:.8rem; color:var(--text-muted); margin-top:2px; display:flex; gap:12px; flex-wrap:wrap;">
                                                    @if($slot->teacher_name)
                                                        <span><i data-lucide="user" style="width:12px;height:12px;"></i> {{ $slot->teacher_name }}</span>
                                                    @endif
                                                    @if($slot->room)
                                                        <span><i data-lucide="map-pin" style="width:12px;height:12px;"></i> {{ $slot->room }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                            {{-- Delete --}}
                                            <form action="{{ route('admin.timetable.destroy', $slot->id) }}" method="POST"
                                                onsubmit="return confirm('Supprimer ce créneau ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" style="background:none; border:none; cursor:pointer; color:var(--danger); padding:4px;" title="Supprimer">
                                                    <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
            @else
                <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:50px; text-align:center; color:var(--text-muted);">
                    <i data-lucide="calendar" style="width:56px;height:56px; display:block; margin:0 auto 14px; color:var(--border);"></i>
                    Sélectionnez une classe ci-dessus pour afficher son emploi du temps.
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
