<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->string('execution_compliant')->nullable();
            $table->string('execution_methods_safe')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->dropColumn([
                'execution_compliant',
                'execution_methods_safe',
            ]);
        });
    }
};
