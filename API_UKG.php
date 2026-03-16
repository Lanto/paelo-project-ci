<?php
/**
 * Authentification UKG Pro Login Service - PHP/cURL
 * Basé sur la documentation officielle : https://developer.ukg.com/hcm/docs/login-service
 */

// === CONFIGURATION ===
$endpoint = "https://ez12.ultipro.com/services/LoginService";  // Point d'accès pour l'environnement de test EZ12

$username = "PaeloServiceAccount";
$password = "7(E$[}.gA/K/9H2G9K+xir_7{Vp=5+c-a@Eo_iKY[5pjl7phTgDCMkE}/)5bJY}z";
$userApiKey = "G9QAEW000010";
$customerApiKey = "XOCQB";

echo "Authentification UKG Pro (EZ12)\n";
echo "Endpoint : $endpoint\n\n";

// === CONSTRUCTION DU CORPS SOAP EXACT SELON LA DOC ===
$soapEnvelope = <<<XML
<?xml version="1.0" encoding="utf-8"?>
<s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" 
            xmlns:a="http://www.w3.org/2005/08/addressing"
            xmlns:i="http://www.w3.org/2001/XMLSchema-instance"
            xmlns:h="http://www.ultipro.com/services/loginservice"
            xmlns:ct="http://www.ultipro.com/contracts">
  <s:Header>
    <a:Action s:mustUnderstand="1">http://www.ultipro.com/services/loginservice/ILoginService/Authenticate</a:Action>
    <h:ClientAccessKey>{$customerApiKey}</h:ClientAccessKey>
    <h:Password>{$password}</h:Password>
    <h:UserAccessKey>{$userApiKey}</h:UserAccessKey>
    <h:UserName>{$username}</h:UserName>
  </s:Header>
  <s:Body>
    <ct:TokenRequest />
  </s:Body>
</s:Envelope>
XML;

// === EN-TÊTES HTTP REQUIS ===
$headers = [
    "Content-Type: application/soap+xml; charset=utf-8",
    "SOAPAction: http://www.ultipro.com/services/loginservice/ILoginService/Authenticate",
    "Content-Length: " . strlen($soapEnvelope)
];

// === APPEL cURL ===
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $endpoint,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $soapEnvelope,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_TIMEOUT => 30,
    // Pour debug : ne pas suivre les redirections
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_HEADER => true  // Inclure les headers HTTP dans la réponse
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$responseHeaders = substr($response, 0, $headerSize);
$responseBody = substr($response, $headerSize);
$curlError = curl_error($ch);
curl_close($ch);

// === TRAITEMENT DE LA RÉPONSE ===
echo "Code HTTP : $httpCode\n";

if ($curlError) {
    echo "🔥 Erreur cURL : $curlError\n";
    exit(1);
}

if ($httpCode === 302) {
    echo "Redirection (302) → Les credentials ne sont peut-être pas acceptés ou l'IP n'est pas whitelistée.\n";
    if (preg_match('/Location:\s*(.+)/i', $responseHeaders, $m)) {
        echo "Vers : " . trim($m[1]) . "\n";
    }
    exit(1);
}

if ($httpCode !== 200) {
    echo "Échec HTTP $httpCode\n";
    echo "Réponse : " . substr($responseBody, 0, 500) . "...\n";
    exit(1);
}

// === PARSING XML DE RÉPONSE ===
libxml_use_internal_errors(true);
$xml = simplexml_load_string($responseBody);

if ($xml === false) {
    echo "Erreur de parsing XML :\n";
    foreach (libxml_get_errors() as $err) {
        echo "   - " . trim($err->message) . "\n";
    }
    echo "\nRéponse brute :\n$responseBody\n";
    exit(1);
}

// Enregistrer les namespaces pour XPath
$namespaces = $xml->getNamespaces(true);
foreach ($namespaces as $prefix => $ns) {
    $xml->registerXPathNamespace($prefix ?: 'ns', $ns);
}
// Namespace par défaut du Body
$xml->registerXPathNamespace('ct', 'http://www.ultipro.com/contracts');
$xml->registerXPathNamespace('h', 'http://www.ultipro.com/services/loginservice');

// === EXTRACTION DES VALEURS ===
// La réponse est dans <s:Body><TokenResponse><Status>...</Status><Token>...</Token>
$status = $xml->xpath('//h:Status')[0] ?? $xml->xpath('//ct:Status')[0] ?? null;
$message = $xml->xpath('//h:StatusMessage')[0] ?? null;
$token = $xml->xpath('//h:Token')[0] ?? $xml->xpath('//ct:Token')[0] ?? null;

$statusValue = (string)($status ?? '');
$messageValue = (string)($message ?? '');
$tokenValue = (string)($token ?? '');

echo "\n Résultat :\n";
echo "   Status : $statusValue\n";
if ($messageValue) echo "   Message : $messageValue\n";

if (strtolower($statusValue) === 'ok') {
    echo "\n AUTHENTIFICATION RÉUSSIE ! \n";
    echo " Token : $tokenValue\n";
    echo " Utilisez ce token dans le header 'AuthenticationToken' pour les appels suivants.\n";
    
    // Sauvegarder le token pour usage ultérieur (optionnel)
    // file_put_contents('ukg_token.txt', $tokenValue);
    
} else {
    echo "\n Échec d'authentification.\n";
    echo " Vérifiez : credentials, IP whitelistée, environnement EZ12 actif.\n";
}

// === DEBUG OPTIONNEL ===
// echo "\n=== REQUEST SOAP ===\n$soapEnvelope\n";
// echo "\n=== RESPONSE HEADERS ===\n$responseHeaders\n";
// echo "\n=== RESPONSE BODY ===\n$responseBody\n";

?>