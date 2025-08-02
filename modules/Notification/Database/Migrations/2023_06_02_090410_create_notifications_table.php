<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Notification\Enums\NotificationType;
use Modules\Notification\Models\Notification;
use Modules\User\Models\User;

return new class extends Migration
{
    /**
     * Table name of notifications.
     */
    private string $notifications;

    /**
     * Table name of users.
     */
    private string $users;

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->notifications = (new Notification)->getTable();
        $this->users = (new User)->getTable();
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->notifications, function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(User::class)
                ->nullable()
                ->index()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title');
            $table->string('content');
            $table->string('type')->default(NotificationType::General->value);
            $table->timestamps();
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->notifications);
    }
};
