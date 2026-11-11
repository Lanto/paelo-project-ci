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
            $table->string('exchanges')->nullable();
            $table->text('exchanges_comment')->nullable();
            $table->foreignId('rule_id')->nullable()->constrained('rules')->nullOnDelete();
            $table->string('plan_on_site')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('work_cards', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rule_id');
            $table->dropColumn([
                'exchanges',
                'exchanges_comment',
                'plan_on_site',
            ]);
        });
    }
};
