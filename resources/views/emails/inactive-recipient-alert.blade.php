<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .header { background: #e74c3c; color: white; padding: 20px; text-align: center; }
        .content { max-width: 600px; margin: 0 auto; padding: 20px; }
        .footer { background: #f5f5f5; padding: 20px; text-align: center; font-size: 12px; }
        .alert-box { background: #fdf2f2; border: 1px solid #e74c3c; border-radius: 5px; padding: 15px; margin: 15px 0; }
        .info-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        .info-table td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        .info-table td:first-child { font-weight: bold; width: 140px; color: #555; }
        .button { display: inline-block; padding: 10px 20px; background: #4a90e2; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%" cellpadding="0" cellspacing="0" border="0">
            <tr>
                <td width="30%" align="left" valign="middle">
                    <div style="background: white; padding: 8px 12px; border-radius: 6px; display: inline-block; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                        <img src="{{ url('assets/images/favicon-paelo.png') }}" alt="Paelo" style="max-height: 45px; width: auto; display: block; margin: 0 auto;">
                        <div style="font-size: 9px; color: #357abd; font-weight: 600; margin: 4px 0 0 0; text-align: center; text-transform: uppercase; letter-spacing: 0.5px;">PAELO</div>
                    </div>
                </td>
                <td width="70%" align="center" valign="middle" style="padding: 0 10px;">
                    <h1 style="margin: 0; font-size: 20px; font-weight: 600; line-height: 1.3; color: white;">Adresse courriel inactive</h1>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="alert-box">
            <strong>Une tentative d'envoi de courriel a échoué car le destinataire est marqué comme inactif dans Postmark.</strong>
        </div>

        <table class="info-table">
            <tr>
                <td>Destinataire</td>
                <td><strong>{{ $recipient }}</strong></td>
            </tr>
            <tr>
                <td>Date</td>
                <td>{{ now()->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td>Application</td>
                <td>{{ config('app.name') }}</td>
            </tr>
            @if($context)
            <tr>
                <td>Contexte</td>
                <td>{{ $context }}</td>
            </tr>
            @endif
            <tr>
                <td>Erreur</td>
                <td style="color: #e74c3c;">{{ $errorMessage }}</td>
            </tr>
        </table>

        <p><strong>Action requise :</strong></p>
        <ul>
            <li>Vérifier l'adresse dans Postmark → Suppressions → réactiver si l'adresse est valide</li>
            <li>Vérifier/corriger l'adresse courriel dans le profil de l'utilisateur</li>
        </ul>

        <p style="text-align: center;">
            <a href="https://account.postmarkapp.com" class="button">Ouvrir Postmark</a>
        </p>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
        <p><small>Ce courriel est envoyé automatiquement par le système de surveillance Paelo.</small></p>
    </div>
</body>
</html>
