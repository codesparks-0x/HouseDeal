<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommunityFacilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('community_facilities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('community_id')->unsigned()->index();
            $table->string('type', 20);
            $table->string('name');
            $table->integer('distance')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();

            $table->foreign('community_id')->references('id')->on('communities')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('community_facilities');
    }
}
