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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->integer('views')->default(0);
            $table->tinyInteger('is_favorite')->default(0)->index();
            $table->string('name')->index('name');
            $table->string('img');
            $table->text('body');
            $table->timestamps();
            $table->string('name_ru');
            $table->text('body_ru');
            $table->string('img_ru')->nullable();
            $table->date('date_event')->nullable();
            $table->boolean('is_archive')->default(0);
            $table->enum('type', ['news', 'events']);
            $table->dateTime('publication_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
