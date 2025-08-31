<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('city_route_landmark', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_route_id')->constrained()->onDelete('cascade');
            $table->foreignId('landmark_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('city_route_landmark');
    }
};
