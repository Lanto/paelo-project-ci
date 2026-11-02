@php
    $minorItems = [
        ['Faute d\'orthographe / Spelling mistake', '(encercler la faute / encircle fault)'],
        ['Ordre des instructions à revoir / Instruction orders to review', '(indiquer les numéros dans le bon ordre / indicate the numbers in correct order)'],
        ['Information inadéquate pour une instruction / Wrong information for instruction', '(encercler et indiquer les détails / encircle and give details)'],
        ['Information inadéquate dans l\'en-tête de la fiche / Wrong information in the header of the page', '(encercler et indiquer les détails / encircle and give details)'],
        ['Plaque d\'identification manquante / Missing identification', '(encercler le dispositif touché / encircle the device)'],
    ];
    $majorItems = [
        ['Dispositif d\'isolement défectueux / Faulty isolation device', '(encercler le numéro et indiquer les détails / encircle the number and give details)'],
        ['Cadenas et/ou mécanisme peuvent être retirés accidentellement / Padlock and/or mechanism can be removed accidentally', '(encercler le numéro et indiquer les détails / encircle the number and give details)'],
        ['Manque une instruction / Missing instruction', '(indiquer où insérer l\'étape et les détails / indicate where to insert the instruction and give details)'],
        ['Numéro de dispositif erroné / Wrong device number', '(encercler et indiquer les détails / encircle and give details)'],
    ];
@endphp

<table class="plain">
    <tr>
        <td style="width:58%;">
            <span class="role-bar" style="display:inline-block;">Déficience(s) à cette procédure?</span>
        </td>
        <td style="width:21%; white-space:nowrap;"><span class="checkbox"></span>OUI / YES</td>
        <td style="width:21%; white-space:nowrap;"><span class="checkbox"></span>NON / NO</td>
    </tr>
    <tr>
        <td colspan="3">
            <span class="role-bar" style="display:inline-block;">Deficiency on this procedure?</span>
        </td>
    </tr>
</table>
<p class="hint">(une réponse est obligatoire / answer is required)</p>
<p>Si oui, cocher le(s) type(s) de déficience(s) et inscrire le(s) détail(s)<br>
If yes, check the type of deficiency and write the details</p>

<div class="deficiency-item" style="margin-top:8px;">
    <div>Déficience mineure / Minor deficiency</div>
    <div class="hint">(doit être signalée au superviseur / must be reported to the supervisor)</div>
</div>

@foreach ($minorItems as [$label, $hint])
    <div class="deficiency-item">
        <div><span class="checkbox"></span>{{ $label }}</div>
        <div class="hint">{{ $hint }}</div>
    </div>
@endforeach

<div class="deficiency-item">
    <div class="danger">Déficience majeure / Major deficiency</div>
    <div class="hint">(doit être approuvée par le superviseur avant les travaux / must be approved by supervisor before the work)</div>
</div>

@foreach ($majorItems as [$label, $hint])
    <div class="deficiency-item">
        <div class="danger"><span class="checkbox"></span>{{ $label }}</div>
        <div class="hint">{{ $hint }}</div>
    </div>
@endforeach

<div class="deficiency-item">
    <div class="danger"><span class="checkbox"></span>Autre / Other :</div>
    <div class="write-line"></div>
    <div class="write-line"></div>
</div>

<div class="deficiency-item">
    <div>Détail(s) / Details :</div>
    <div class="write-line"></div>
    <div class="write-line"></div>
</div>

<div class="keep-together">
    <div>Déficience rapportée par : / Deficiency reported by :</div>
    <div class="write-line" style="margin-bottom:8px;"></div>
    @include('lockouts.print._signature')
</div>

<p class="major-warning">Toute déficience majeure rencontrée doit être approuvée par le responsable avant le début des travaux. All major deficiency must be approved by the supervisor before starting the work</p>

<div class="keep-together">
    <div>Superviseur - Contremaitre / Supervisor - Foreman :</div>
    @include('lockouts.print._signature')
</div>
