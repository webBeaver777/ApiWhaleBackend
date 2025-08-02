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
        Schema::create('video_testimonials', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('creator_id')->index('video_testimonials_creator_id_foreign');
            $table->string('person_name');
            $table->integer('rating')->default(0);
            $table->string('video_link');
            $table->string('image_desktop');
            $table->string('image_mobile');
            $table->boolean('priority')->default(false);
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
        Schema::dropIfExists('video_testimonials');
    }
};
