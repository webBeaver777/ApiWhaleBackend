<?php

namespace Modules\TextTestimonial\Tests\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\TextTestimonial\Models\TestimonialText;

class TextTestimonialSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        TestimonialText::factory()
            ->count(3)
            ->create();
    }
}
