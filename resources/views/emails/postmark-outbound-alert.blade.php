<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Alerte Postmark Outbound</title>
</head>
<body>
    <h2>⚠️ Alerte : Service Postmark Outbound en panne</h2>
    
    <p>Le service d'envoi de courriels sortants (outbound) de Postmark est actuellement indisponible.</p>
    
    <p><strong>Date :</strong> {{ now()->format('Y-m-d H:i:s') }}</p>
    <p><strong>Application :</strong> {{ config('app.name') }}</p>
    <p><strong>Environnement :</strong> {{ config('app.env') }}</p>
    
    @if($context)
    <p><strong>Contexte :</strong> {{ $context }}</p>
    @endif
    
    <p>Les utilisateurs reçoivent un message leur indiquant de réessayer plus tard. Aucune mise en maintenance n'a été déclenchée.</p>
    
    <hr>
    <p>Vérifiez le statut sur : <a href="https://status.postmarkapp.com">https://status.postmarkapp.com</a></p>
</body>
</html>
