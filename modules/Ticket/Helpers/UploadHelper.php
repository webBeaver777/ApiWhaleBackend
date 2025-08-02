<?php

declare(strict_types=1);

namespace Modules\Ticket\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadHelper
{
    private static $disk = 'do';

    public static function handleRequest($request, $ticket)
    {
        $urls = [];

        if ($files = $request->files->get('files')) {
            foreach ($files as $file) {
                $hash = Str::random(32);

                $dir = 'tickets_files_tmp';

                $date = now()->format('Y-m');
                $path = sprintf('%s/%s', $dir, $date);
                $filename = sprintf('%s.%s', $hash, $file->getClientOriginalExtension());

                Storage::disk(self::$disk)->putFileAs(
                    $path,
                    $file,
                    $filename,
                    // 'public'
                );

                $urls[] = sprintf('%s/%s', $path, $filename);
            }
        }

        return $urls;
    }
}
