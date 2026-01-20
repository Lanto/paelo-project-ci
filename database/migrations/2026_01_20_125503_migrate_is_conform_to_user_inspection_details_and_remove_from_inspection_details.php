<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrer les données existantes de is_conform vers user_inspection_details
        // Pour chaque UserInspection, créer des enregistrements pour tous les détails de l'inspection
        $userInspections = DB::table('user_inspections')->get();
        
        foreach ($userInspections as $userInspection) {
            // Récupérer tous les détails de l'inspection
            $details = DB::table('inspection_details')
                ->join('inspection_components', 'inspection_details.component_id', '=', 'inspection_components.id')
                ->join('inspection_locations', 'inspection_components.location_id', '=', 'inspection_locations.id')
                ->join('inspection_levels', 'inspection_locations.level_id', '=', 'inspection_levels.id')
                ->where('inspection_levels.inspection_id', $userInspection->inspection_id)
                ->select('inspection_details.id as detail_id', 'inspection_details.is_conform')
                ->get();
            
            foreach ($details as $detail) {
                // Vérifier si l'enregistrement existe déjà
                $exists = DB::table('user_inspection_details')
                    ->where('user_inspection_id', $userInspection->id)
                    ->where('inspection_detail_id', $detail->detail_id)
                    ->exists();
                
                if (!$exists) {
                    DB::table('user_inspection_details')->insert([
                        'user_inspection_id' => $userInspection->id,
                        'inspection_detail_id' => $detail->detail_id,
                        'is_conform' => $detail->is_conform ?? 1, // Par défaut à 1 si null
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        
        // Supprimer la colonne is_conform de inspection_details
        Schema::table('inspection_details', function (Blueprint $table) {
            $table->dropColumn('is_conform');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recréer la colonne is_conform dans inspection_details
        Schema::table('inspection_details', function (Blueprint $table) {
            $table->tinyInteger('is_conform')->nullable()->default(1)->after('component_id');
        });
        
        // Migrer les données depuis user_inspection_details vers inspection_details
        // Prendre la valeur de la première UserInspection trouvée pour chaque détail
        $details = DB::table('inspection_details')->get();
        
        foreach ($details as $detail) {
            $userInspectionDetail = DB::table('user_inspection_details')
                ->where('inspection_detail_id', $detail->id)
                ->first();
            
            if ($userInspectionDetail) {
                DB::table('inspection_details')
                    ->where('id', $detail->id)
                    ->update(['is_conform' => $userInspectionDetail->is_conform ?? 1]);
            }
        }
    }
};
