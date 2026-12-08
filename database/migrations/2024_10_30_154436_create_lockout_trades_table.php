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
        Schema::create('lockouts_trades', function (Blueprint $table) {
            $table->id();
            $table->integer('order')->default(1);
            $table->integer('lockout_id')->index('fk_lockouts_trades_lockouts');
            $table->integer('trade_id')->index('fk_lockouts_trades_trades');
            $table->timestamps();

            $table->foreign('lockout_id')->references('id')->on('lockouts')->onDelete('cascade');
            $table->foreign('trade_id')->references('id')->on('trades')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockouts_trades');
    }
};
