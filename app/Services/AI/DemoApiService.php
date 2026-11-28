<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;

class DemoApiService
{
    public function createDemoPost(string $prompt): array
    {
        $response = Http::acceptJson()
            ->timeout(10)
            ->post(
                'https://jsonplaceholder.typicode.com/posts',
                [
                    'title' => 'Laravel HTTP Client Demo',
                    'body' => $prompt,
                    'userId' => 1,
                ]
            );

        $response->throw();

        return $response->json();
    }
}
