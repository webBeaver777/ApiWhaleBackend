<?php

namespace Modules\TextTestimonial\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\TextTestimonial\Tests\Seeders\TextTestimonialSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TextTestimonialBase extends TestCase
{
    use DatabaseTruncation;

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        // Parent Setup
        parent::setUp();

        $this->seed(UserSeeder::class);
        $this->seed(TextTestimonialSeeder::class);
    }
}
