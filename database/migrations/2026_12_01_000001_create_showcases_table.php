<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShowcasesTable extends Migration
{
    /**
     * 开源案例广场：展示基于本模板部署/改造的站点案例（借鉴 GVA 开源生态思路）。
     */
    public function up()
    {
        Schema::create('showcases', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title', 100)->comment('案例名称');
            $table->string('author', 50)->comment('作者/团队');
            $table->string('url')->nullable()->comment('案例站点地址');
            $table->string('github')->nullable()->comment('案例开源仓库地址');
            $table->string('cover', 255)->nullable()->comment('封面截图');
            $table->string('logo', 255)->nullable()->comment('Logo 图标');
            $table->string('industry', 30)->default('房产')->comment('所属行业');
            $table->text('description')->comment('案例简介');
            $table->text('highlights')->nullable()->comment('改造亮点（JSON 数组）');
            $table->boolean('is_official')->default(false)->comment('是否官方示例');
            $table->boolean('is_featured')->default(false)->comment('是否精选展示');
            $table->unsignedTinyInteger('sort')->default(0)->comment('排序（越大越靠前）');
            $table->string('status', 20)->default('published')->comment('状态：pending/published/rejected');
            $table->timestamps();
            $table->index(['status', 'sort']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('showcases');
    }
}
