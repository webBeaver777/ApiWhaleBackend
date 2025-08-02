<?php

declare(strict_types=1);

namespace Modules\Variable\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Modules\Variable\Database\Factories\VariableFactory;
use Modules\Variable\EloquentBuilders\VariableEloquentBuilder;

/**
 * @property int $id
 * @property string $key
 * @property string|null $value
 * @property DateTime $created_at
 * @property DateTime $updated_at
 *
 * @method static VariableEloquentBuilder query()
 */
class Variable extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = ['key', 'value'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Create a new factory instance for the variable.
     */
    protected static function newFactory(): VariableFactory
    {
        return VariableFactory::new();
    }

    /**
     * Create a new Eloquent query builder for the model.
     *
     * @param  $query  Builder
     */
    public function newEloquentBuilder($query): VariableEloquentBuilder
    {
        return new VariableEloquentBuilder($query);
    }
}
