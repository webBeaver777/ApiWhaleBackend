<?php

declare(strict_types=1);

namespace Modules\Faq\Tests\FaqController;

use Modules\Faq\Tests\FaqBase;

class IndexTest extends FaqBase
{
    public function setUp(): void
    {
        parent::setUp();
    }

    public function test_index_returns_correct_structure(): void
    {
        $response = $this->getJson('/api/v1/faq');
        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'section',           // Английский текст на верхнем уровне
                        'translations' => [   // Остальные переводы
                            'ru' => [
                                'section'
                            ]
                        ],
                        'items' => [
                            '*' => [
                                'id',
                                'translations' => [
                                    'en' => [
                                        'question',
                                        'answer'
                                    ],
                                    'ru' => [
                                        'question',
                                        'answer'
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]);
    }

    public function test_index_returns_correct_data(): void
    {
        $response = $this->getJson('/api/v1/faq');
        $response->assertOk();
        $data = $response->json('data.0');
// Берем первую секцию

        // Проверяем основные поля
        $this->assertIsInt($data['id']);
        $this->assertEquals('General Questions', $data['section']);
// Проверяем переводы
        $this->assertEquals('Общие вопросы', $data['translations']['ru']['section']);
// Проверяем первый элемент FAQ
        $firstItem = $data['items'][0];
        $this->assertIsInt($firstItem['id']);
// Проверяем переводы элемента
        $this->assertEquals('What is this service?', $firstItem['translations']['en']['question']);
        $this->assertEquals('This is a FAQ service', $firstItem['translations']['en']['answer']);
        $this->assertEquals('Что это за сервис?', $firstItem['translations']['ru']['question']);
        $this->assertEquals('Это сервис FAQ', $firstItem['translations']['ru']['answer']);
    }

    public function tearDown(): void
    {
        parent::tearDown();
    }
}
