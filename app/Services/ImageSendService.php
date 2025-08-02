<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class ImageSendService
{
    /**
     * @throws GuzzleException
     */
    public function send($file, $platform = '', $type = ''): mixed
    {
        $client = new Client;
        $fileName = $file->getClientOriginalName();
        $response = $client->request('post', config('app.url').'/api/v1/image/create', [
            'multipart' => [
                [
                    'name' => 'image',
                    'contents' => $file->getContent(),
                    'filename' => $fileName,
                ],
            ],
        ]);

        return json_decode($response->getBody()->getContents());
    }
}
