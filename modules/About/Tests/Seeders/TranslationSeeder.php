<?php

namespace Modules\About\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Translation\Models\Translation;

class TranslationSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Translation::insert([
            [
                'translatable_type' => 'about',
                'field' => 'title',
                'translatable_id' => 1,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'title',
                'translatable_id' => 1,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'content',
                'translatable_id' => 1,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'content',
                'translatable_id' => 1,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'title',
                'translatable_id' => 2,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'title',
                'translatable_id' => 2,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'content',
                'translatable_id' => 2,
                'language' => 'en',
                'text' => 'English text',
            ],
            [
                'translatable_type' => 'about',
                'field' => 'content',
                'translatable_id' => 2,
                'language' => 'ru',
                'text' => 'Russian text',
            ],
        ]);
    }
}
