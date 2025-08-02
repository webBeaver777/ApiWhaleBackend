<?php

declare(strict_types=1);

namespace Modules\Translation\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Translation\Database\Factories\TranslationFactory;

/**
 * @property int $id
 * @property int $translatable_id
 * @property string $translatable_type
 * @property string $field
 * @property string $language
 * @property string $text
 * @property string $img
 *
 * @method static TranslationFactory factory()
 */
class Translation extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'translatable_id',
        'translatable_type',
        'field',
        'language',
        'text',
        'img',
    ];

    /**
     * Create a new factory instance for the variable.
     */
    protected static function newFactory(): TranslationFactory
    {
        return TranslationFactory::new();
    }

    public function img(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?string => $value ? config('filesystems.disks.do.url')."/$value" : null,
        );
    }
}
