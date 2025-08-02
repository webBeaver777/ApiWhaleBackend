<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Notification\Models\Notification;

return new class extends Migration
{
    /**
     * Table name.
     */
    private string $table;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->table = (new Notification)->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table($this->table, function (Blueprint $table) {
            $table->boolean('is_visible')->index()->default(false)->after('type');
        });

        DB::table($this->table)->update(['is_visible' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table($this->table, function (Blueprint $table) {
            $table->dropColumn('is_visible');
        });
    }
};
