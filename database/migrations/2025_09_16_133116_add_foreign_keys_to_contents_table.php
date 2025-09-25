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
        Schema::table('contents', function (Blueprint $table) {
            $table->foreign('company_id', 'fk_contents_companies')
                  ->references('id')
                  ->on('companies')
                  ->onDelete('cascade');

            $table->foreign('created_by', 'fk_contents_created_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');

            $table->foreign('updated_by', 'fk_contents_updated_by')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');

            $table->foreign('department_id', 'fk_contents_departments')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');

            $table->foreign('subdepartment_id', 'fk_contents_subdepartments')
                  ->references('id')
                  ->on('subdepartments')
                  ->onDelete('set null');

            $table->foreign('work_id', 'fk_contents_works')
                  ->references('id')
                  ->on('works')
                  ->onDelete('set null');

            $table->foreign('equipement_id', 'fk_contents_equipements')
                  ->references('id')
                  ->on('equipements')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contents', function (Blueprint $table) {
            $table->dropForeign('fk_contents_companies');
            $table->dropForeign('fk_contents_created_by');
            $table->dropForeign('fk_contents_updated_by');
            $table->dropForeign('fk_contents_departments');
            $table->dropForeign('fk_contents_subdepartments');
            $table->dropForeign('fk_contents_works');
            $table->dropForeign('fk_contents_equipements');
        });
    }
};
