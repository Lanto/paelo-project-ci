<div class="section-banner">SECTION DE CONTRÔLE / CONTROL SECTION</div>

<div class="reason-label">Raison du consignation / Lockout reason:</div>
<div class="reason-line"></div>
<div class="reason-line"></div>

<p style="margin-top:8px;"><strong>No de SCELLÉ / SEAL No:</strong> (W: Témoin / Witness | L: Chargé de consignation / Lockout responsible)</p>
<table class="seal-table">
    @for ($seal = 1; $seal <= 4; $seal++)
        <tr>
            <td class="seal-num">{{ $seal }})</td>
            <td class="seal-blank">&nbsp;</td>
            <td class="seal-tag">L:</td>
            <td class="seal-blank short">&nbsp;</td>
            <td class="seal-tag">W:</td>
            <td class="seal-blank short">&nbsp;</td>
        </tr>
    @endfor
</table>

<div class="block-title">CONSIGNATION / LOCKOUT</div>

<div class="keep-together">
    <div class="role-bar">Électricien (si requis) / Electrician (if required)</div>
    @include('lockouts.print._signature')
</div>

<div class="keep-together">
    <div class="role-bar">Chargé de consignation / Lockout responsible</div>
    @include('lockouts.print._signature')
</div>

<div class="keep-together">
    <div class="role-bar">Témoin (demandeur) / Witness (requester)</div>
    @include('lockouts.print._signature')
</div>

<p>Nous certifions que la consignation a été effectué conformément aux instructions et que les tests de démarrage ont été effectués.</p>
<p>By signing this document, we are attesting that the lockout and required start-up tests have been performed according to this procedure</p>

<div class="block-title">DÉCONSIGNATION / LOCKOUT REMOVAL</div>

<div class="keep-together">
    <div class="role-bar">Personne autorisée / Authorized person</div>
    @include('lockouts.print._signature')
</div>
