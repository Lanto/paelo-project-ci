<?php

namespace App\Services;

use SoapClient;
use SoapHeader;
use Exception;
use Illuminate\Support\Facades\Log;

class UKGService
{
    protected $endpoint;
    protected $CustomerApiKey;

    /**
     * __construct
     */
    public function __construct() 
    {
        $this->endpoint = env('API_UKG_ENDPOINT');
        $this->CustomerApiKey = env('API_UKG_CUSTOMER_API_KEY');
    }

    /**
     * authenticate
     */
    public function authenticate()
    {
        $CustomerApiKey = $this->CustomerApiKey;
        $Password       = env('API_UKG_PASSWORD');
        $UserAPIkey     = env('API_UKG_USER_API_KEY');
        $UserName       = env('API_UKG_USERNAME');

        $soapEnvelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" 
                        xmlns:a="http://www.w3.org/2005/08/addressing"
                        xmlns:i="http://www.w3.org/2001/XMLSchema-instance"
                        xmlns:h="http://www.ultipro.com/services/loginservice"
                        xmlns:ct="http://www.ultipro.com/contracts">
            <s:Header>
                <a:Action s:mustUnderstand="1">http://www.ultipro.com/services/loginservice/ILoginService/Authenticate</a:Action>
                <h:ClientAccessKey>{$CustomerApiKey}</h:ClientAccessKey>
                <h:Password>{$Password}</h:Password>
                <h:UserAccessKey>{$UserAPIkey}</h:UserAccessKey>
                <h:UserName>{$UserName}</h:UserName>
            </s:Header>
            <s:Body>
                <ct:TokenRequest />
            </s:Body>
            </s:Envelope>
            XML;
        
        $headers = [
            "Content-Type: application/soap+xml; charset=utf-8",
            "SOAPAction: http://www.ultipro.com/services/loginservice/ILoginService/Authenticate",
            "Content-Length: " . strlen($soapEnvelope)
        ];

        $curl = curl_init();
        $curl_options = [
            CURLOPT_URL => $this->endpoint . '/services/LoginService',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $soapEnvelope,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HEADER => true
        ];
        curl_setopt_array($curl, $curl_options);
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $response_headers = substr($response, 0, $header_size);
        $response_body = substr($response, $header_size);
        $curl_error = curl_error($curl);
        
        // curl errro
        if ($curl_error)
        {
            Log::info($curl_error);
            return response()->json([
                "success" => false,
                "message" => $curl_error,
            ], $http_code);
        }

        // http code errors
        if ($http_code != 200) 
        {
            Log::info(substr($response_body, 0, 500));
            return response()->json([
                "success" => false,
                "message" => substr($response_body, 0, 500),
            ], $http_code);
        }

        // xml load
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response_body);

        // xml parsing error
        if ($xml === false) 
        {
            Log::info("Error parsing XML");
            foreach (libxml_get_errors() as $err) 
            {
                Log::info($err->message);
            }
            return response()->json([
                "success" => false,
                "message" => 'Error parsing XML',
            ], $http_code);
        }

        // xml processing
        $namespaces = $xml->getNamespaces(true);
        foreach ($namespaces as $prefix => $ns) 
        {
            $xml->registerXPathNamespace($prefix ?: 'ns', $ns);
        }
        $xml->registerXPathNamespace('ct', 'http://www.ultipro.com/contracts');
        $xml->registerXPathNamespace('h', 'http://www.ultipro.com/services/loginservice');
        $status = $xml->xpath('//h:Status')[0] ?? $xml->xpath('//ct:Status')[0] ?? null;
        $message = $xml->xpath('//h:StatusMessage')[0] ?? null;
        $token = $xml->xpath('//h:Token')[0] ?? $xml->xpath('//ct:Token')[0] ?? null;
        $status_value = (string) ($status ?? '');
        $message_value = (string) ($message ?? '');
        $token_value = (string) ($token ?? '');
        Log::info($message_value);
        if (strtolower($status_value) !== 'ok') 
        {
            Log::info("Authentification failed");
            return response()->json([
                "success" => false,
                "message" => 'Authentification failed',
            ], $http_code);
        }
        
        return response()->json([
            "success" => true,
            "token" => $token_value,
        ], $http_code);
    }

    /**
     * employments
     */
    public function employments($token)
    {
        $endpoint = $this->endpoint . '/services/employeeemploymentinformation';
        $customerApiKey = $this->CustomerApiKey;

        $soapEnvelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:a="http://www.w3.org/2005/08/addressing" xmlns:s="http://www.w3.org/2003/05/soap-envelope">
                <s:Header>
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/services/employeeemploymentinformation/IEmployeeEmploymentInformation/FindEmploymentInformations</a:Action>
                    <ultiproToken xmlns="http://www.ultipro.com/foundation/authentication/ultiproToken">{$token}</ultiproToken> 
                    <ClientAccessKey xmlns="http://www.ultipro.com/foundation/authentication/clientaccesskey">{$customerApiKey}</ClientAccessKey> 
                </s:Header>
                <s:Body>
                    <FindEmploymentInformations xmlns="http://www.ultipro.com/services/employeeemploymentinformation">
                        <query xmlns:b="http://www.ultipro.com/contracts" xmlns:i="http://www.w3.org/2001/XMLSchema-instance">
                            <b:CompanyCode /> 
                            <b:CompanyName /> 
                            <b:Country /> 
                            <b:EmployeeNumber /> 
                            <b:FirstName>like (a%)</b:FirstName> 
                            <b:FormerName /> 
                            <b:FullOrPartTime /> 
                            <b:Job /> 
                            <b:LastHire /> 
                            <b:LastName /> 
                            <b:Location /> 
                            <b:OrganizationLevel1 /> 
                            <b:OrganizationLevel2 /> 
                            <b:OrganizationLevel3 /> 
                            <b:OrganizationLevel4 /> 
                            <b:OriginalHire /> 
                            <b:PageNumber /> 
                            <b:PageSize /> 
                            <b:PayGroup /> 
                            <b:Status /> 
                            <b:SupervisorLastName /> 
                            <b:TerminationDate /> 
                            <b:TimeClockId /> 
                        </query>
                    </FindEmploymentInformations>
                </s:Body>
            </s:Envelope>
            XML;
        
        $headers = [
            "Content-Type: application/soap+xml; charset=utf-8",
            "SOAPAction: http://www.ultipro.com/services/employeeemploymentinformation/IEmployeeEmploymentInformation/FindEmploymentInformations",
            "Content-Length: " . strlen($soapEnvelope)
        ];

        $curl = curl_init();
        $curl_options = [
            CURLOPT_URL => $endpoint,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $soapEnvelope,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HEADER => true
        ];
        curl_setopt_array($curl, $curl_options);
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $response_headers = substr($response, 0, $header_size);
        $response_body = substr($response, $header_size);
        $curl_error = curl_error($curl);

        // curl errro
        if ($curl_error)
        {
            Log::info($curl_error);
            return response()->json([
                "success" => false,
                "message" => $curl_error,
            ], $http_code);
        }

        // http code errors
        if ($http_code != 200) 
        {
            Log::info(substr($response_body, 0, 500));
            return response()->json([
                "success" => false,
                "message" => substr($response_body, 0, 500),
            ], $http_code);
        }

        // xml load
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response_body);
        
        return $response;
    }
}