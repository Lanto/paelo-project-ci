<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class ForbiddenRoutesSeeder extends Seeder
{
    public function run(): void
    {
        // Rôles interdits sur ces routes
        $roles = [4, 5]; // tu peux en ajouter d’autres ici

        // Toutes les routes Laravel enregistrées
        $allRoutes = collect(Route::getRoutes())
            ->map(fn($route) => $route->getName())
            ->filter(fn($name) => !empty($name)) // garder que celles nommées
            ->unique()
            ->values()
            ->toArray();

        // Si tu veux restreindre seulement à certaines familles (ex: users, employer, etc.)
        $restrictedPrefixes = [
           'users.',
            'employer.',
            'location.',
            'training_location.',
            'department.',
            'subdepartment.',
            'work.',
            'subjobs.',
            'section.',
            'team.',
            'employecategory.',
            'placeofbirth.',
            'portofregistry.',
            'competency.',
            'competencyuser.',
            'competencyservice.',
            'competencycardrequests.',
            'competencyview.',
            'work-status.',
            'assign-users.',
            'companies.',
            'group.',
            'admin-view.',
            'admin-roles.',
            'admin-assignment.',
            'admin-permission.',
        ];

        // Filtrer uniquement les routes concernées
        $restrictedRoutes = array_filter($allRoutes, function ($routeName) use ($restrictedPrefixes) {
            foreach ($restrictedPrefixes as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    return true;
                }
            }
            return false;
        });

        // Insérer les données
        foreach ($roles as $roleId) {
            foreach ($restrictedRoutes as $routeName) {
                DB::table('forbidden_routes')->insertOrIgnore([
                    'role_id' => $roleId,
                    'route_name' => $routeName,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        echo "✅ " . count($restrictedRoutes) . " routes insérées pour les rôles : " . implode(', ', $roles) . PHP_EOL;
    }
}
