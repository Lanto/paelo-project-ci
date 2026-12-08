<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('forbidden_routes')) {
            Schema::create('forbidden_routes', function (Blueprint $table) {
                $table->id();
                $table->string('route_name'); // ex: users.index
                $table->unsignedBigInteger('role_id'); // ex: 4, 5, etc.
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('forbidden_routes');
    }
};
