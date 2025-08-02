<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->text('content')->nullable();
            $table->unsignedBigInteger('creator_id')->index('publications_creator_id_foreign');
            $table->timestamps();
            $table->unsignedBigInteger('like_count')->default(0);
            $table->unsignedBigInteger('image_id')->nullable()->index('publications_image_id_foreign');
            $table->integer('view_count')->default(0);
            $table->bigInteger('rating')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('publications');
    }
};
