<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Réinitialise le mot de passe de TOUS les comptes techniques "strainer1"
 * (un par compagnie) vers une valeur unique et sécurisée.
 *
 * Le mot de passe est haché avec le hasher de l'application (bcrypt),
 * jamais stocké en clair.
 */
return new class extends Migration
{
    /**
     * Nouveau mot de passe appliqué à tous les comptes strainer1.
     */
    private string $newPassword = '4CydL8$zcJjgtTeM75@5G5L3';

    public function up(): void
    {
        DB::table('users')
            ->where('username', 'strainer1')
            ->update([
                'password' => Hash::make($this->newPassword),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Impossible de restaurer les anciens mots de passe hachés.
        // Aucune action de rollback.
    }
};
