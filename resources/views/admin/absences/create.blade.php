@extends('layouts.app')

@section('title', 'Enregistrer des Absences — Administration')

@section('content')
<div class="container section-padding">

    {{-- Header --}}
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 2.2rem; color: var(--primary); margin-bottom: 4px;">Enregistrer des Absences</h1>
            <p style="color: var(--text-muted);">Sélectionnez une classe, une date et un créneau, puis cochez les élèves absents.</p>
        </div>
        <a href="{{ route('admin.absences.index') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Retour à la liste
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fca5a5; padding: 14px 18px; border-radius: var(--radius); color: #b91c1c;">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fca5a5; padding: 14px 18px; border-radius: var(--radius); color: #b91c1c;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- Step 1: Select Class/Date --}}
    <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 24px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
        <h2 style="font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <span style="width: 28px; height: 28px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700;">1</span>
            Sélection de la Classe et du Créneau
        </h2>

        <form action="{{ route('admin.absences.create') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-size: 0.75rem; font-weight: 700;">Classe <span style="color: var(--danger);">*</span></label>
                <select name="class_name" class="input-control" required>
                    <option value="">-- Choisir une classe --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ $selectedClass === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-size: 0.75rem; font-weight: 700;">Année Scolaire <span style="color: var(--danger);">*</span></label>
                <select name="academic_year" class="input-control" required>
                    @foreach($academicYears as $y)
                        <option value="{{ $y }}" {{ $selectedYear === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                    @if(!$academicYears->contains('2026/2027'))
                        <option value="2026/2027" {{ $selectedYear === '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                    @endif
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-size: 0.75rem; font-weight: 700;">Date <span style="color: var(--danger);">*</span></label>
                <input type="date" name="date" class="input-control" value="{{ $selectedDate }}" required>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label style="font-size: 0.75rem; font-weight: 700;">Créneau <span style="color: var(--danger);">*</span></label>
                <select name="time_slot" class="input-control" required>
                    @foreach($timeSlots as $slot)
                        <option value="{{ $slot }}" {{ $selectedSlot === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 11px 20px; height: 44px;">
                <i data-lucide="search" style="width: 16px; height: 16px;"></i> Charger les élèves
            </button>
        </form>
    </div>

    {{-- Step 2: Student List --}}
    @if($selectedClass && $students->count() > 0)
        <form action="{{ route('admin.absences.store') }}" method="POST">
            @csrf
            <input type="hidden" name="academic_year" value="{{ $selectedYear }}">
            <input type="hidden" name="class_name" value="{{ $selectedClass }}">
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            <input type="hidden" name="time_slot" value="{{ $selectedSlot }}">

            <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
                {{-- Header --}}
                <div style="padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                    <div>
                        <h2 style="font-size: 1.1rem; font-weight: 700; color: var(--dark); display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span style="width: 28px; height: 28px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700;">2</span>
                            Liste de Présence — {{ $selectedClass }}
                        </h2>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0; padding-left: 36px;">
                            {{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('l d F Y') }} — {{ $selectedSlot }} — {{ $students->count() }} élève(s)
                        </p>
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="button" onclick="selectAll()" class="btn btn-secondary" style="padding: 6px 14px; font-size: 0.8rem; height: 32px; display: inline-flex; align-items: center; gap: 4px;">
                            <i data-lucide="check-square" style="width: 14px; height: 14px;"></i> Tout sélectionner
                        </button>
                        <button type="button" onclick="deselectAll()" class="btn btn-secondary" style="padding: 6px 14px; font-size: 0.8rem; height: 32px; display: inline-flex; align-items: center; gap: 4px;">
                            <i data-lucide="square" style="width: 14px; height: 14px;"></i> Tout désélectionner
                        </button>
                    </div>
                </div>

                {{-- Subject selector --}}
                <div style="padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid var(--border);">
                    <div class="form-group" style="margin-bottom: 0; max-width: 350px;">
                        <label style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">Matière (optionnel)</label>
                        <select name="subject" class="input-control">
                            <option value="">-- Sélectionner une matière --</option>
                            @foreach($subjects as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Students --}}
                <div style="max-height: 600px; overflow-y: auto;">
                    @foreach($students as $index => $assignment)
                        @php
                            $student = $assignment->user;
                            $profile = $student->studentProfile;
                            $studentName = $profile ? $profile->first_name . ' ' . $profile->last_name : $student->name;
                            $massar = $profile ? $profile->massar_code : '';
                        @endphp
                        <div class="student-row" style="display: grid; grid-template-columns: auto 1fr auto; gap: 16px; align-items: center; padding: 14px 24px; border-bottom: 1px solid #f1f5f9; transition: background 0.2s;"
                             onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                            {{-- Checkbox --}}
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="absent_students[]" value="{{ $student->id }}" class="absence-checkbox"
                                    style="width: 20px; height: 20px; accent-color: var(--danger); cursor: pointer; border-radius: 4px;">
                            </label>

                            {{-- Student Info --}}
                            <div>
                                <div style="font-weight: 600; color: var(--dark); font-size: 0.95rem;">
                                    <span style="color: var(--text-muted); font-weight: 500; font-size: 0.85rem; margin-right: 8px;">{{ $index + 1 }}.</span>
                                    {{ $studentName }}
                                </div>
                                @if($massar)
                                    <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">
                                        Code Massar : {{ $massar }}
                                    </div>
                                @endif
                            </div>

                            {{-- Comment input --}}
                            <div style="width: 220px;">
                                <input type="text" name="comments[{{ $student->id }}]" class="input-control" placeholder="Remarque (optionnel)" style="font-size: 0.82rem; padding: 8px 12px; height: 36px;">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer / Submit --}}
                <div style="padding: 20px 24px; background: #f8fafc; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                    <div style="font-size: 0.9rem; color: var(--text-muted);">
                        <span id="selectedCount">0</span> élève(s) marqué(s) absent(s) sur {{ $students->count() }}
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 0.95rem; gap: 8px; background: var(--danger);">
                        <i data-lucide="user-x" style="width: 18px; height: 18px;"></i> Enregistrer les absences
                    </button>
                </div>
            </div>
        </form>

    @elseif($selectedClass && $students->count() === 0)
        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 50px; text-align: center; color: var(--text-muted); box-shadow: var(--shadow-sm);">
            <i data-lucide="users" style="width: 48px; height: 48px; display: block; margin: 0 auto 12px; color: var(--border);"></i>
            <p style="font-size: 1rem; font-weight: 500;">Aucun élève affecté à la classe <strong style="color: var(--dark);">{{ $selectedClass }}</strong> pour l'année {{ $selectedYear }}.</p>
            <p style="font-size: 0.85rem;">Ajoutez des élèves via la page <a href="{{ route('admin.class_assignments') }}" style="font-weight: 600;">Affectation Classes</a>.</p>
        </div>
    @else
        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 50px; text-align: center; color: var(--text-muted); box-shadow: var(--shadow-sm);">
            <i data-lucide="users" style="width: 56px; height: 56px; display: block; margin: 0 auto 14px; color: var(--border);"></i>
            <p style="font-size: 1rem; font-weight: 500;">Sélectionnez une classe ci-dessus pour charger la liste des élèves.</p>
        </div>
    @endif

</div>
@endsection

@section('scripts')
<script>
    // Select all checkboxes
    function selectAll() {
        document.querySelectorAll('.absence-checkbox').forEach(cb => { cb.checked = true; });
        updateCount();
    }

    // Deselect all checkboxes
    function deselectAll() {
        document.querySelectorAll('.absence-checkbox').forEach(cb => { cb.checked = false; });
        updateCount();
    }

    // Update counter when checkboxes change
    function updateCount() {
        const checked = document.querySelectorAll('.absence-checkbox:checked').length;
        const counter = document.getElementById('selectedCount');
        if (counter) counter.textContent = checked;
    }

    // Attach event listeners to checkboxes
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.absence-checkbox').forEach(cb => {
            cb.addEventListener('change', updateCount);
        });
    });
</script>
@endsection
