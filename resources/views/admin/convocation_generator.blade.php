<!-- resources/views/admin/convocation_generator.blade.php -->
@extends('layouts.app')

@section('title', 'Générateur de Convocation')

@section('content')
<div class="container section-padding">
    <h1 class="doc-title" style="color:var(--primary);margin-bottom:24px;">Générateur de Convocation</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.convocation.store') }}" method="POST" class="convocation-form">
        @csrf

        <div class="form-group" style="margin-bottom:16px;">
            <label for="student_id" style="font-weight:600;">Étudiant</label>
            <select name="student_id" id="student_id" class="input-control" required style="width:100%;">
                <option value="">-- Sélectionner l'étudiant --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom:16px;">
            <label for="group_name" style="font-weight:600;">Nom du groupe</label>
            <input type="text" name="group_name" id="group_name" class="input-control" placeholder="ex. Groupe A – 2ème Année" required style="width:100%;">
        </div>

        <div class="form-group" style="margin-bottom:24px;">
            <label style="font-weight:600;">Modules (cocher ceux à inclure)</label>
            <div class="modules-list" style="display:flex; flex-wrap:wrap; gap:12px; margin-top:8px;">
                @foreach($modules as $idx => $mod)
                    <div class="module-item" style="border:1px solid var(--border); padding:8px 12px; border-radius:var(--radius); width:calc(33% - 12px); box-sizing:border-box;">
                        <input type="checkbox" class="module-checkbox" id="mod_{{ $idx }}" name="modules[{{ $idx }}][name]" value="{{ $mod }}" data-index="{{ $idx }}">
                        <label for="mod_{{ $idx }}" style="margin-left:4px;">{{ $mod }}</label>
                        <div class="date-wrapper" id="date_{{ $idx }}" style="display:none;margin-top:6px;">
                            <label style="font-size:0.9rem;">Date d'examen</label>
                            <input type="date" name="modules[{{ $idx }}][exam_date]" class="input-control" style="margin-top:2px;width:100%;">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="padding:12px 24px;">Générer la Convocation (PDF)</button>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Toggle date picker visibility when a module checkbox is (un)checked
    document.querySelectorAll('.module-checkbox').forEach(cb => {
        cb.addEventListener('change', function () {
            const idx = this.dataset.index;
            const wrapper = document.getElementById('date_' + idx);
            wrapper.style.display = this.checked ? 'block' : 'none';
        });
    });
</script>
@endsection
