<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreRegistersTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('pre_registers', function (Blueprint $table) {
			$table->increments('id');
			$table->string('name')->nullable();
			$table->string('contact')->nullable();
			$table->string('email')->nullable();
			$table->string('pref_country')->nullable();
			$table->string('file')->nullable();
			$table->long('message')->nullable();
			$table->boolean('status')->default(1);
			$table->string('user_ip')->nullable();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::dropIfExists('pre_registers');
	}
}
