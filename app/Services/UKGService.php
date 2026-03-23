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
    protected $endpoint_message;
    protected $http_code;

    protected $ServiceId;
    protected $ClientAccessKey;
    protected $Token;
    protected $InstanceKey;

    /**
     * __construct
     */
    public function __construct() 
    {
        $this->endpoint = env('API_UKG_ENDPOINT');
        $this->CustomerApiKey = env('API_UKG_CUSTOMER_API_KEY');
    }

    /**
     * login
     */
    public function login()
    {
        $CustomerApiKey = $this->CustomerApiKey;
        $Password       = env('API_UKG_PASSWORD');
        $UserAPIkey     = env('API_UKG_USER_API_KEY');
        $UserName       = env('API_UKG_USERNAME');

        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing"> 
                <s:Header> 
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bidata/2/IBIDataService/LogOn</a:Action>  
                    <a:To s:mustUnderstand="1">https://servicehost/services/BiDataService</a:To>  
                </s:Header> 
                <s:Body> 
                    <LogOn xmlns="http://www.ultipro.com/dataservices/bidata/2">   
                    <logOnRequest xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                        <UserName>{$UserName}</UserName>  
                        <Password>{$Password}</Password>  
                        <ClientAccessKey>{$CustomerApiKey}</ClientAccessKey>  
                        <UserAccessKey>{$UserAPIkey}</UserAccessKey>  
                    </logOnRequest> 
                    </LogOn> 
                </s:Body> 
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIDataService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;

        // xml processing
        $xml->registerXPathNamespace('s', 'http://www.w3.org/2003/05/soap-envelope');
        $xml->registerXPathNamespace('u', 'http://www.ultipro.com/dataservices/bidata/2');

        $result = $xml->xpath('//u:LogOnResult')[0];

        $data = [];
        foreach ($result->children() as $key => $value) 
        {
            $data[$key] = (string) $value;
        }

        $Status = $data['Status'] ?? false;
        if (strtolower($Status) !== 'ok') 
        {
            $message = $this->endpoint_message . "Authentification failed";
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $this->http_code);
        }
        
        $this->ServiceId = $data['ServiceId'] ?? false;
        $this->ClientAccessKey = $data['ClientAccessKey'] ?? false;
        $this->Token = $data['Token'] ?? false;
        $this->InstanceKey = $data['InstanceKey'] ?? false;
        
        return response()->json([
            "success" => true,
            "data" => $data,
        ], $this->http_code);
    }

    /**
     * GetReportList
     */
    public function GetReportList()
    {
        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing"> 
                <s:Header> 
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bidata/2/IBIDataService/GetReportList</a:Action>  
                    <a:To s:mustUnderstand="1">https://servicehost/services/BiDataService</a:To>  
                </s:Header> 
                <s:Body> 
                    <GetReportList xmlns="http://www.ultipro.com/dataservices/bidata/2"> 
                    <context xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                        <ServiceId>{$this->ServiceId}</ServiceId>  
                        <ClientAccessKey>{$this->ClientAccessKey}</ClientAccessKey>
                        <!-- GUID, unique per user session -->
                        <Token>{$this->Token}</Token>
                        <Status>Ok</Status>
                        <StatusMessage i:nil="true" />
                        <!-- GUID, unique per user session  -->
                        <InstanceKey>{$this->InstanceKey}</InstanceKey>
                    </context> 
                    </GetReportList> 
                </s:Body> 
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIDataService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;
    }

    /**
     * GetReportParameters
     */
    public function GetReportParameters()
    {
        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing"> 
                <s:Header> 
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bidata/2/IBIDataService/GetReportParameters</a:Action>  
                    <a:To s:mustUnderstand="1">https://servicehost/services/BiDataService</a:To>  
                </s:Header> 
                <s:Body> 
                    <GetReportParameters xmlns="http://www.ultipro.com/dataservices/bidata/2"> 
                    <reportPath>/content/folder[@name='zzzCompany Folders']/folder[@name='The Heico Companies, LLC.']/folder[@name='UKG Pro']/folder[@name='Paelo Data']/report[@name='Paelo Data']</reportPath>  
                    <context xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                        <ServiceId>{$this->ServiceId}</ServiceId>  
                        <ClientAccessKey>{$this->ClientAccessKey}</ClientAccessKey>
                        <!-- GUID, unique per user session -->  
                        <Token>{$this->Token}</Token>
                        <Status>Ok</Status>  
                        <StatusMessage i:nil="true" />
                        <!-- GUID, unique per user session -->
                        <InstanceKey>{$this->InstanceKey}</InstanceKey>
                    </context> 
                    </GetReportParameters> 
                </s:Body> 
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIDataService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;
    }

    /**
     * ExecuteReport
     */
    public function ExecuteReport()
    {
        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing"> 
                <s:Header> 
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bidata/2/IBIDataService/ExecuteReport</a:Action>  
                    <a:To s:mustUnderstand="1">https://servicehost/services/BiDataService</a:To>  
                </s:Header> 
                <s:Body> 
                    <ExecuteReport xmlns="http://www.ultipro.com/dataservices/bidata/2"> 
                        <request xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                            <ReportPath>/content/folder[@name='zzzCompany Folders']/folder[@name='The Heico Companies, LLC.']/folder[@name='UKG Pro']/folder[@name='Paelo Data']/report[@name='Paelo Data']</ReportPath>  
                            <ReportParameters> 
                                <ReportParameter> 
                                    <Name>Month</Name>  
                                    <Value>1</Value>  
                                    <Required>false</Required>  
                                    <DataType>xsdDouble</DataType>  
                                    <MultiValued>true</MultiValued>  
                                </ReportParameter> 
                            </ReportParameters> 
                        </request> 
                        <context xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                            <ServiceId>{$this->ServiceId}</ServiceId>  
                            <ClientAccessKey>{$this->ClientAccessKey}</ClientAccessKey>
                            <Token>{$this->Token}</Token>
                            <Status>Ok</Status>
                            <StatusMessage i:nil="true" />
                            <InstanceKey>{$this->InstanceKey}</InstanceKey> 
                        </context> 
                    </ExecuteReport> 
                </s:Body> 
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIDataService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;

        // xml processing
        $xml->registerXPathNamespace('s', 'http://www.w3.org/2003/05/soap-envelope');
        $xml->registerXPathNamespace('u', 'http://www.ultipro.com/dataservices/bidata/2');

        $result = $xml->xpath('//u:ExecuteReportResult')[0];

        $data = [];
        foreach ($result->children() as $key => $value) 
        {
            $val = (string) $value;
            $data[$key] = $val === '' ? null : $val;
        }

        $Status = $data['Status'] ?? false;
        if (strtolower($Status) !== 'success') 
        {
            $message = $this->endpoint_message . "Authentification failed";
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $this->http_code);
        }
        
        return response()->json([
            "success" => true,
            "data" => $data,
        ], $this->http_code);
    }

    /**
     * ReportStream
     */
    public function ReportStream($ReportKey, $ReportRetrievalUri)
    {
        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing">
                <s:Header>
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bistream/2/IBIStreamService/RetrieveReport</a:Action>
                    <h:ReportKey xmlns:h="http://www.ultipro.com/dataservices/bistream/2" xmlns="http://www.ultipro.com/dataservices/bistream/2">{$ReportKey}</h:ReportKey>
                    <a:To s:mustUnderstand="1">{$ReportRetrievalUri}</a:To>
                </s:Header>
                <s:Body xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema">
                    <RetrieveReportRequest xmlns="http://www.ultipro.com/dataservices/bistream/2"/>
                </s:Body>
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIStreamingService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;

        // xml processing
        $xml->registerXPathNamespace('s', 'http://www.w3.org/2003/05/soap-envelope');
        $xml->registerXPathNamespace('h', 'http://www.ultipro.com/dataservices/bistream/2');
        $xml->registerXPathNamespace('b', 'http://www.ultipro.com/dataservices/bistream/2');

        $Status = (string) $xml->xpath('//h:Status')[0] ?? false;
        if (strtolower($Status) !== 'completed')
        {
            $message = $this->endpoint_message . "Authentification failed";
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $this->http_code);
        }
        
        $ReportStream = (string) $xml->xpath('//b:ReportStream')[0] ?? false;
        $ReportStreamXML = base64_decode($ReportStream);
        $xml_data = simplexml_load_string($ReportStreamXML);
        $columns = [];
        foreach ($xml_data->metadata->item as $item) 
        {
            $columns[] = (string) $item['name'];
        }
        $data = [];
        foreach ($xml_data->data->row as $row) 
        {
            $row_data = [];
            $i = 0;
            foreach ($row->value as $value) 
            {
                $columnName = $columns[$i];
                $row_data[$columnName] = (string) $value;
                $i++;
            }
            $data[] = $row_data;
        }

        return response()->json([
            "success" => true,
            "data" => $data,
        ], $this->http_code);
    }

    /**
     * Logoff
     */
    public function Logoff()
    {
        $soap_envelope = <<<XML
            <?xml version="1.0" encoding="utf-8"?>
            <s:Envelope xmlns:s="http://www.w3.org/2003/05/soap-envelope" xmlns:a="http://www.w3.org/2005/08/addressing"> 
                <s:Header> 
                    <a:Action s:mustUnderstand="1">http://www.ultipro.com/dataservices/bidata/2/IBIDataService/LogOff</a:Action>  
                    <a:To s:mustUnderstand="1">http://servicehost/services/BiDataService</a:To>  
                </s:Header> 
                <s:Body> 
                    <LogOff xmlns="http://www.ultipro.com/dataservices/bidata/2"> 
                    <context xmlns:i="http://www.w3.org/2001/XMLSchema-instance"> 
                        <ServiceId>{$this->ServiceId}</ServiceId>  
                        <ClientAccessKey>{$this->ClientAccessKey}</ClientAccessKey>  
                        <Token>{$this->Token}</Token>  
                        <Status>Ok</Status>  
                        <StatusMessage i:nil="true" />  
                        <InstanceKey>{$this->InstanceKey}</InstanceKey>  
                    </context> 
                    </LogOff> 
                </s:Body> 
            </s:Envelope>
            XML;
        
        // curl exec
        $response = $this->curl_exec('/services/BIDataService', $soap_envelope);
        if ($response instanceof \Illuminate\Http\JsonResponse)
        {
            return $response;
        }
        $xml = $response;

        // xml processing
        $xml->registerXPathNamespace('s', 'http://www.w3.org/2003/05/soap-envelope');
        $xml->registerXPathNamespace('u', 'http://www.ultipro.com/dataservices/bidata/2');

        $result = $xml->xpath('//u:LogOffResult')[0];

        $data = [];
        foreach ($result->children() as $key => $value) 
        {
            $val = (string) $value;
            $data[$key] = $val === '' ? null : $val;
        }   

        $Status = $data['Status'] ?? false;
        if (strtolower($Status) !== 'loggedoff') 
        {
            $message = $this->endpoint_message . "LogOff failed";
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $this->http_code);
        }
        
        return response()->json([
            "success" => true,
            "data" => $data,
        ], $this->http_code);
    }


    /**
     * curl_exec
     */
    protected function curl_exec($endpoint, $soap_envelope)
    {
        $headers = [
            "Content-Type: application/soap+xml; charset=utf-8",
            "Content-Length: " . strlen($soap_envelope)
        ];

        $curl = curl_init();
        $curl_options = [
            CURLOPT_URL => $this->endpoint . $endpoint,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $soap_envelope,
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
        $this->http_code = $http_code;
        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $response_headers = substr($response, 0, $header_size);
        $response_body = substr($response, $header_size);
        $curl_error = curl_error($curl);
        
        // var_dump($response_body);

        $endpoint_message = '[' . $curl_options[CURLOPT_URL] . '] ';
        $this->endpoint_message = $endpoint_message;

        // curl errro
        if ($curl_error)
        {
            $message = $endpoint_message . $curl_error;
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $http_code);
        }

        // http code errors
        if ($http_code != 200) 
        {
            $message = $endpoint_message . substr($response_body, 0, 500);
            Log::info($message);
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $http_code);
        }
        
        // xml load
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($response_body);

        // xml parsing error
        if ($xml === false) 
        {
            $message = $endpoint_message . "Error parsing XML";
            Log::info($message);
            foreach (libxml_get_errors() as $err) 
            {
                $message = $endpoint_message . $err->message;
                Log::info($message);
            }
            return response()->json([
                "success" => false,
                "message" => $message,
            ], $http_code);
        }
        
        return $xml;
    }
}