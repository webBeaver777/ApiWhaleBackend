<?php

namespace Modules\Publication\Tests\Seeders;

use App\Models\Image;
use App\Services\ImageCreateService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Modules\Publication\Models\Publication;
use Modules\Publication\Models\PublicationDiscoverConfig;

class PublicationSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $ratings = [
        0 => 1,
        1 => 1,
        2 => 1,
        3 => 156312,
        4 => 1,
        5 => 2000,
        6 => 1,
        7 => 1,
        8 => 1,
        9 => 1,
    ];

    private array $created = [
        0 => '2024-01-01',
        1 => '2024-01-01',
        2 => '2024-01-01',
        3 => '2024-08-25',
        4 => '2024-01-01',
        5 => '2024-09-09',
        6 => '2024-01-01',
        7 => '2024-01-01',
        8 => '2024-01-01',
        9 => '2024-01-01',
    ];

    public function __construct(
        private readonly ImageCreateService $imageCreateService
    ) {}

    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        PublicationDiscoverConfig::insert([
            [
                'type' => 'like',
                'rating' => 10,
            ],
            [
                'type' => 'comment',
                'rating' => 50,
            ],
            [
                'type' => 'view',
                'rating' => 2,
            ],
        ]);

        Publication::factory()
            ->count(10)
            ->sequence(function (Sequence $sequence) {

                $filename = sprintf('image_%s.jpg', $sequence->index + 1);

                $file = new UploadedFile(
                    base_path('tests/images/test-cat.jpg'),
                    $filename,
                    'image/jpg',
                );

                $image = Image::create();
                $image->addMedia($file)
                    ->addCustomHeaders(config('media-library.remote.extra_headers'))
                    ->preservingOriginal()
                    ->toMediaCollection('images', 'public');

                $item = [];

                /* rating */
                $item['rating'] = $this->ratings[$sequence->index] ?? 0;

                $item['image_id'] = in_array($sequence->index, [1, 5, 7]) ? $image->id : null;

                /* created at */
                $item['created_at'] = $this->created[$sequence->index] ?? now();

                return $item;
            })
            ->create();
    }
}
