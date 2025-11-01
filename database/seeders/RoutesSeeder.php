<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class RoutesSeeder extends Seeder
{
    public function run(): void
    {
        $routes = collect(Route::getRoutes())->map(function ($route) 
        {
            return [
                'name' => $route->getName(),
                'method' => implode('|', $route->methods()),
                'uri' => $route->uri(),
                'action' => $route->getActionName()
            ];
        });

        $found = 0;
        $inserted = 0;
        foreach ($routes as $route) 
        {
            if ($route['name'] && $route['action'] && $route['action'] != 'Closure')
            {
                $result = DB::table('routes')->insertOrIgnore([
                    'name' => $route['name'],
                    'method' => $route['method'],
                    'uri' => $route['uri'],
                    'action' => $route['action'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $found++;
                if ($result)
                {
                    $inserted++;
                }
            }
        }
        $total = count($routes);
        echo "Total : $total | Found : $found | Inserted : $inserted ". PHP_EOL;
    }
}
