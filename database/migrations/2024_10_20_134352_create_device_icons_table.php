<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('device_icons', function (Blueprint $table) {
            $table->id();
            $table->text('icon')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_en')->nullable();
            $table->integer('company')->index('fk_device_icons_company');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_icons');
    }
};
