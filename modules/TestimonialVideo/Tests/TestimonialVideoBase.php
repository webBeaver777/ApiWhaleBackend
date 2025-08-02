<?php

namespace Modules\TestimonialVideo\Tests;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Modules\TestimonialVideo\Database\Seeders\VideoTestimonialsSeeder;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\TestCase;

class TestimonialVideoBase extends TestCase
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
        $this->seed(VideoTestimonialsSeeder::class);
    }
}
