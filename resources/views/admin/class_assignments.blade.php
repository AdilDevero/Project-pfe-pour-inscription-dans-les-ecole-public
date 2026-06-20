@extends('layouts.app')

@section('title', 'Affectation des Classes — Administration')

@section('content')
<div class="container section-padding">

    {{-- Header --}}
    <div style="margin-bottom:30px; display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div>
            <h1 style="font-size:2.2rem; color:var(--primary); margin-bottom:4px;">Affectation des Classes</h1>
            <p style="color:var(--text-muted);">Associez chaque élève validé à sa classe et filière pour l'année scolaire.</p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.timetable') }}" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px;">
                <i data-lucide="calendar" style="width:16px;height:16px;"></i> Emploi du Temps
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="display:inline-flex; align-items:center; gap:6px; padding:10px 18px;">
                <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Tableau de bord
            </a>
        </div>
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

        {{-- ── Left: Assign form ── --}}
        <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:24px;">
            <h2 style="font-size:1.15rem; font-weight:700; color:var(--dark); margin-bottom:20px; display:flex; align-items:center; gap:8px;">
                <i data-lucide="user-plus" style="width:18px;height:18px; color:var(--primary);"></i>
                Affecter un élève
            </h2>

            <form action="{{ route('admin.class_assignments.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Élève <span style="color:var(--danger);">*</span></label>
                    @if($students->isEmpty())
                        <p style="font-size:.85rem; color:var(--text-muted); background:#f9fafb; padding:10px; border-radius:6px; border:1px solid var(--border);">
                            Tous les élèves ont déjà été affectés pour l'année <strong>{{ $selectedYear }}</strong>.
                        </p>
                        <input type="hidden" name="user_id" value="">
                    @else
                        <select name="user_id" class="input-control" required>
                            <option value="">-- Sélectionner un élève --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} — {{ $student->email }}
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label">Classe <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="class_name" class="input-control"
                        value="{{ old('class_name', $selectedClass) }}"
                        placeholder="Ex: 1ère Bac - Groupe A"
                        list="classes-assign-list" required>
                    <datalist id="classes-assign-list">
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
                    <label class="form-label">Filière</label>
                    <select name="track" class="input-control">
                        <option value="">-- Choisir une filière --</option>
                        @foreach($tracks as $track)
                            <option value="{{ $track }}" {{ old('track') === $track ? 'selected' : '' }}>{{ $track }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Salle / Local</label>
                    <input type="text" name="room" class="input-control"
                        value="{{ old('room') }}"
                        placeholder="Ex: Salle 5, Bâtiment B">
                </div>

                <div class="form-group">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="input-control" rows="3"
                        placeholder="Observations ou remarques...">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;" {{ $students->isEmpty() ? 'disabled' : '' }}>
                    <i data-lucide="save" style="width:16px;height:16px;"></i> Enregistrer l'affectation
                </button>
            </form>
        </div>

        {{-- ── Right: Filter + Assignment table ── --}}
        <div>

            {{-- Filters --}}
            <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:20px; margin-bottom:24px;">
                <form action="{{ route('admin.class_assignments') }}" method="GET" style="display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
                    <div class="form-group" style="margin-bottom:0; flex:1; min-width:160px;">
                        <label class="form-label">Rechercher un élève</label>
                        <input type="text" name="search" class="input-control"
                            value="{{ request('search') }}"
                            placeholder="Nom ou email...">
                    </div>
                    <div class="form-group" style="margin-bottom:0; flex:1; min-width:160px;">
                        <label class="form-label">Classe</label>
                        <input type="text" name="class_name" class="input-control"
                            value="{{ $selectedClass }}"
                            list="classes-filter-list"
                            placeholder="Toutes les classes">
                        <datalist id="classes-filter-list">
                            @foreach($classes as $c)<option value="{{ $c }}">@endforeach
                        </datalist>
                    </div>
                    <div class="form-group" style="margin-bottom:0; width:130px;">
                        <label class="form-label">Année</label>
                        <input type="text" name="academic_year" class="input-control"
                            value="{{ $selectedYear }}"
                            list="years-filter-list">
                        <datalist id="years-filter-list">
                            @foreach($academicYears as $y)<option value="{{ $y }}">@endforeach
                            <option value="2026/2027">
                        </datalist>
                    </div>
                    <div style="display:flex; gap:8px;">
                        <button type="submit" class="btn btn-primary" style="padding:11px 18px;">
                            <i data-lucide="search" style="width:16px;height:16px;"></i> Filtrer
                        </button>
                        @if(request()->anyFilled(['search','class_name']))
                            <a href="{{ route('admin.class_assignments', ['academic_year' => $selectedYear]) }}"
                               class="btn btn-secondary" style="padding:11px 14px;" title="Réinitialiser">
                                <i data-lucide="rotate-ccw" style="width:16px;height:16px;"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Stats badges --}}
            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
                <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:14px 20px; flex:1; min-width:120px; text-align:center;">
                    <div style="font-size:1.6rem; font-weight:700; color:var(--primary);">{{ $assignments->total() }}</div>
                    <div style="font-size:.8rem; color:var(--text-muted);">Affectations</div>
                </div>
                @foreach($classes->take(4) as $cls)
                    <div style="background:white; border:1px solid var(--border); border-radius:var(--radius); padding:14px 20px; flex:1; min-width:120px; text-align:center;">
                        <div style="font-size:1.6rem; font-weight:700; color:var(--dark);">
                            {{ \App\Models\ClassAssignment::where('class_name',$cls)->where('academic_year',$selectedYear)->count() }}
                        </div>
                        <div style="font-size:.78rem; color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="{{ $cls }}">{{ $cls }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Table --}}
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Élève</th>
                            <th>Classe</th>
                            <th>Filière</th>
                            <th>Salle</th>
                            <th>Année</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $asgn)
                            <tr>
                                <td>
                                    <div style="font-weight:600; color:var(--dark);">{{ $asgn->user->name }}</div>
                                    <div style="font-size:.8rem; color:var(--text-muted);">{{ $asgn->user->email }}</div>
                                </td>
                                <td style="font-weight:600; color:var(--primary);">{{ $asgn->class_name }}</td>
                                <td>
                                    @if($asgn->track)
                                        <span style="background:#eef2ff; color:var(--primary); padding:3px 10px; border-radius:20px; font-size:.8rem; font-weight:600;">
                                            {{ $asgn->track }}
                                        </span>
                                    @else
                                        <span style="color:var(--text-muted);">—</span>
                                    @endif
                                </td>
                                <td style="font-size:.85rem;">{{ $asgn->room ?? '—' }}</td>
                                <td style="font-size:.85rem; color:var(--text-muted);">{{ $asgn->academic_year }}</td>
                                <td style="font-size:.82rem; color:var(--text-muted); max-width:160px;">
                                    {{ $asgn->notes ? \Illuminate\Support\Str::limit($asgn->notes, 50) : '—' }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.class_assignments.destroy', $asgn->id) }}" method="POST"
                                        onsubmit="return confirm('Supprimer cette affectation ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="background:none; border:none; cursor:pointer; color:var(--danger); padding:4px;" title="Supprimer">
                                            <i data-lucide="trash-2" style="width:16px;height:16px;"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; color:var(--text-muted); padding:40px;">
                                    <i data-lucide="users" style="width:48px;height:48px; display:block; margin:0 auto 12px; color:var(--border);"></i>
                                    Aucune affectation pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($assignments->hasPages())
                <div style="margin-top:20px; display:flex; justify-content:space-between; align-items:center; background:white; padding:14px 20px; border-radius:var(--radius); border:1px solid var(--border);">
                    <span style="font-size:.9rem; color:var(--text-muted);">
                        {{ $assignments->firstItem() }}–{{ $assignments->lastItem() }} sur {{ $assignments->total() }}
                    </span>
                    <div style="display:flex; gap:8px;">
                        @if($assignments->onFirstPage())
                            <span class="btn btn-secondary" style="cursor:not-allowed; opacity:.5; padding:8px 16px; font-size:.85rem;">Précédent</span>
                        @else
                            <a href="{{ $assignments->previousPageUrl() }}" class="btn btn-secondary" style="padding:8px 16px; font-size:.85rem;">Précédent</a>
                        @endif
                        @if($assignments->hasMorePages())
                            <a href="{{ $assignments->nextPageUrl() }}" class="btn btn-primary" style="padding:8px 16px; font-size:.85rem;">Suivant</a>
                        @else
                            <span class="btn btn-primary" style="cursor:not-allowed; opacity:.5; padding:8px 16px; font-size:.85rem;">Suivant</span>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
