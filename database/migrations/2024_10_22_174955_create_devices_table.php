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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('device_id');
            $table->integer('icon')->nullable()->index('fk_device_icons');
            $table->integer('energy')->nullable()->index('fk_energy');
            $table->integer('position')->nullable()->index('fk_positions');
            $table->text('description')->nullable();
            $table->string('emplacement');
            $table->integer('instruction')->nullable()->index('fk_instructions');
            $table->string('image')->nullable();
            $table->boolean('need_lockpad')->default(false);
            $table->integer('mechanism')->nullable()->index('fk_mechanisms');
            $table->integer('position_decad')->nullable()->index('fk_positions_decad');
            $table->integer('company')->index('fk_devices_company');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
