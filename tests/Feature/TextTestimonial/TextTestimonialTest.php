<?php

namespace Tests\Feature\TextTestimonial;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TextTestimonialTest extends TestCase
{
    use DatabaseTruncation;
    use TextTestimonialTrait;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->user1 = 401;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function test_active_testimonials_create(): void
    {
        // $this->markTestSkipped('PHPUnit will skip this test method');

        // create TextTestimonial
        $this->createTextTestimonial($this->user1);

        $user_active_testimonials = $this->getUserActions($this->user1);
        $this->assertEquals(1, $user_active_testimonials['testimonials']['active_testimonials']);
    }
}
