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
        Schema::table('azure_connections', function (Blueprint $table) {
            // Si true, la création d'utilisateur vérifie l'unicité globale des e-mails
            $table->boolean('enforce_email_uniqueness')->default(false)->after('enabled');

            // Si true, le statut de l'utilisateur créé est forcé à 1 (actif)
            $table->boolean('force_status_active')->default(false)->after('enforce_email_uniqueness');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('azure_connections', function (Blueprint $table) {
            $table->dropColumn(['enforce_email_uniqueness', 'force_status_active']);
        });
    }
};
