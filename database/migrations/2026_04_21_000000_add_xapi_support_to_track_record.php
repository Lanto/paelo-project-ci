<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('track_record')) {
            return; // Table doesn't exist yet, skip
        }

        Schema::table('track_record', function (Blueprint $table) {
            // Add xAPI support columns if they don't exist
            if (!Schema::hasColumn('track_record', 'xapi_statements')) {
                $table->longText('xapi_statements')->nullable()->after('scorm_data');
            }
            
            if (!Schema::hasColumn('track_record', 'xapi_standard')) {
                $table->string('xapi_standard')->default('SCORM')->after('xapi_statements');
            }

            if (!Schema::hasColumn('track_record', 'xapi_actor_id')) {
                $table->string('xapi_actor_id')->nullable()->after('xapi_standard');
            }

            if (!Schema::hasColumn('track_record', 'xapi_last_activity')) {
                $table->timestamp('xapi_last_activity')->nullable()->after('xapi_actor_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('track_record', function (Blueprint $table) {
            $columns = ['xapi_statements', 'xapi_standard', 'xapi_actor_id', 'xapi_last_activity'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('track_record', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
