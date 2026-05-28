<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\VercelBlobService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Filesystem\FilesystemAdapter;
use League\Flysystem\Filesystem;
// Anda mungkin perlu install: composer require league/flysystem-local
use League\Flysystem\Local\LocalFilesystemAdapter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
    public function put($path, $contents, $options = [])
    {
        // Panggil service untuk upload ke Vercel
        $url = (new VercelBlobService())->upload($path, $contents, 'application/octet-stream');

        // SANGAT PENTING: Kembalikan $url lengkap agar Laravel menyimpannya ke database
        return $url;
    }
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('vercel', function ($app, $config) {
            // Kita buat adapter dummy karena kita akan bypass proses tulisnya
            $adapter = new LocalFilesystemAdapter('/tmp');
            $operator = new Filesystem($adapter);

            return new class($operator, $adapter, $config) extends FilesystemAdapter {
                public function put($path, $contents, $options = [])
                {
                    return (new VercelBlobService())->upload($path, $contents, 'application/octet-stream');
                }

                public function url($path)
                {
                    // Karena URL Vercel Blob unik, kita asumsikan $path yang masuk 
                    // adalah URL yang sudah dikembalikan oleh fungsi put tadi
                    return $path;
                }
            };
        });
        //
    }
}
