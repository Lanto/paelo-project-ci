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
                    <h1 style="margin: 0; font-size: 20px; font-weight: 600; line-height: 1.3; color: white;">Alerte Postmark Outbound</h1>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">
        <div class="alert-box">
            <strong>Le service d'envoi de courriels sortants (outbound) de Postmark est actuellement indisponible.</strong>
        </div>

        <table class="info-table">
            <tr>
                <td>Date</td>
                <td>{{ now()->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td>Application</td>
                <td>{{ config('app.name') }}</td>
            </tr>
            <tr>
                <td>Environnement</td>
                <td>{{ config('app.env') }}</td>
            </tr>
            @if($context)
            <tr>
                <td>Contexte</td>
                <td>{{ $context }}</td>
            </tr>
            @endif
        </table>

        <p>Les utilisateurs reçoivent un message leur indiquant de réessayer plus tard. Aucune mise en maintenance n'a été déclenchée.</p>

        <p><strong>Action requise :</strong> Vérifiez le statut sur <a href="https://status.postmarkapp.com">https://status.postmarkapp.com</a></p>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
        <p><small>Ce courriel est envoyé automatiquement par le système de surveillance Paelo.</small></p>
    </div>
</body>
</html>
