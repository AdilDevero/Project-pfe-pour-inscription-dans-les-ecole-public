<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Convocation aux Examens N° {{ str_pad($convocation->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #1a1a2e;
            background: #fff;
        }

        /* ── Header ── */
        .header {
            border-bottom: 3px solid #006233;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .header-top {
            display: table;
            width: 100%;
        }
        .header-left, .header-center, .header-right {
            display: table-cell;
            vertical-align: middle;
        }
        .header-center { text-align: center; }
        .header-right  { text-align: right; font-size: 10px; color: #555; }

        .school-name {
            font-size: 15px;
            font-weight: bold;
            color: #006233;
            line-height: 1.4;
        }
        .ministry-line {
            font-size: 9px;
            color: #888;
            margin-top: 3px;
        }
        .flag-bar {
            width: 60px;
            height: 6px;
            background: linear-gradient(to right, #C1272D 50%, #006233 50%);
            border-radius: 3px;
            margin-top: 6px;
        }

        /* ── Title block ── */
        .title-block {
            text-align: center;
            margin: 24px 0 20px;
        }
        .title-block h1 {
            font-size: 20px;
            font-weight: bold;
            color: #006233;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: 2px solid #006233;
            display: inline-block;
            padding: 8px 30px;
            border-radius: 4px;
        }
        .title-block .ref {
            font-size: 10px;
            color: #888;
            margin-top: 6px;
        }

        /* ── Info cards ── */
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 8px;
        }
        .info-card {
            display: table-cell;
            background: #f0faf4;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            padding: 10px 14px;
            width: 33%;
        }
        .info-card .label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #006233;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .info-card .value {
            font-size: 12px;
            font-weight: bold;
            color: #1a1a2e;
        }

        /* ── Intro paragraph ── */
        .intro {
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 20px;
            text-align: justify;
        }
        .intro strong { color: #006233; }

        /* ── Modules table ── */
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #006233;
            border-left: 4px solid #C1272D;
            padding-left: 10px;
            margin-bottom: 12px;
        }
        table.modules {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
            font-size: 11px;
        }
        table.modules thead tr {
            background: #006233;
            color: #fff;
        }
        table.modules thead th {
            padding: 9px 12px;
            text-align: left;
            font-weight: 600;
        }
        table.modules tbody tr:nth-child(even) { background: #f9fafb; }
        table.modules tbody tr:nth-child(odd)  { background: #ffffff; }
        table.modules tbody td {
            padding: 8px 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        table.modules tbody tr:last-child td { border-bottom: none; }
        .mod-name { font-weight: 600; }
        .mod-date { color: #374151; }
        .mod-time { color: #6b7280; }
        .mod-room { color: #6b7280; font-style: italic; }

        /* ── Instructions box ── */
        .instructions {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 6px;
            padding: 14px 16px;
            margin-bottom: 24px;
        }
        .instructions .inst-title {
            font-size: 11px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .instructions ul {
            padding-left: 16px;
        }
        .instructions li {
            font-size: 10.5px;
            color: #78350f;
            margin-bottom: 4px;
            line-height: 1.5;
        }

        /* ── Signature area ── */
        .signature-row {
            display: table;
            width: 100%;
            margin-top: 32px;
        }
        .sig-left, .sig-right {
            display: table-cell;
            width: 45%;
            text-align: center;
        }
        .sig-title {
            font-size: 11px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 50px;
        }
        .sig-line {
            border-top: 1px solid #9ca3af;
            margin: 0 20px;
            padding-top: 6px;
            font-size: 10px;
            color: #6b7280;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 30px;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    {{-- ── Header ── --}}
    <div class="header">
        <div class="header-top">
            <div class="header-left">
                <div class="school-name">
                    Lycée Qualifiant Mohamed El Kaghat<br>
                    <span style="font-size:12px;color:#444;">الثانوية التأهيلية محمد الكغاط - فاس</span>
                </div>
                <div class="ministry-line">Ministère de l'Éducation Nationale, du Préscolaire et des Sports</div>
                <div class="flag-bar"></div>
            </div>
            <div class="header-center">
                {{-- intentionally blank for spacing --}}
            </div>
            <div class="header-right">
                <div>Réf. CONV-{{ str_pad($convocation->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div>Émis le : {{ $convocation->created_at->format('d/m/Y') }}</div>
                <div>Fès, Maroc</div>
            </div>
        </div>
    </div>

    {{-- ── Title ── --}}
    <div class="title-block">
        <h1>Convocation aux Examens</h1>
        <div class="ref">Session : {{ $convocation->exam_session ?? 'Session Ordinaire' }}</div>
    </div>

    {{-- ── Info cards ── --}}
    <div class="info-grid">
        <div class="info-card">
            <div class="label">Nom de l'élève</div>
            <div class="value">{{ $convocation->student->name }}</div>
        </div>
        <div class="info-card">
            <div class="label">Groupe / Classe</div>
            <div class="value">{{ $convocation->group_name }}</div>
        </div>
        <div class="info-card">
            <div class="label">Lieu des examens</div>
            <div class="value">{{ $convocation->exam_location ?? 'Lycée Mohamed El Kaghat' }}</div>
        </div>
    </div>

    {{-- ── Intro paragraph ── --}}
    <p class="intro">
        L'élève <strong>{{ $convocation->student->name }}</strong>, membre du groupe
        <strong>{{ $convocation->group_name }}</strong>, est convoqué(e) aux épreuves de la
        session <strong>{{ $convocation->exam_session ?? 'Session Ordinaire' }}</strong>
        conformément au calendrier ci-dessous. L'élève est prié(e) de se présenter
        <strong>30 minutes avant l'heure de début</strong> de chaque épreuve, muni(e) de sa
        carte d'étudiant et du présent document.
    </p>

    {{-- ── Modules table ── --}}
    <div class="section-title">Calendrier des Épreuves</div>
    <table class="modules">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:35%;">Matière</th>
                <th style="width:25%;">Date</th>
                <th style="width:15%;">Heure</th>
                <th style="width:20%;">Salle</th>
            </tr>
        </thead>
        <tbody>
            @foreach($convocation->modules as $i => $mod)
            <tr>
                <td style="text-align:center;color:#9ca3af;">{{ $i + 1 }}</td>
                <td class="mod-name">{{ $mod['name'] }}</td>
                <td class="mod-date">
                    @php
                        try {
                            echo \Carbon\Carbon::parse($mod['exam_date'])->locale('fr')->isoFormat('dddd D MMMM YYYY');
                        } catch (\Exception $e) {
                            echo $mod['exam_date'];
                        }
                    @endphp
                </td>
                <td class="mod-time">{{ !empty($mod['start_time']) ? $mod['start_time'] : '—' }}</td>
                <td class="mod-room">{{ !empty($mod['room']) ? $mod['room'] : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ── Instructions ── --}}
    <div class="instructions">
        <div class="inst-title">Instructions importantes</div>
        <ul>
            <li>Se présenter <strong>30 minutes avant</strong> l'heure indiquée, muni(e) de sa carte d'élève et de ce document.</li>
            <li>Tout retard de plus de <strong>30 minutes après le début</strong> de l'épreuve entraîne l'exclusion.</li>
            <li>Les téléphones portables et appareils électroniques sont <strong>strictement interdits</strong> en salle d'examen.</li>
            <li>Seuls les stylos à bille bleue ou noire et le matériel autorisé sont admis.</li>
            <li>Toute tentative de fraude entraîne la nullité de l'épreuve et des sanctions disciplinaires.</li>
        </ul>
    </div>

    {{-- ── Signatures ──
    <div class="signature-row">
        <div class="sig-left">
            <div class="sig-title">Signature de l'élève</div>
            <div class="sig-line">Lu et approuvé</div>
        </div>
        <div class="sig-right">
            <div class="sig-title">Le Directeur de l'Établissement</div>
            <div class="sig-line">Cachet et Signature</div>
        </div>
    </div> --}}

    {{-- ── Footer ── --}}
    <div class="footer">
        Lycée Qualifiant Mohamed El Kaghat — Av. de l'Unité, Fès, Maroc &nbsp;|&nbsp;
        Tél : +212 5 35 60 70 80 &nbsp;|&nbsp; contact@mohamedelkaghat.ma
        <br>Document officiel généré automatiquement — Réf. CONV-{{ str_pad($convocation->id, 5, '0', STR_PAD_LEFT) }}
    </div>

</body>
</html>
