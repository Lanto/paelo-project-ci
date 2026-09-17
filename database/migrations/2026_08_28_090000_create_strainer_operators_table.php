<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table globale (non multi-tenant) de traçabilité nominative des opérateurs
     * IT partageant le compte technique "strainer1".
     *
     * IMPORTANT : cette table ne dépend PAS de company_id — c'est volontaire.
     */
    public function up(): void
    {
        Schema::create('strainer_operators', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // nom réel de la personne, obligatoire
            $table->string('email')->unique(); // email individuel, obligatoire et unique
            $table->string('code_hash')->nullable(); // code haché (jamais en clair)
            $table->timestamp('code_expires_at')->nullable(); // expiration du code temporaire
            $table->boolean('must_change_code')->default(true); // changement obligatoire à la 1re connexion
            $table->boolean('is_active')->default(true); // opérateur actif ou non
            $table->boolean('is_admin')->default(false); // opérateur autorisé à administrer les opérateurs
            $table->unsignedTinyInteger('failed_attempts')->default(0); // tentatives échouées
            $table->timestamp('locked_until')->nullable(); // verrouillage temporaire
            $table->timestamp('last_authenticated_at')->nullable(); // dernière identification réussie
            $table->timestamps();

            // Index demandés
            $table->index('email');
            $table->index('is_active');
            $table->index('is_admin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('strainer_operators');
    }
};
