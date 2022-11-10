<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidToPaidPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('paid_payments', function (Blueprint $table) {
            $table->integer('paid');
            $table->integer('unpaid');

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
            $table->dropColumn('paid');
            $table->dropColumn('unpaid');
        });
    }
}
