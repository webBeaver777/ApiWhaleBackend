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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('from')->index('from');
            $table->string('to')->nullable()->index('to');
            $table->enum('type', ['simpleBuy', 'newSlot', 'upgrade', 'registration'])->index('type');
            $table->string('transaction_hash');
            $table->double('price')->nullable();
            $table->integer('lvl')->nullable();
            $table->timestamps();

            $table->index(['from'], 'transactions_from_foreign');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
