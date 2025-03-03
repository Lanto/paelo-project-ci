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
        Schema::table('lockouts_devices', function (Blueprint $table) {
            // Suppression des clés étrangères
            // $table->dropForeign(['lockout_id']);
            // $table->dropForeign(['device_id']);
            // $table->dropForeign(['position_operation_id']);
            // $table->dropForeign(['position_cad_id']);
            // $table->dropForeign(['instruction_id']);
            // $table->dropForeign(['mechanism_id']);
            // $table->dropForeign(['note_id']);
        });
        Schema::dropIfExists('lockouts_devices');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('lockouts_devices', function (Blueprint $table) {
            $table->id();
            $table->integer('lockout_id')->index('fk_lockouts_devices_lockouts');
            $table->integer('device_id')->index('fk_lockouts_devices_devices')->nullable();

            $table->integer('position_operation_id')->index('fk_lockouts_devices_position_operations')->nullable();
            $table->integer('position_cad_id')->index('fk_lockouts_devices_position_cad')->nullable();
            $table->integer('instruction_id')->index('fk_lockouts_devices_instructions')->nullable();
            $table->integer('mechanism_id')->index('fk_lockouts_devices_mechanisms')->nullable();
            $table->integer('note_id')->index('fk_lockouts_devices_notes')->nullable();
            $table->integer('order')->default(1);
            $table->timestamps();

            $table->foreign('lockout_id')->references('id')->on('lockouts')->onDelete('cascade');
            $table->foreign('device_id')->references('id')->on('devices')->onDelete('cascade');
            $table->foreign('position_operation_id')->references('id')->on('positions')->onDelete('cascade');
            $table->foreign('position_cad_id')->references('id')->on('positions')->onDelete('cascade');
            $table->foreign('instruction_id')->references('id')->on('instructions')->onDelete('cascade');
            $table->foreign('mechanism_id')->references('id')->on('mechanisms')->onDelete('cascade');
            $table->foreign('note_id')->references('id')->on('notes')->onDelete('cascade');
        });
    }
};
