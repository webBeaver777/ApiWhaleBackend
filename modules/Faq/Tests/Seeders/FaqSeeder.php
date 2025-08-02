<?php

declare(strict_types=1);

namespace Modules\Faq\Tests\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Modules\Faq\Models\FaqItem;
use Modules\Faq\Models\FaqSection;
use Modules\Translation\Models\Translation;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Проверяем, существует ли колонка section
        $hasSection = Schema::hasColumn('faq_sections', 'section');

        // Создаем две тестовые секции
        $sections = [
            [
                'translations' => [
                    'en' => 'General Questions',
                    'ru' => 'Общие вопросы'
                ],
                'items' => [
                    [
                        'sort_order' => 1,
                        'translations' => [
                            'en' => [
                                'question' => 'What is this service?',
                                'answer' => 'This is a FAQ service'
                            ],
                            'ru' => [
                                'question' => 'Что это за сервис?',
                                'answer' => 'Это сервис FAQ'
                            ]
                        ]
                    ],
                    [
                        'sort_order' => 2,
                        'translations' => [
                            'en' => [
                                'question' => 'How to use it?',
                                'answer' => 'Just read the questions and answers'
                            ],
                            'ru' => [
                                'question' => 'Как им пользоваться?',
                                'answer' => 'Просто читайте вопросы и ответы'
                            ]
                        ]
                    ]
                ]
            ],
            [
                'translations' => [
                    'en' => 'Technical Support',
                    'ru' => 'Техническая поддержка'
                ],
                'items' => [
                    [
                        'sort_order' => 1,
                        'translations' => [
                            'en' => [
                                'question' => 'How to contact support?',
                                'answer' => 'Use our contact form'
                            ],
                            'ru' => [
                                'question' => 'Как связаться с поддержкой?',
                                'answer' => 'Используйте форму обратной связи'
                            ]
                        ]
                    ]
                ]
            ]
        ];

        foreach ($sections as $sectionData) {
            // Создаем секцию с учетом наличия колонки section
            if ($hasSection) {
                $section = FaqSection::create([
                    'section' => $sectionData['translations']['en']  // используем английский перевод как значение по умолчанию
                ]);
            } else {
                $section = FaqSection::create();
            }

            // Создаем переводы для секции
            foreach ($sectionData['translations'] as $lang => $text) {
                Translation::create([
                    'translatable_type' => 'faq_section',
                    'translatable_id' => $section->id,
                    'language' => $lang,
                    'field' => 'section',
                    'text' => $text
                ]);
            }

            // Создаем элементы FAQ для секции
            foreach ($sectionData['items'] as $itemData) {
                $item = FaqItem::create([
                    'section_id' => $section->id,
                    'sort_order' => $itemData['sort_order']
                ]);

                // Создаем переводы для вопроса и ответа
                foreach ($itemData['translations'] as $lang => $texts) {
                    Translation::create([
                        'translatable_type' => 'faq_item',
                        'translatable_id' => $item->id,
                        'language' => $lang,
                        'field' => 'question',
                        'text' => $texts['question']
                    ]);

                    Translation::create([
                        'translatable_type' => 'faq_item',
                        'translatable_id' => $item->id,
                        'language' => $lang,
                        'field' => 'answer',
                        'text' => $texts['answer']
                    ]);
                }
            }
        }
    }
}
