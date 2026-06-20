@extends('layouts.app')

@section('title', 'Gestion des Absences — Administration')

@section('content')
<div class="container section-padding">

    {{-- Header --}}
    <div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 2.2rem; color: var(--primary); margin-bottom: 4px;">Gestion des Absences</h1>
            <p style="color: var(--text-muted);">Suivez, justifiez et enregistrez les absences des élèves.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.absences.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px;">
                <i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i> Enregistrer des absences
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 6px;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Tableau de bord
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="margin-bottom: 20px;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Metrics Row -->
    <section style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--primary); box-shadow: var(--shadow-sm);">
            <div>
                <h4 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Total Absences</h4>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--dark);">{{ $stats['total'] }}</div>
            </div>
            <div style="width: 45px; height: 45px; background: var(--primary-light); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="calendar" style="width: 20px; height: 20px;"></i>
            </div>
        </div>

        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--danger); box-shadow: var(--shadow-sm);">
            <div>
                <h4 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Non justifiées</h4>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--danger);">{{ $stats['unjustified'] }}</div>
            </div>
            <div style="width: 45px; height: 45px; background: var(--danger-light); color: var(--danger); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="alert-circle" style="width: 20px; height: 20px;"></i>
            </div>
        </div>

        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--success); box-shadow: var(--shadow-sm);">
            <div>
                <h4 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Justifiées</h4>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--success);">{{ $stats['justified'] }}</div>
            </div>
            <div style="width: 45px; height: 45px; background: var(--success-light); color: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="check-circle-2" style="width: 20px; height: 20px;"></i>
            </div>
        </div>

        <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--info); box-shadow: var(--shadow-sm);">
            <div>
                <h4 style="font-size: 0.9rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 4px;">Taux de Justification</h4>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--info);">{{ $stats['rate'] }}%</div>
            </div>
            <div style="width: 45px; height: 45px; background: var(--info-light); color: var(--info); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i data-lucide="percent" style="width: 20px; height: 20px;"></i>
            </div>
        </div>
    </section>

    <!-- Filters Bar -->
    <section style="background: white; border: 1px solid var(--border); border-radius: var(--radius); padding: 20px; margin-bottom: 24px; box-shadow: var(--shadow-sm);">
        <form action="{{ route('admin.absences.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="search" style="font-size: 0.75rem; font-weight: 700;">Élève</label>
                <input type="text" name="search" id="search" class="input-control" value="{{ request('search') }}" placeholder="Nom, Massar...">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="class_name" style="font-size: 0.75rem; font-weight: 700;">Classe</label>
                <select name="class_name" id="class_name" class="input-control">
                    <option value="">Toutes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c }}" {{ request('class_name') === $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="academic_year" style="font-size: 0.75rem; font-weight: 700;">Année Scolaire</label>
                <select name="academic_year" id="academic_year" class="input-control">
                    <option value="">Toutes</option>
                    @foreach($academicYears as $y)
                        <option value="{{ $y }}" {{ request('academic_year') === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="status" style="font-size: 0.75rem; font-weight: 700;">Statut</label>
                <select name="status" id="status" class="input-control">
                    <option value="">Tous</option>
                    <option value="unjustified" {{ request('status') === 'unjustified' ? 'selected' : '' }}>Non justifiée</option>
                    <option value="justified" {{ request('status') === 'justified' ? 'selected' : '' }}>Justifiée</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="date_from" style="font-size: 0.75rem; font-weight: 700;">Depuis le</label>
                <input type="date" name="date_from" id="date_from" class="input-control" value="{{ request('date_from') }}">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="date_to" style="font-size: 0.75rem; font-weight: 700;">Jusqu'au</label>
                <input type="date" name="date_to" id="date_to" class="input-control" value="{{ request('date_to') }}">
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 11px 15px; font-size: 0.9rem; height: 44px;">
                    Filtrer
                </button>
                @if(request()->anyFilled(['search', 'class_name', 'academic_year', 'status', 'date_from', 'date_to']))
                    <a href="{{ route('admin.absences.index') }}" class="btn btn-secondary" style="padding: 11px 15px; display: inline-flex; align-items: center; justify-content: center; height: 44px;" title="Réinitialiser">
                        <i data-lucide="rotate-ccw" style="width: 18px; height: 18px;"></i>
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Table -->
    <div style="background: white; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 1px solid var(--border); font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">
                    <th style="padding: 16px 20px;">Élève</th>
                    <th style="padding: 16px 20px;">Classe & Année</th>
                    <th style="padding: 16px 20px;">Date & Période</th>
                    <th style="padding: 16px 20px;">Matière</th>
                    <th style="padding: 16px 20px;">Statut</th>
                    <th style="padding: 16px 20px;">Motif</th>
                    <th style="padding: 16px 20px; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody style="font-size: 0.95rem; color: var(--text);">
                @forelse($absences as $absence)
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 600; color: var(--dark);">
                                {{ $absence->user->studentProfile ? $absence->user->studentProfile->first_name . ' ' . $absence->user->studentProfile->last_name : $absence->user->name }}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">
                                {{ $absence->user->studentProfile ? $absence->user->studentProfile->massar_code : $absence->user->email }}
                            </div>
                        </td>
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 500;">{{ $absence->class_name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $absence->academic_year }}</div>
                        </td>
                        <td style="padding: 16px 20px;">
                            <div style="font-weight: 600; color: var(--primary);">{{ $absence->date->format('d/m/Y') }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted); display: inline-flex; align-items: center; gap: 4px;">
                                <i data-lucide="clock" style="width: 12px; height: 12px;"></i> {{ $absence->time_slot }}
                            </div>
                        </td>
                        <td style="padding: 16px 20px; font-weight: 500;">
                            {{ $absence->subject ?? 'N/A' }}
                        </td>
                        <td style="padding: 16px 20px;">
                            @if($absence->status === 'justified')
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: var(--success-light); color: var(--success); border-radius: 50px; font-size: 0.8rem; font-weight: 600;"
                                      title="Justifiée par {{ $absence->justifiedBy ? $absence->justifiedBy->name : 'un admin' }} le {{ $absence->justified_at ? $absence->justified_at->format('d/m/Y à H:i') : '' }}">
                                    <i data-lucide="check" style="width: 12px; height: 12px;"></i> Justifiée
                                </span>
                            @else
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: var(--danger-light); color: var(--danger); border-radius: 50px; font-size: 0.8rem; font-weight: 600;">
                                    <i data-lucide="x" style="width: 12px; height: 12px;"></i> Non justifiée
                                </span>
                            @endif
                        </td>

                        {{-- Motif --}}
                        <td style="padding: 16px 20px; max-width: 220px;">
                            @if($absence->justification_reason)
                                <div style="font-size: 0.85rem; color: var(--dark); line-height: 1.5;">
                                    {{ $absence->justification_reason }}
                                </div>
                                @if($absence->justified_at)
                                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 3px;">
                                        {{ $absence->justified_at->format('d/m/Y') }}
                                        @if($absence->justifiedBy)
                                            — {{ $absence->justifiedBy->name }}
                                        @endif
                                    </div>
                                @endif
                            @else
                                <span style="color: var(--text-muted); font-size: 0.85rem;">—</span>
                            @endif
                        </td>

                        <td style="padding: 16px 20px; text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                @if($absence->status === 'unjustified')
                                    <button onclick="openJustifyModal('{{ route('admin.absences.justify', $absence->id) }}', '{{ $absence->user->studentProfile ? $absence->user->studentProfile->first_name . ' ' . $absence->user->studentProfile->last_name : $absence->user->name }}', '{{ $absence->date->format('d/m/Y') }}')" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; height: 32px; background: var(--success-light); border-color: rgba(46, 125, 50, 0.2); color: var(--success) !important; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Justifier l'absence">
                                        <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Justifier
                                    </button>
                                @endif
                                <a href="{{ route('admin.absences.edit', $absence->id) }}" class="btn btn-secondary" style="padding: 6px 10px; font-size: 0.8rem; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Modifier l'absence">
                                    <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                </a>
                                <form action="{{ route('admin.absences.destroy', $absence->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette absence ?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-secondary" style="padding: 6px 10px; font-size: 0.8rem; height: 32px; color: var(--danger) !important; border-color: rgba(198, 40, 40, 0.1); background: var(--danger-light); display: inline-flex; align-items: center; justify-content: center;" title="Supprimer">
                                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 50px;">
                            <i data-lucide="inbox" style="width: 48px; height: 48px; display: block; margin: 0 auto 12px; color: var(--border);"></i>
                            Aucune absence enregistrée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Custom Pagination -->
    @if($absences->hasPages())
        <div style="margin-top: 24px; display: flex; justify-content: space-between; align-items: center; background: white; padding: 16px 20px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-sm);">
            <div style="font-size: 0.9rem; color: var(--text-muted);">
                Affichage de {{ $absences->firstItem() ?? 0 }} à {{ $absences->lastItem() ?? 0 }} sur {{ $absences->total() }} absences
            </div>
            <div style="display: flex; gap: 8px;">
                @if($absences->onFirstPage())
                    <span class="btn btn-secondary" style="cursor: not-allowed; opacity: 0.5; padding: 8px 16px; font-size: 0.85rem;">Précédent</span>
                @else
                    <a href="{{ $absences->previousPageUrl() }}" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">Précédent</a>
                @endif

                @if($absences->hasMorePages())
                    <a href="{{ $absences->nextPageUrl() }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Suivant</a>
                @else
                    <span class="btn btn-primary" style="cursor: not-allowed; opacity: 0.5; padding: 8px 16px; font-size: 0.85rem; background-color: var(--primary-dark);">Suivant</span>
                @endif
            </div>
        </div>
    @endif

</div>

<!-- Justify Modal -->
<div id="justifyModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(2px);">
    <div style="background: white; border-radius: var(--radius); width: 100%; max-width: 500px; box-shadow: var(--shadow-lg); overflow: hidden; animation: slideIn 0.3s ease-out;">
        <div style="padding: 20px; background: var(--primary); color: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: white; font-size: 1.25rem;">Justifier l'absence</h3>
            <button onclick="closeJustifyModal()" style="background: none; border: none; color: white; cursor: pointer; font-size: 1.25rem;">&times;</button>
        </div>
        <form id="justifyForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PATCH')
            
            <p style="margin-bottom: 20px; font-size: 0.95rem; color: var(--text);">
                Élève : <strong id="modalStudentName" style="color: var(--dark);"></strong><br>
                Date de l'absence : <strong id="modalAbsenceDate" style="color: var(--primary);"></strong>
            </p>

            <div class="form-group">
                <label style="font-weight: 700; font-size: 0.8rem; display: block; margin-bottom: 8px;">
                    Motif de justification <span style="color: var(--danger);">*</span>
                </label>
                {{-- Quick-pick chips --}}
                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px;">
                    <button type="button" class="motif-chip" data-motif="Certificat médical">Certificat médical</button>
                    <button type="button" class="motif-chip" data-motif="Motif familial">Motif familial</button>
                    <button type="button" class="motif-chip" data-motif="Billet de rentrée">Billet de rentrée</button>
                    <button type="button" class="motif-chip" data-motif="Panne de transport">Panne de transport</button>
                    <button type="button" class="motif-chip" data-motif="Autorisation parentale">Autorisation parentale</button>
                    <button type="button" class="motif-chip" data-motif="Autre">Autre</button>
                </div>
                <textarea name="justification_reason"
                          id="justification_reason"
                          class="input-control"
                          rows="3"
                          required
                          placeholder="Saisissez ou sélectionnez un motif ci-dessus…"
                          style="width: 100%; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                <button type="button" onclick="closeJustifyModal()" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary" style="background: var(--success);">Valider la justification</button>
            </div>
        </form>
    </div>
</div>

<style>
@keyframes slideIn {
    from { transform: translateY(-30px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.motif-chip {
    padding: 4px 12px;
    font-size: 0.78rem;
    border: 1px solid var(--border);
    border-radius: 50px;
    background: #f8fafc;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s, color 0.15s;
    color: var(--dark);
}
.motif-chip:hover,
.motif-chip.active {
    background: var(--primary-light);
    border-color: var(--primary);
    color: var(--primary);
    font-weight: 600;
}
</style>

<script>
    // ── Motif chips ───────────────────────────────────────────────────────
    document.querySelectorAll('.motif-chip').forEach(function (chip) {
        chip.addEventListener('click', function () {
            document.getElementById('justification_reason').value = this.dataset.motif;
            document.querySelectorAll('.motif-chip').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Reset chip active state when modal opens
    function resetChips() {
        document.querySelectorAll('.motif-chip').forEach(c => c.classList.remove('active'));
        document.getElementById('justification_reason').value = '';
    }
    function openJustifyModal(actionUrl, studentName, absenceDate) {
        document.getElementById('justifyForm').action = actionUrl;
        document.getElementById('modalStudentName').textContent = studentName;
        document.getElementById('modalAbsenceDate').textContent = absenceDate;
        resetChips();
        const modal = document.getElementById('justifyModal');
        modal.style.display = 'flex';
    }

    function closeJustifyModal() {
        const modal = document.getElementById('justifyModal');
        modal.style.display = 'none';
    }

    // Close modal if clicked outside container
    window.onclick = function(event) {
        const modal = document.getElementById('justifyModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>
@endsection
