<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use stdClass;

class AppController extends Controller
{
    /**
     * get_object
     */
    public function get_object(Request $request)
    {
        $model = $request->model;
        $id = $request->id ? : 0;
        $duration = isset($request->duration) ? $request->duration : 'second';
        $object = new stdClass();

        eval("\$object = App\Models\\$model::find($id);");
        $this->check_company($object);

        if (isset($object->company))
        {
            $object->company = $object->company;
        }

        if (isset($object->duration) && $duration)
        {
            if ($duration == 'second')
            {
                $object->duration = $this->second_to_time($object->duration);
            }
            else if ($duration == 'minute')
            {
                $object->duration = $this->minute_to_time($object->duration);
            }
        }

        return $object;
    }
}
