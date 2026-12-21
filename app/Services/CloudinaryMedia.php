<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CloudinaryMedia
{
    public function upload(UploadedFile $file, string $folder = 'uploads'): string
    {
        $folder = trim(config('services.cloudinary.folder').'/'.trim($folder, '/'), '/');

        if (! $this->configured()) {
            return $file->store($folder, 'public');
        }

        $result = $this->client()->uploadApi()->upload($file->getRealPath(), [
            'folder' => $folder,
            'resource_type' => 'image',
            'overwrite' => false,
        ]);

        $url = $result['secure_url'] ?? $result['url'] ?? null;
        if (! is_string($url) || $url === '') {
            throw new RuntimeException('Cloudinary did not return a delivery URL.');
        }

        return $url;
    }

    public function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function configured(): bool
    {
        if (filled(config('services.cloudinary.url'))) {
            return true;
        }

        return filled(config('services.cloudinary.cloud_name'))
            && filled(config('services.cloudinary.key'))
            && filled(config('services.cloudinary.secret'));
    }

    private function client(): Cloudinary
    {
        $url = config('services.cloudinary.url');
        if (filled($url)) {
            return new Cloudinary($url);
        }

        return new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.key'),
                'api_secret' => config('services.cloudinary.secret'),
            ],
            'url' => [
                'secure' => true,
            ],
        ]);
    }
}
