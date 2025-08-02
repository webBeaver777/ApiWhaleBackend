<?php

declare(strict_types=1);

namespace Modules\Ticket\Models;

use DateTime;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title_en
 * @property string $title_ru
 * @property string $title_ch
 * @property DateTime $created_at
 * @property DateTime $updated_at
 */
class TicketStatus extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'statuses';

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
