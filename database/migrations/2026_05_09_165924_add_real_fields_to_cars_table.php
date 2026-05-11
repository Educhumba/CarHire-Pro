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
        Schema::table('cars', function (Blueprint $table) {

            $table->string('plate_number')->unique()->after('id');
            $table->string('chassis_number')->nullable();
            $table->integer('mileage')->default(0);

            $table->string('transmission')->default('automatic'); // automatic/manual
            $table->string('fuel_type')->default('petrol'); // petrol/diesel/hybrid

            $table->string('location')->nullable(); // Nairobi, Nakuru etc

            $table->string('image_url')->nullable(); // Cloudinary URL

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            //
        });
    }
};
