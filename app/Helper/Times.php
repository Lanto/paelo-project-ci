<?php 

namespace App\Helper;

class Times {

    /**
     * minute_to_time
     */
    public static function minute_to_time($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        $formattedTime = sprintf("%02d:%02d:00", $hours, $remainingMinutes);
        return $formattedTime;
    }

    /**
     * second_to_time
     */
    public static function second_to_time($seconds)
    {
        $minute = floor($seconds / 60);
        return Times::minute_to_time($minute);
    }

    /**
     * sec_to_time
     */
    public static function sec_to_time($seconds)
    {
        return gmdate("H:i", $seconds);
    }

    /**
     * sec_to_time_full
     */
    public static function sec_to_time_full($seconds)
    {
        // Pas de gmdate : il repart à 0 après 24 h. On calcule les heures sans plafond.
        $seconds = is_numeric($seconds) ? max(0, (int) $seconds) : 0;
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }

    /**
     * time_to_second
     */
    public static function time_to_second($time) 
    {
        $list_time = explode(':', $time, 3);
        if (count($list_time) == 1) 
        {
            $list_time[] = 0;
            $list_time[] = 0;
        }
        else if (count($list_time) == 2) 
        {
            $list_time[] = 0;
        }
        list($hours, $minutes, $seconds) = $list_time;
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }

    /**
     * time_to_minute
     */
    public static function time_to_minute($time) 
    {
        $list_time = explode(':', $time, 3);
        if (count($list_time) == 1) 
        {
            $list_time[] = 0;
            $list_time[] = 0;
        }
        else if (count($list_time) == 2) 
        {
            $list_time[] = 0;
        }
        list($hours, $minutes, $seconds) = $list_time;
        return ($hours * 60) + $minutes;
    }
}

?>