<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Add2morecolumnsininventorytable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hospital_inventories', function (Blueprint $table) { 
            $table->string('quantity_consumed')->nullable();  
            $table->string('quantity_available')->nullable();  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hospital_inventories', function (Blueprint $table) {
            $table->string('quantity_consumed')->nullable();  
            $table->string('quantity_available')->nullable();  
        });
    }
}
