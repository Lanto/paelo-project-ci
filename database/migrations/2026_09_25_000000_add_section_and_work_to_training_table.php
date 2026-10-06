<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les champs "Section" et "Poste" à la formation,
     * au même titre que "Département" (training.department_id).
     */
    public function up(): void
    {
        Schema::table('training', function (Blueprint $table) {
            if (!Schema::hasColumn('training', 'section_id')) {
                $table->unsignedBigInteger('section_id')->nullable()->after('department_id');
            }
            if (!Schema::hasColumn('training', 'work_id')) {
                $table->unsignedBigInteger('work_id')->nullable()->after('section_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('training', function (Blueprint $table) {
            if (Schema::hasColumn('training', 'work_id')) {
                $table->dropColumn('work_id');
            }
            if (Schema::hasColumn('training', 'section_id')) {
                $table->dropColumn('section_id');
            }
        });
    }
};
