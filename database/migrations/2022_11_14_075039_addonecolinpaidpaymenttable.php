<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Addonecolinpaidpaymenttable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paid_payments', function (Blueprint $table) {
            $table->biginteger('invoice_id')->unsigned()->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('paid_payments', function (Blueprint $table) {
            $table->biginteger('invoice_id')->unsigned()->nullable(); 
        });
    }
}
