<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCommunitiesTable extends Migration
{
    public function up()
    {
        Schema::create('communities', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('city', 50);
            $table->string('district', 50);
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('build_year')->nullable();
            $table->string('developer')->nullable();
            $table->string('property_company')->nullable();
            $table->decimal('green_rate', 5, 2)->default(0);
            $table->string('parking_ratio')->nullable();
            $table->integer('total_buildings')->default(0);
            $table->integer('total_houses')->default(0);
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('gallery')->nullable();
            $table->integer('avg_price')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['city', 'district']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('communities');
    }
}
