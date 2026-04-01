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
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('car_category_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('car_model_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('color_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('registration_no')->nullable();
            $table->date('registration_date')->nullable();
            $table->date('manufacturing_date')->nullable();
            $table->integer('fuel_type')->nullable()->comment("1=>Petrol,2=>Diesel,3=>EV");
            $table->string('certificate_front_image')->nullable();
            $table->string('certificate_back_image')->nullable();
            $table->date('date')->nullable();
            $table->boolean('active')->default(true);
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
