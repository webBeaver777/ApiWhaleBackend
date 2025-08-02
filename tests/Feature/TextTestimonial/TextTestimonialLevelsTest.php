<?php

namespace Tests\Feature\TextTestimonial;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TextTestimonialLevelsTest extends TestCase
{
    use DatabaseTruncation;
    use TextTestimonialTrait;

    private mixed $user1;

    private mixed $user2;

    private mixed $user3;

    private mixed $user4;

    private mixed $user5;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->user1 = 401;
        $this->user2 = 402;
        $this->user3 = 403;
        $this->user4 = 404;
        $this->user5 = 405;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function test_text_testimonial(): void
    {
        // no level
        $this->assertNull($this->getUserLevels($this->user1));

        // 1-st level
        // create textTestimonial
        $this->createTextTestimonial($this->user1);

        $user_levels_1 = $this->getUserLevels($this->user1);
        $this->assertEquals(1, $user_levels_1['testimonials']['active_testimonials']);
    }
}
