<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UKGService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UKGController
{
    /**
     * login
     */
    public function login()
    {
        $service = new UKGService();

        $response = $service->authenticate();

        $response_object = $response->getData();
        
        $token = $response_object->token ?? false;
        
        return $token;
    }

    /**
     * get_employments
     */
    public function get_employments($token)
    {
        $service = new UKGService();

        $response = $service->employments($token);
        
        return $response;
    }
}
