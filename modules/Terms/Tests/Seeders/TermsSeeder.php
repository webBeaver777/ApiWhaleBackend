<?php

namespace Modules\Terms\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Terms\Models\Terms;
use Modules\Translation\Models\Translation;

class TermsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        Terms::insert([
            [
                'title' => '',
                'content' => '',
            ],
        ]);
        $terms = Terms::first();
        Translation::insert([
            [
                'translatable_type' => 'terms',
                'field' => 'title',
                'translatable_id' => $terms->id,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'terms',
                'field' => 'title',
                'translatable_id' => $terms->id,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
            [
                'translatable_type' => 'terms',
                'field' => 'content',
                'translatable_id' => $terms->id,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'terms',
                'field' => 'content',
                'translatable_id' => $terms->id,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
        ]);
    }
}
