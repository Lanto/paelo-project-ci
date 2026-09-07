<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'tools',
        'permits',
        'vehicles',
        'parkings',
        'risks',
        'control_ways',
        'rules',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->integer('company_id')->nullable()->after('id');
            });
        }

        foreach ($this->tables as $tableName) {
            DB::table($tableName)->whereNull('company_id')->update(['company_id' => 1]);
        }

        foreach ($this->tables as $tableName) {
            DB::statement("ALTER TABLE `{$tableName}` MODIFY `company_id` INT NOT NULL");

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->foreign('company_id', "fk_{$tableName}_company")
                    ->references('id')
                    ->on('companies')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $table->dropForeign("fk_{$tableName}_company");
                $table->dropColumn('company_id');
            });
        }
    }
};
