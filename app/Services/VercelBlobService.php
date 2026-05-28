<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VercelBlobService
{
    public function upload($path, $fileContents, $mimeType)
    {
        $token = env('BLOB_READ_WRITE_TOKEN');
        // Vercel Blob API endpoint
        $url = "https://blob.vercel-storage.com/" . $path;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'x-add-random-suffix' => 'true', // Agar file tidak tertimpa jika nama sama
        ])->withBody($fileContents, $mimeType)->put($url);

        if ($response->successful()) {
            return $response->json()['url'];
        }

        throw new \Exception("Vercel Blob Upload Failed: " . $response->body());
    }
}