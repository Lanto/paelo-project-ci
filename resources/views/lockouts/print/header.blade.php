@php
    $author = $lockout->createdBy;
    $authorName = '';
    if ($author) {
        $authorName = trim((string) ($author->full_name ?? ''));
        if ($authorName === '') {
            $authorName = (string) ($author->name ?? $author->username ?? '');
        }
    }

    $statusLabels = [
        'draft' => 'Brouillon / Draft',
        'writed' => 'En rédaction / In write',
        'in_verification' => 'En cours de vérification / In verification',
        'verified' => 'Vérifié / Verified',
        'approved' => 'Approuvé / Approved',
    ];
    $statusLabel = $statusLabels[$lockout->status] ?? (string) $lockout->status;
@endphp

<table class="box">
    <tr>
        <td class="center" style="width:22%;">
            @if ($lockout->company?->logo)
                @include('lockouts.print._image', [
                    'src' => 'storage/'.$lockout->company->logo,
                    'alt' => $lockout->company->name,
                    'max' => 160,
                    'style' => 'max-height:64px; width:auto;',
                ])
            @endif
            <div style="margin-top:4px;">{{ $lockout->company?->name }}</div>
        </td>
        <td class="center" style="width:46%;">
            <div class="doc-kicker">Système de Management QSE</div>
            <div class="doc-title">FICHE DE CONSIGNATION</div>
        </td>
        <td style="width:32%;">
            <div class="meta-line">Codification : {{ $lockout->code }}</div>
            <div class="meta-line">Version : {{ $lockout->version }}</div>
            <div class="meta-line">Date de création :<br>{{ $lockout->created_at }}</div>
        </td>
    </tr>
</table>

<table class="box">
    <tr>
        <td class="center" style="width:34%;">
            <div class="equip-id">{{ $lockout->equipment_id }}</div>
            <div>{{ $lockout->equipment_description }}</div>
        </td>
        <td class="center" style="width:32%;">
            @if ($lockout->equipment_image)
                @include('lockouts.print._image', [
                    'src' => $lockout->equipment_image_filepath,
                    'alt' => $lockout->equipment_id,
                    'max' => 280,
                    'style' => 'max-height:90px; max-width:140px;',
                ])
            @endif
        </td>
        <td class="center" style="width:34%;">
            <div class="proc-label">Titre de la procédure /<br>Procedure Title</div>
            <div class="proc-title">{{ $lockout->title }}</div>
        </td>
    </tr>
</table>

<table class="box">
    <tr>
        <td>Emplacement / Location: {{ $lockout->equipment_location }}</td>
    </tr>
</table>

<table class="box">
    <tr>
        <td class="status-cell bg-color-{{ $lockout->status }}">{{ $statusLabel }}</td>
    </tr>
</table>

<table class="box">
    <tr>
        <td style="width:62%;">Rédigé par / Writed by: {{ $authorName }}</td>
        <td>{{ $lockout->created_at }}</td>
    </tr>
</table>
