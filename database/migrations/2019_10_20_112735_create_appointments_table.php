<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAppointmentsTable extends Migration{

    public function up(){

        Schema::create('appointments', function (Blueprint $table) {
            $table->increments('id');
            $table->string('appointment_number')->nullable();
            $table->string('full_name');
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->string('preferred_country')->nullable();
            $table->integer('service_id')->unsigned()->nullable();
            $table->integer('office_id')->unsigned()->nullable();
            $table->integer('counsellor_id')->unsigned()->nullable();
            $table->text('message')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('appointments');

    }
}
