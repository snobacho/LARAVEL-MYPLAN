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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();

            // მხოლოდ მძღოლისთვის საჭირო ველები
            $table->string('license_photo')->nullable(); // მართვის მოწმობის ფოტო
            $table->string('car_model')->nullable();     // მანქანის მოდელი
            $table->string('car_year')->nullable();      // მანქანის წელი
            $table->string('car_photo')->nullable();     // მანქანის ფოტო (ან JSON, თუ ბევრია)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'phone',
                'license_photo',
                'car_model',
                'car_year',
                'car_photo',
            ]);
            
        });
    }
};
