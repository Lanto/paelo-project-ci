<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;

class XAPIController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected $locale;

    /**
     * Lightweight constructor for xAPI endpoints
     * Does NOT load settings/company from database
     * xAPI uses its own Basic Auth header authentication
     */
    public function __construct(Request $request)
    {
        // Only set locale, skip all database operations
        $locale = $request->segment(1);
        if (in_array($locale, config('languages'))) 
        {
            App::setLocale($locale);
        } 
        else 
        {
            $locale = env('APP_LOCALE', 'en');
            App::setLocale($locale);
        }
        View::share('locale', $locale);
        $this->locale = $locale;
    }

    /**
     * Helper method for time conversion (from Controller)
     */
    public function sec_to_time($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Helper method for time conversion (from Controller)
     */
    public function second_to_time($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    /**
     * Helper method for time conversion (from Controller)
     */
    public function time_to_second($time)
    {
        $parts = explode(':', $time);
        if (count($parts) == 3) {
            return $parts[0] * 3600 + $parts[1] * 60 + $parts[2];
        }
        return 0;
    }
}

