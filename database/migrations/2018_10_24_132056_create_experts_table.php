<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExpertsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('experts')) {
            Schema::create('experts', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('mobile');
                $table->longtext('bio')->nullable();
                $table->integer('experience')->nullable();
                $table->string('license')->nullable();
                $table->string('photo')->nullable();
                $table->integer('status')->default('0');
                $table->string('email')->unique();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('experts');
    }
}
