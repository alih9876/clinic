<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaidPayments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('paid_payments', function (Blueprint $table) {
            $table->id();
            $table->text('doctor_id');
            $table->text('user_id');
            $table->unsignedBigInteger('appointment_id');
            // $table->date('appointment_date');
          
            $table->integer('payment');
            $table->string('collected_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('paid_payments');
    }
}
