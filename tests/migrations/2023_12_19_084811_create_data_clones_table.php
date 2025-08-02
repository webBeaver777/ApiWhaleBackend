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
        Schema::create('data_clones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index('data_clones_user_id_foreign');
            $table->text('balance');
            $table->text('parentLastActiveLvl');
            $table->text('classicMatrixUser');
            $table->text('nftLevels');
            $table->text('uvLevel');
            $table->text('childs');
            $table->text('walletCoins');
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
        Schema::dropIfExists('data_clones');
    }
};
