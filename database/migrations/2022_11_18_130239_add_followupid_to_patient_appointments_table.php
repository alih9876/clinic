<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFollowupidToPatientAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('patient_appointments', function (Blueprint $table) {
            $table->bigInteger('followup_id')->unsigned()->nullable();
            $table->foreign('followup_id')->references('id')->on('patient_appointments')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('patient_appointments', function (Blueprint $table) {
            $table->bigInteger('followup_id')->unsigned()->nullable();
            $table->foreign('followup_id')->references('id')->on('patient_appointments')->onDelete('cascade');
            
        });
    }
}
