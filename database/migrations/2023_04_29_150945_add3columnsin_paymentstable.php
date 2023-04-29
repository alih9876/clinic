<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add3columnsinPaymentstable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gst_tax')->nullable();
            $table->string('gst_price')->nullable();
            $table->string('latest_minus_gst')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('gst_tax')->nullable();
            $table->string('gst_price')->nullable();
            $table->string('latest_minus_gst')->nullable();
        });
    }
}
