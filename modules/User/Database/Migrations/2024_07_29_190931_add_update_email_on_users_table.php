<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\User\Models\User;

return new class extends Migration
{
    private string $user_table;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->user_table = (new User)->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table($this->user_table, function (Blueprint $table) {
            $table->boolean('update_email')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table($this->user_table, function (Blueprint $table) {
            $table->dropColumn('update_email');
        });
    }
};
