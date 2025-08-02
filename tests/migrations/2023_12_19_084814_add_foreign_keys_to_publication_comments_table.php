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
        Schema::table('publication_comments', function (Blueprint $table) {
            $table->foreign(['publication_id'])->references(['id'])->on('publications')->onUpdate('NO ACTION')->onDelete('CASCADE');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onUpdate('NO ACTION')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('publication_comments', function (Blueprint $table) {
            $table->dropForeign('publication_comments_publication_id_foreign');
            $table->dropForeign('publication_comments_user_id_foreign');
        });
    }
};
