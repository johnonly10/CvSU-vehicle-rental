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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('model');
            $table->string('engine');
            $table->decimal('price_per_day', 8, 2);
            $table->string('image')->nullable();
            $table->enum('vehicle_type', ['cars', 'motor', 'van'])->default('cars');
            $table->integer('seater'); 
            $table->string('license_number', 255)->unique(); 
            $table->integer('quantity')->default(1)->unsigned();

            $table->string('status')->default('available');
            $table->integer('reduce')->nullable();
            $table->integer('stars')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
