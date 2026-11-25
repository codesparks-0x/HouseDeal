<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateViewingsTable extends Migration
{
    public function up()
    {
        Schema::create('viewings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('house_id')->unsigned()->index();
            $table->integer('user_id')->unsigned()->index();
            $table->integer('agent_id')->unsigned()->nullable()->index();
            $table->timestamp('appointment_time');
            $table->string('status', 20)->default('pending');
            $table->string('name');
            $table->string('phone');
            $table->text('remark')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('house_id')->references('id')->on('houses')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('agent_id')->references('id')->on('agents')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('viewings');
    }
}
