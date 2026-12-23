<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServiceUserTable extends Migration{

    public function up(){

        Schema::create('service_user', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('service_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('service_user');

    }
}
