<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Addonecolumnininventorytable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hospital_inventories', function (Blueprint $table) {
            $table->biginteger('uom_id')->unsigned()->nullable();  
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
            $table->biginteger('uom_id')->unsigned()->nullable();   
        });
    }
}
