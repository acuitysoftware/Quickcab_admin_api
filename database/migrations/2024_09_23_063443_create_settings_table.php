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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('email')->nullable();
            $table->string('email_2')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_2')->nullable();
            $table->string('contact_for_sms')->nullable();
            $table->text('company_name')->nullable();
            $table->text('header_text')->nullable();
            $table->text('footer_text')->nullable();
            $table->text('address')->nullable();
            $table->text('about_text')->nullable();
            $table->text('map')->nullable();
            $table->text('opening_hours')->nullable();
            $table->text('google_api_key')->nullable();
            $table->text('site_title')->nullable();
            $table->text('site_link')->nullable();
            $table->text('copy_right_text')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('user_app_version')->nullable();
            $table->string('driver_app_version')->nullable();
            $table->float('maximum_distance', 10,2)->nullable();
            $table->float('waiting_time_cost', 10,2)->nullable();
            $table->float('first_trip_discount', 10,2)->nullable();
            $table->float('return_trip_discount', 10,2)->nullable();
            $table->float('promotional_discount', 10,2)->nullable();
            $table->float('commission_percentage', 10,2)->nullable();
            $table->string('google_recaptcha_key')->nullable();
            $table->string('google_recaptcha_secret')->nullable();
            $table->float('buffer_time', 10,2)->nullable();
            $table->boolean('is_sms_enabled')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
