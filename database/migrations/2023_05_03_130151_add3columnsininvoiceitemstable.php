<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add3columnsininvoiceitemstable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->string('card_tax')->nullable();
            $table->string('card_tax_payment')->nullable();
            $table->string('total_plus_card')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->string('card_tax')->nullable();
            $table->string('card_tax_payment')->nullable();
            $table->string('total_plus_card')->nullable();
        });
    }
}
