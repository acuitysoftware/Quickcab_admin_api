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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('phone')->nullable();
            $table->string('image')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('otp')->nullable();
            $table->text('device_token')->nullable();
            $table->tinyInteger('is_verified')->default(0)->comment('1: Verified, 0: Not verified');
            $table->tinyInteger('active')->default(1)->comment('1: Active, 0: Inactive');
            $table->tinyInteger('is_signup_completed')->default(0)->comment('1: Registered, 0: Not Registered');
            $table->tinyInteger('login_status')->default(0)->comment('1: Online, 0: Offline');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->date('joining_date')->nullable();
            $table->tinyInteger('is_deleted')->default(0)->comment('1: Deleted, 0: Not Deleted');
            $table->tinyInteger('is_ongoing_trip')->default(0)->comment('1: Yes, 0: No');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
