<?php
// API_UKG_FINAL.php

require __DIR__ . '/vendor/autoload.php';

// Charger .env proprement via phpdotenv
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

$endpoint = rtrim(getenv('API_UKG_ENDPOINT') ?: 'https://rental2.ultipro.com', '/') . '/services/BiDataService';
$userName = "PaeloServiceAccount";
$password = 'Mc%bbx^EpR[.c6X[01I+9[1FFS!DSrcz?b[ZSoH%)UFoAePm9p5cCvIpnly8J0M^';
$customerKey = 'XOCQB';
$userKey = 'GA37UW000010';

echo "Authentification UKG Pro (BiDataService)\n";
echo "Endpoint : {$endpoint}\n";
echo "Username : " . ($userName ? $userName : 'MANQUANT') . "\n";
echo "CustomerKey : " . ($customerKey ? substr($customerKey, 0, 5) . '...' : 'MANQUANT') . "\n";
echo "UserKey : " . ($userKey ? substr($userKey, 0, 5) . '...' : 'MANQUANT') . "\n\n";

if (!$userName || !$password || !$customerKey || !$userKey) {
    echo "ERREUR : Variables manquantes. Verifiez votre .env (guillemets pour valeurs spéciales !)\n";
    exit(1);
}

$soapAction = 'http://www.ultipro.com/dataservices/bidata/2/IBIDataService/LogOn';

$soapBody = '<?xml version="1.0" encoding="utf-8"?>' .
'<s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing">' .
  '<s:Header>' .
    '<a:Action s:mustUnderstand="1">' . $soapAction . '</a:Action>' .
    '<a:To s:mustUnderstand="1">' . $endpoint . '</a:To>' .
  '</s:Header>' .
  '<s:Body>' .
    '<LogOn xmlns="http://www.ultipro.com/dataservices/bidata/2">' .
      '<logOnRequest xmlns:i="http://www.w3.org/2001/XMLSchema-instance">' .
        '<UserName>' . htmlspecialchars($userName) . '</UserName>' .
        '<Password>' . htmlspecialchars($password) . '</Password>' .
        '<ClientAccessKey>' . htmlspecialchars($customerKey) . '</ClientAccessKey>' .
        '<UserAccessKey>' . htmlspecialchars($userKey) . '</UserAccessKey>' .
      '</logOnRequest>' .
    '</LogOn>' .
  '</s:Body>' .
'</s:Envelope>';

$headers = [
    'Content-Type: application/soap+xml; charset=utf-8',
    'Content-Length: ' . strlen($soapBody)
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $endpoint,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $soapBody,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HEADER => true,
    CURLOPT_FOLLOWLOCATION => false
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

echo "Code HTTP : {$httpCode}\n";
echo "Header size : {$headerSize}\n\n";

// Separation headers / corps
$responseBody = trim(substr($response, $headerSize));
echo "=== CORPS SOAP ===\n" . substr($responseBody, 0, 800) . "\n\n";

libxml_use_internal_errors(true);
$xml = simplexml_load_string($responseBody);

if ($xml === false) {
    echo "XML Parse Error:\n";
    foreach (libxml_get_errors() as $e) echo "  " . trim($e->message) . "\n";
    exit(1);
}

$xml->registerXPathNamespace('ns', 'http://www.ultipro.com/dataservices/bidata/2');
$status = $xml->xpath('//ns:LogOnResult/ns:Status')[0] ?? null;
$token = $xml->xpath('//ns:LogOnResult/ns:Token')[0] ?? null;
$message = $xml->xpath('//ns:LogOnResult/ns:StatusMessage')[0] ?? null;

$statusVal = $status ? (string)$status : 'UNKNOWN';
$tokenVal = $token ? (string)$token : '';
$msgVal = $message ? (string)$message : '';

echo "Resultat authentification :\n";
echo "  Status : {$statusVal}\n";
echo "  Message : {$msgVal}\n";
echo "  Token : " . ($tokenVal ? substr($tokenVal, 0, 20) . '...' : 'N/A') . "\n\n";

if (strtolower($statusVal) !== 'ok') {
    echo "ECHEC AUTHENTIFICATION\n";
    echo "Verifiez dans le portail UKG :\n";
    echo "  - Service Account (pas user normal)\n";
    echo "  - Permission Reports-as-a-Service activee\n";
    echo "  - CustomerAccessKey / UserAccessKey corrects\n";
    echo "  - Mot de passe valide (testez login web)\n";
    exit(1);
}

echo "AUTHENTIFICATION REUSSIE !\n";
echo "Token : {$tokenVal}\n";
file_put_contents('ukg_token.txt', $tokenVal);
echo "Token sauvegarde dans ukg_token.txt\n";