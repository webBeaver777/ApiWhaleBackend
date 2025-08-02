<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Models\User;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('level_reactivations', function (Blueprint $table) {
            $table->id();

            $table->bigInteger('user_id')->unsigned()->unique();
            $table->boolean('reactivated')->default(false);

            $table->timestamps();

            $table->foreign('user_id')->references('id')
                ->on((new User)->getTable())
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('level_reactivations');
    }
};
