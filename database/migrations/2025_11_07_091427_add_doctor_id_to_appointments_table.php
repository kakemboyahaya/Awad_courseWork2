<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDoctorIdToAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
        // Make doctor_id nullable in case you have existing appointments without a doctor
        $table->unsignedBigInteger('doctor_id')->nullable()->change();
        
        // Add foreign key only if it doesn't exist yet
        $sm = Schema::getConnection()->getDoctrineSchemaManager();
        $indexes = $sm->listTableForeignKeys('appointments');
        $exists = false;
        foreach ($indexes as $index) {
            if ($index->getLocalColumns()[0] === 'doctor_id') {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('cascade');
        }
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            //
             $table->dropForeign(['doctor_id']);
        $table->dropColumn('doctor_id');
        });
    }
}
