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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->bigInteger('driver_id')->unsigned();
            $table->bigInteger('car_model_id')->unsigned();
            $table->foreign('driver_id')->references('id')->on('users')->onDelete('cascade');
            $table->tinyInteger('trip_type')->default(1)->comment("1=>One Way,2=>Round");
            $table->string('ride_id')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_phone')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('first_trip_end_time')->nullable();
            $table->time('round_trip_start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->text('pickup_location')->nullable();
            $table->string('pickup_latitude')->nullable();
            $table->string('pickup_longitude')->nullable();
            $table->text('drop_location')->nullable();
            $table->string('drop_latitude')->nullable();
            $table->string('drop_longitude')->nullable();
            $table->text('round_trip_pickup_location')->nullable();
            $table->string('round_trip_pickup_latitude')->nullable();
            $table->string('round_trip_pickup_longitude')->nullable();
            $table->text('round_trip_drop_location')->nullable();
            $table->string('round_trip_drop_latitude')->nullable();
            $table->string('round_trip_drop_longitude')->nullable();
            $table->string('car_type')->nullable();
            $table->string('car_model')->nullable();
            $table->string('car_image')->nullable();
            $table->float('base_price', 10,2)->nullable();
            $table->float('rate_per_km', 10,2)->nullable();
            $table->float('round_trip_base_price', 10,2)->nullable();
            $table->float('round_trip_rate_per_km', 10,2)->nullable();
            $table->float('total_amount', 10,2)->nullable();
            $table->float('round_trip_total_amount', 10,2)->nullable();
            $table->float('buffer_time', 10,2)->nullable();
            $table->float('waiting_time', 10,2)->nullable();
            $table->float('waiting_time_charge_per_minute', 10,2)->nullable();
            $table->float('chargeable_waiting_time', 10,2)->nullable();
            $table->float('waiting_time_charge', 10,2)->nullable();
            $table->float('travel_time', 10,2)->nullable();
            $table->float('round_trip_travel_time', 10,2)->nullable();
            $table->float('discount', 10,2)->nullable();
            $table->float('discount_amount', 10,2)->nullable();
            $table->float('commission_percentage', 10,2)->nullable();
            $table->float('commission_amount', 10,2)->nullable();
            $table->float('driver_commission', 10,2)->nullable();
            $table->float('distance', 10,2)->nullable();
            $table->float('round_trip_distance', 10,2)->nullable();
            $table->float('total', 10,2)->nullable();
            $table->string('total_distance')->nullable();
            $table->string('round_trip_total_distance')->nullable();
            $table->string('trip_time')->nullable();
            $table->string('otp')->nullable();
            $table->boolean('payment_status')->default(0)->comment("0=>Unpaid,1=>Paid");
            $table->tinyInteger('payment_mode')->nullable()->comment("1=>Online,2=>Cash");
            $table->tinyInteger('status')->default(1)->comment("1=>Trip Request,2=>Accepted,3=>On Trip,4=>Completed,5=>Cancelled By User,6=>Cancelled By Driver");
            $table->tinyInteger('round_trip_status')->nullable()->comment("1=>Complete First Trip,2=>Start Round Trip,3=>End Round Trip");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
