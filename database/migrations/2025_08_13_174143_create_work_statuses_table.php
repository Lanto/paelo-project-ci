<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('work_statuses')) {
            Schema::create('work_statuses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->unsignedBigInteger('company_id');
                $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('work_statuses');
    }
};
