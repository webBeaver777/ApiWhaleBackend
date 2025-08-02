<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Post\Models\Post;
use Modules\Post\Models\PostLike;

return new class extends Migration
{
    /**
     * Table name.
     */
    private string $table;

    private string $post_table;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->post_table = (new Post)->getTable();
        $this->table = (new PostLike)->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->table, function (Blueprint $table) {
            $table->id();
            $table->bigInteger('post_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();

            $table->index(['post_id', 'user_id'], 'post_user_index');
        });

        Schema::disableForeignKeyConstraints();

        Schema::table($this->table, function (Blueprint $table) {
            $table->foreign('post_id')->references('id')
                ->on($this->post_table)
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->table);
    }
};
