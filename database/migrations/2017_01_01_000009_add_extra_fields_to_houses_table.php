<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddExtraFieldsToHousesTable extends Migration
{
    public function up()
    {
        Schema::table('houses', function (Blueprint $table) {
            $table->integer('community_id')->unsigned()->nullable()->index()->after('user_id');
            $table->decimal('latitude', 10, 7)->nullable()->after('address');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->text('tags')->nullable()->after('is_featured');
            $table->integer('view_count')->default(0)->after('tags');
        });
    }

    public function down()
    {
        Schema::table('houses', function (Blueprint $table) {
            $table->dropColumn(['community_id', 'latitude', 'longitude', 'tags', 'view_count']);
        });
    }
}
