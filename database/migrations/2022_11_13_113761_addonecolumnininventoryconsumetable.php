<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Addonecolumnininventoryconsumetable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_consumes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('quantity');
            $table->string('price');
            $table->bigInteger('inventory_id')->unsigned()->nullable();
            // $table->foreign('inventory_id')->references('id')->on('hopital_inventories')->onDelete('cascade');
            $table->bigInteger('invoice_id')->unsigned()->nullable();
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->bigInteger('patient_id')->unsigned()->nullable();
            
            $table->timestamps();
        });
        
        Schema::table('inventory_consumes', function (Blueprint $table) {
            $table->double('total')->nullable();  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_consumes', function (Blueprint $table) {
            $table->double('total')->nullable();  
        });
    }
}
