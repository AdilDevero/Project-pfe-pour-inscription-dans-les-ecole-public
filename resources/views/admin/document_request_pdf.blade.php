<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family: DejaVu Sans, Arial, sans-serif; color:#1a1a1a; font-size:12px; background:#fff; }

  /* ── Page layout ── */
  .page { width:100%; padding:0; }

  /* ── Header band ── */
  .header { background:#006241; color:#fff; padding:20px 30px 16px; display:flex; align-items:center; }
  .header-left { flex:1; }
  .header-logo-text { font-size:22px; font-weight:700; letter-spacing:1px; }
  .header-sub { font-size:10px; opacity:.8; margin-top:3px; }
  .header-right { text-align:right; }
  .header-right .doc-number { font-size:11px; opacity:.75; }
  .header-right .doc-date { font-size:11px; font-weight:600; margin-top:2px; }

  /* ── Gold divider ── */
  .divider-gold { height:4px; background:linear-gradient(90deg,#C5A880,#e8d5b0,#C5A880); }
  .divider-thin { height:1px; background:#e0e0e0; margin:14px 0; }

  /* ── Ministry line ── */
  .ministry-bar { background:#f0f7f4; padding:8px 30px; font-size:10px; color:#006241; font-weight:600; border-bottom:1px solid #c8dfd5; text-align:center; letter-spacing:.5px; text-transform:uppercase; }

  /* ── Body content ── */
  .body { padding:30px 40px; }

  /* ── Document title ── */
  .doc-title-block { text-align:center; margin:0 0 28px; }
  .doc-title { font-size:20px; font-weight:700; color:#006241; text-transform:uppercase; letter-spacing:1.5px; border-bottom:3px solid #006241; display:inline-block; padding-bottom:6px; }
  .doc-subtitle { font-size:11px; color:#666; margin-top:6px; }

  /* ── Intro text ── */
  .intro { font-size:12.5px; line-height:1.8; margin-bottom:22px; color:#333; }
  .intro strong { color:#006241; }

  /* ── Info table ── */
  .info-table { width:100%; border-collapse:collapse; margin-bottom:24px; }
  .info-table td { padding:9px 12px; font-size:12px; border-bottom:1px solid #f0f0f0; }
  .info-table td:first-child { font-weight:700; color:#555; width:42%; background:#fafafa; }
  .info-table td:last-child { color:#1a1a1a; }

  /* ── Highlight box ── */
  .highlight-box { background:#f0f7f4; border-left:4px solid #006241; padding:14px 18px; border-radius:4px; margin-bottom:24px; }
  .highlight-box .hl-label { font-size:10px; text-transform:uppercase; font-weight:700; color:#006241; letter-spacing:.8px; }
  .highlight-box .hl-value { font-size:16px; font-weight:700; color:#004d33; margin-top:4px; }

  /* ── Purpose note ── */
  .purpose-box { background:#fffde7; border:1px solid #f9c740; border-radius:4px; padding:10px 14px; margin-bottom:22px; font-size:11.5px; color:#555; }
  .purpose-box span { font-weight:700; color:#e6a800; }

  /* ── Closing statement ── */
  .closing { font-size:12px; line-height:1.9; color:#333; margin-bottom:28px; }

  /* ── Copies / delivery row ── */
  .meta-row { display:flex; gap:20px; margin-bottom:28px; }
  .meta-chip { background:#f4f4f4; border:1px solid #e0e0e0; border-radius:20px; padding:5px 14px; font-size:11px; color:#444; }
  .meta-chip strong { color:#006241; }

  /* ── Signature area ── */
  .signature-area { display:flex; justify-content:space-between; margin-top:20px; }
  .sig-block { text-align:center; width:220px; }
  .sig-line { border-top:1px solid #999; margin:50px auto 6px; width:160px; }
  .sig-label { font-size:11px; color:#555; font-weight:600; }
  .sig-sub { font-size:10px; color:#999; margin-top:2px; }

  /* ── Official stamp placeholder ── */
  .stamp-area { text-align:center; }
  .stamp-circle { width:80px; height:80px; border:3px dashed #006241; border-radius:50%; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; color:#006241; font-size:9px; font-weight:700; text-align:center; line-height:1.3; text-transform:uppercase; }

  /* ── Footer ── */
  .footer { background:#1e293b; color:#fff; padding:10px 30px; font-size:10px; display:flex; justify-content:space-between; align-items:center; margin-top:30px; }
  .footer-left { opacity:.7; }
  .footer-right { opacity:.7; }
  .footer-center { text-align:center; font-weight:600; opacity:.9; }

  /* ── QR placeholder ── */
  .qr-area { text-align:right; }
  .qr-box { width:60px; height:60px; border:1px solid #ccc; display:inline-block; background:#f9f9f9; font-size:8px; color:#aaa; text-align:center; padding-top:22px; }

  /* ── Watermark ── */
  .watermark { position:fixed; top:38%; left:50%; transform:translate(-50%,-50%) rotate(-35deg); font-size:80px; font-weight:900; color:rgba(0,98,65,0.04); white-space:nowrap; z-index:0; letter-spacing:10px; text-transform:uppercase; }
</style>
</head>
<body>
<div class="page">
  <div class="watermark">Lycée Mohamed El Kaghat - Fes</div>

  {{-- ── HEADER ─────────────────────────────────────── --}}
  <div class="header">
    <div class="header-left">
      <div class="header-logo-text">Lycée Mohamed El Kaghat</div>
      <div class="header-sub">الثانوية التأهيلية محمد الكغاط - فاس</div>
    </div>
    <div class="header-right">
      <div class="doc-number">Réf : DOC-{{ str_pad($docRequest->id, 5, '0', STR_PAD_LEFT) }}</div>
      <div class="doc-date">{{ now()->locale('fr')->isoFormat('D MMMM YYYY') }}</div>
    </div>
  </div>
  <div class="divider-gold"></div>
  <div class="ministry-bar">Royaume du Maroc &nbsp;|&nbsp; Ministère de l'Enseignement Supérieur &nbsp;|&nbsp; Document officiel</div>

  <div class="body">

    {{-- ── DOCUMENT TITLE ──────────────────────────── --}}
    @php
      $titles = [
        'attestation_inscription' => ['title' => "Attestation d'Inscription", 'subtitle' => "Pour l'année universitaire en cours"],
        'releve_notes'            => ['title' => "Relevé de Notes",           'subtitle' => "Récapitulatif des résultats académiques"],
        'certificat_scolarite'    => ['title' => "Certificat de Scolarité",   'subtitle' => "Attestation de suivi régulier des cours"],
        'recepisse_candidature'   => ['title' => "Récépissé de Candidature",  'subtitle' => "Accusé de réception du dossier de candidature"],
      ];
      $docTitle = $titles[$docRequest->document_type] ?? ['title' => ucwords(str_replace('_',' ',$docRequest->document_type)), 'subtitle' => ''];
      $student   = $docRequest->user->studentProfile;
      $fullName  = $student ? strtoupper($student->last_name).' '.$student->first_name : $docRequest->user->name;
      $fullNameAr = $student ? ($student->last_name_ar.' '.$student->first_name_ar) : '';
      $cin       = $student?->cin ?? '—';
      $massar    = $student?->massar_code ?? '—';
      $birthDate = $student ? \Carbon\Carbon::parse($student->birth_date)->locale('fr')->isoFormat('D MMMM YYYY') : '—';
      $birthPlace = $student?->birth_place ?? '—';
      $city      = $student?->city ?? '—';
      $phone     = $student?->phone ?? '—';
      $track     = $student?->chosen_track ?? '—';
      $bacYear   = $student?->bac_year ?? '—';
      $bacGrade  = $student ? number_format($student->bac_grade, 2) : '—';
      $year      = now()->year;
      $yearPrev  = $year - 1;
    @endphp

    <div class="doc-title-block">
      <div class="doc-title">{{ $docTitle['title'] }}</div>
      <div class="doc-subtitle">{{ $docTitle['subtitle'] }}</div>
    </div>

    {{-- ── ATTESTATION D'INSCRIPTION ───────────────── --}}
    @if($docRequest->document_type === 'attestation_inscription')
      <p class="intro">
     Le Directeur du Lycée Qualifiant Mohamed El Kaghat de Fès, <strong>certifie</strong> que l’élève
dont l’identité est mentionnée ci-dessous est régulièrement inscrit(e) au sein de l’établissement
pour l’année scolaire <strong>{{ $yearPrev }}/{{ $year }}</strong>.
      </p>
      <table class="info-table">
        <tr><td>Nom et Prénom</td><td><strong>{{ $fullName }}</strong></td></tr>
        <tr><td>CIN</td><td>{{ $cin }}</td></tr>
        <tr><td>Code Massar</td><td>{{ $massar }}</td></tr>
        <tr><td>Date de naissance</td><td>{{ $birthDate }}</td></tr>
        <tr><td>Lieu de naissance</td><td>{{ $birthPlace }}</td></tr>
        <tr><td>Filière / Parcours</td><td><strong>{{ $track }}</strong></td></tr>
        <tr><td>Année universitaire</td><td><strong>{{ $yearPrev }}/{{ $year }}</strong></td></tr>
      </table>
      <p class="closing">
        La présente attestation est délivrée à l'intéressé(e) sur sa demande et pour servir
        et valoir ce que de droit. Elle ne peut être utilisée à d'autres fins que celles déclarées.
      </p>

    {{-- ── RELEVÉ DE NOTES ─────────────────────────── --}}
    @elseif($docRequest->document_type === 'releve_notes')
      <p class="intro">
        La Faculté des Sciences Juridiques, Économiques et Sociales d'Ain Chok atteste
        les résultats académiques suivants pour l'étudiant(e) :
      </p>
      <table class="info-table">
        <tr><td>Nom et Prénom</td><td><strong>{{ $fullName }}</strong></td></tr>
        <tr><td>CIN</td><td>{{ $cin }}</td></tr>
        <tr><td>Code Massar</td><td>{{ $massar }}</td></tr>
        <tr><td>Filière</td><td><strong>{{ $track }}</strong></td></tr>
        <tr><td>Année universitaire</td><td>{{ $yearPrev }}/{{ $year }}</td></tr>
      </table>
      <div class="highlight-box">
        <div class="hl-label">Note du Baccalauréat</div>
        <div class="hl-value">{{ $bacGrade }} / 20 &nbsp;—&nbsp; Année {{ $bacYear }}</div>
      </div>
      <p class="closing">
        Ce relevé est établi d'après les données du système d'information de l'établissement.
        Il est certifié conforme aux registres officiels et a valeur de document authentique.
      </p>

    {{-- ── CERTIFICAT DE SCOLARITÉ ─────────────────── --}}
    @elseif($docRequest->document_type === 'certificat_scolarite')
      <p class="intro">
      Le Directeur du Lycée Qualifiant Mohamed El Kaghat de Fès,<strong>certifie</strong> que l’élève
ci-dessous nommé(e) suit régulièrement les cours dispensés au sein de l’établissement.
      </p>
      <table class="info-table">
        <tr><td>Nom et Prénom</td><td><strong>{{ $fullName }}</strong></td></tr>
        <tr><td>CIN</td><td>{{ $cin }}</td></tr>
        <tr><td>Code Massar</td><td>{{ $massar }}</td></tr>
        <tr><td>Date de naissance</td><td>{{ $birthDate }}</td></tr>
        <tr><td>Ville</td><td>{{ $city }}</td></tr>
        <tr><td>Filière inscrite</td><td><strong>{{ $track }}</strong></td></tr>
        <tr><td>Année universitaire</td><td><strong>{{ $yearPrev }}/{{ $year }}</strong></td></tr>
      </table>
      <p class="closing">
        Le présent certificat est délivré pour servir et valoir ce que de droit, notamment
        pour toute démarche administrative, visa, ou bourse d'études.
      </p>

    {{-- ── RÉCÉPISSÉ DE CANDIDATURE ────────────────── --}}
    @elseif($docRequest->document_type === 'recepisse_candidature')
      <p class="intro">
     Le Directeur du Lycée Qualifiant Mohamed El Kaghat de Fès,<strong>certifie</strong> que l’élève
ci-dessous nommé(e) suit régulièrement les cours dispensés au sein de l’établissement.
      </p>
      <table class="info-table">
        <tr><td>Nom et Prénom</td><td><strong>{{ $fullName }}</strong></td></tr>
        <tr><td>CIN</td><td>{{ $cin }}</td></tr>
        <tr><td>Code Massar</td><td>{{ $massar }}</td></tr>
        <tr><td>Filière demandée</td><td><strong>{{ $track }}</strong></td></tr>
        <tr><td>Note du Bac</td><td>{{ $bacGrade }}/20</td></tr>
        <tr><td>Année du Bac</td><td>{{ $bacYear }}</td></tr>
        <tr><td>Date de dépôt</td><td>{{ $docRequest->created_at->format('d/m/Y à H:i') }}</td></tr>
        <tr><td>Numéro de dossier</td><td><strong>CND-{{ str_pad($docRequest->id, 6, '0', STR_PAD_LEFT) }}</strong></td></tr>
      </table>
      <p class="closing">
        Ce récépissé confirme uniquement l'enregistrement de votre dossier. Il ne vaut pas
        acceptation définitive. La décision d'admission vous sera communiquée ultérieurement
        par voie officielle.
      </p>
    @endif

    {{-- ── PURPOSE NOTE ─────────────────────────────── --}}
    @if($docRequest->purpose)
    <div class="purpose-box">
      <span>Motif déclaré :</span> {{ $docRequest->purpose }}
    </div>
    @endif

    {{-- ── META CHIPS ───────────────────────────────── --}}
    <div class="meta-row">
      <div class="meta-chip">Copies : <strong>{{ $docRequest->copies }}</strong></div>
      <div class="meta-chip">Mode : <strong>{{ ['pickup'=>'Retrait sur place','email'=>'Email','post'=>'Courrier'][$docRequest->delivery_mode] ?? $docRequest->delivery_mode }}</strong></div>
      <div class="meta-chip">Réf : <strong>DOC-{{ str_pad($docRequest->id, 5, '0', STR_PAD_LEFT) }}</strong></div>
      @if($docRequest->ready_at)
      <div class="meta-chip">Prêt le : <strong>{{ $docRequest->ready_at->format('d/m/Y') }}</strong></div>
      @endif
    </div>

    {{-- ── ADMIN NOTES ──────────────────────────────── --}}
    @if($docRequest->admin_notes)
    <div class="purpose-box" style="background:#f0f7f4;border-color:#006241;">
      <span style="color:#006241;">Note de l'administration :</span> {{ $docRequest->admin_notes }}
    </div>
    @endif

    {{-- ── SIGNATURE ──────────────────────────────────
    <div class="signature-area">
      <div class="sig-block">
        <div class="sig-line"></div>
        <div class="sig-label">Le Doyen</div>
        <div class="sig-sub">Lycée Qualifiant Mohamed El Kaghat de Fès</div>
      </div>
      <div class="sig-block stamp-area">
        <div class="stamp-circle">CACHET<br>OFFICIEL</div>
        <div class="sig-label">Sceau de l'établissement</div>
      </div>
      <div class="sig-block">
        <div class="sig-line"></div>
        <div class="sig-label">Le Responsable Scolarité</div>
        <div class="sig-sub">Service des inscriptions</div>
      </div>
    </div> --}}

  </div>{{-- /body --}}

  {{-- ── FOOTER ────────────────────────────────────── --}}
  <div class="footer">
    <div class="footer-left">Lycée Mohamed El Kaghat de Fès, Maroc</div>
    <div class="footer-center">Document généré le {{ now()->format('d/m/Y à H:i') }}</div>
    <div class="footer-right">Réf : DOC-{{ str_pad($docRequest->id, 5, '0', STR_PAD_LEFT) }}</div>
  </div>

</div>
</body>
</html>