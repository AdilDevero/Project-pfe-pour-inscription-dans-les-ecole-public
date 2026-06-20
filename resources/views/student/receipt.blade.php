@extends('layouts.app')

@section('title', 'Reçu de Préinscription')

@section('content')

<div class="container section-padding">
    <!-- Action buttons (Hidden on Print) -->
    <div class="no-print" style="margin-bottom: 24px; display:flex; justify-content:space-between; align-items:center;">
        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left"></i> Retour au tableau de bord
        </a>
        <button class="btn btn-primary" onclick="window.print()" style="background-color: var(--success);">
            <i data-lucide="printer"></i> Imprimer / Enregistrer en PDF
        </button>
    </div>

```
<!-- Printable Receipt Box -->
<div class="receipt-print-box" style="background-color:white; border:2px solid var(--border); border-radius:var(--radius); padding:40px; box-shadow:var(--shadow-sm); max-width:800px; margin:0 auto; position:relative; overflow:hidden;">
    
    <!-- Top Header Banner -->
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:2px solid var(--primary); padding-bottom:15px; margin-bottom:30px;">
        
        <!-- Left (French) -->
        <div>
            <h2 style="font-size:1.1rem; color:var(--primary); text-transform:uppercase;">
              Lycée Qualifiant Mohamed El Kaghat de Fès
            </h2>
            <h3 style="font-size:0.9rem; color:var(--text-muted); text-transform:uppercase; font-weight:600;">
              Région de Fès-Meknès,
            </h3>
            <h3 style="font-size:0.9rem; color:var(--text-muted); text-transform:uppercase; font-weight:600; margin-top:-4px;">
                Fès
            </h3>

            <!-- ADDED SCHOOL -->
            <h3 style="font-size:0.9rem; color:var(--primary); font-weight:700; margin-top:6px;">
                Lycée Qualifiant Mohamed El Kaghat de Fès
            </h3>
        </div>

        <!-- Right (Arabic) -->
        <div style="text-align:right;">
            <h2 style="font-size:1.1rem; color:var(--danger); text-transform:uppercase; font-weight:800; direction:rtl;">
               ثانوية محمد الكغات التأهيلية بفاس
            </h2>
            <h3 style="font-size:0.9rem; color:var(--text-muted); font-weight:600; direction:rtl; margin-top:2px;">
             إقليم فاس
            </h3>
            <h3 style="font-size:0.9rem; color:var(--text-muted); font-weight:600; direction:rtl; margin-top:-4px;">
             مديرية فاس 
            </h3>
        </div>
    </div>

    <!-- Title -->
    <div style="text-align:center; margin-bottom:40px;">
        <h1 style="font-size:1.6rem; color:var(--dark); text-transform:uppercase; border:2px solid var(--dark); padding:10px 20px; display:inline-block; border-radius:var(--radius-sm); letter-spacing:1px; font-weight:800;">
            Reçu de Préinscription
        </h1>
        <p style="color:var(--text-muted); font-size:0.85rem; margin-top:8px;">
            Année Universitaire 2026 / 2027
        </p>
    </div>

    <!-- Main Info -->
    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px 40px; margin-bottom:40px;">

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Nom & Prénom (Français)
            </span>
            <span style="font-size:1.15rem; font-weight:700;">
                {{ $profile->last_name }} {{ $profile->first_name }}
            </span>
        </div>

        <div style="text-align:right;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase; direction:rtl;">
                الاسم والنسب (العربية)
            </span>
            <span style="font-size:1.3rem; font-weight:700; color:var(--primary); direction:rtl; display:block;">
                {{ $profile->last_name_ar }} {{ $profile->first_name_ar }}
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Code Massar (CNE)
            </span>
            <span style="font-size:1.05rem; font-weight:600;">
                {{ $profile->massar_code }}
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                N° CIN
            </span>
            <span style="font-size:1.05rem; font-weight:600;">
                {{ $profile->cin ?? 'Non renseigné' }}
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Date & Lieu de Naissance
            </span>
            <span style="font-size:1.05rem; font-weight:600;">
                {{ \Carbon\Carbon::parse($profile->birth_date)->format('d/m/Y') }} à {{ $profile->birth_place }}
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                N° Téléphone
            </span>
            <span style="font-size:1.05rem; font-weight:600;">
                {{ $profile->phone }}
            </span>
        </div>

        <div style="grid-column: span 2;">
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Filière d'Affectation
            </span>
            <span style="font-size:1.3rem; font-weight:800; color:var(--primary);">
                {{ $profile->chosen_track }}
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Moyenne du Baccalauréat
            </span>
            <span>
                {{ number_format($profile->bac_grade, 2) }} / 20
            </span>
        </div>

        <div>
            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:600; text-transform:uppercase;">
                Année d'obtention
            </span>
            <span>
                {{ $profile->bac_year }}
            </span>
        </div>
    </div>

    <!-- Footer -->
    <div style="border-top:1px solid var(--border); padding-top:30px; display:flex; justify-content:space-between; align-items:flex-end;">

        <div style="display:flex; flex-direction:column; align-items:center;">
            <div style="display:flex; height:45px;">
                <div style="border-left:2px solid black; margin-right:2px;"></div>
                <div style="border-left:1px solid black; margin-right:3px;"></div>
                <div style="border-left:3px solid black; margin-right:1px;"></div>
            </div>

            <span style="font-family:monospace;">
                *Lycée Qualifiant Mohamed El Kaghat-{{ $application->id }}-{{ $profile->massar_code }}*
            </span>
        </div>

        <div style="display:flex; gap:60px;">
            <div style="text-align:center;">
                <span>Signature étudiant</span>
                <div style="border-bottom:1px dashed var(--text-muted); height:20px;"></div>
            </div>

            <div style="text-align:center;">
                <span>Signature administration</span>
                <div style="border-bottom:1px dashed var(--text-muted); height:20px;"></div>
            </div>
        </div>
    </div>

    <div style="margin-top:30px; text-align:center; font-size:0.75rem; color:var(--text-muted); border-top:1px dashed var(--border); padding-top:15px;">
        Important : Ce reçu doit être conservé et présenté lors de la validation du dossier.
    </div>

</div>
```

</div>
@endsection
