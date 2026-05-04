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
        Schema::create('azure_email_domains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('email_domain')->comment('e.g., paelo.ca, nsc-fd.com');
            $table->timestamps();

            // Constraints
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->unique('email_domain'); // Each domain maps to exactly one company
            $table->index('company_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('azure_email_domains');
    }
};
