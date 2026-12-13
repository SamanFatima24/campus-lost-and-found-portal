<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ClaimProofService
{
    public const DISK = 'local';
    public const DIRECTORY = 'claims/proof-images';
    public const MAX_BYTES = 5 * 1024 * 1024;

    private const MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    private const EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'webp',
    ];

    public function store(UploadedFile $file, string $ownerReference): string
    {
        $this->validate($file);

        $safeOwnerReference = preg_replace('/[^A-Za-z0-9_-]/', '-', $ownerReference);
        $extension = strtolower($file->getClientOriginalExtension());
        $path = sprintf(
            '%s/%s/%s.%s',
            self::DIRECTORY,
            $safeOwnerReference,
            Str::uuid(),
            $extension
        );

        $storedPath = Storage::disk(self::DISK)->putFileAs(
            sprintf('%s/%s', self::DIRECTORY, $safeOwnerReference),
            $file,
            basename($path),
            ['visibility' => 'private'],
        );

        if ($storedPath === false || ! Storage::disk(self::DISK)->exists($storedPath)) {
            throw ValidationException::withMessages([
                'proof_image' => 'The proof image could not be stored. Please try again.',
            ]);
        }

        return $storedPath;
    }

    public function exists(string $privatePath): bool
    {
        if (! $this->isPrivateClaimProofPath($privatePath)) {
            return false;
        }

        return Storage::disk(self::DISK)->exists($privatePath);
    }

    public function delete(string $privatePath): bool
    {
        if (! $this->isPrivateClaimProofPath($privatePath)) {
            return false;
        }

        return Storage::disk(self::DISK)->delete($privatePath);
    }

    public function validate(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'proof_image' => 'The proof image could not be uploaded.',
            ]);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());

        if (! in_array($extension, self::EXTENSIONS, true) || ! in_array($mime, self::MIME_TYPES, true)) {
            throw ValidationException::withMessages([
                'proof_image' => 'Only JPG, JPEG, PNG, and WEBP images are allowed.',
            ]);
        }

        if ($file->getSize() === false || $file->getSize() > self::MAX_BYTES) {
            throw ValidationException::withMessages([
                'proof_image' => 'The proof image must not exceed 5 MB.',
            ]);
        }
    }

    private function isPrivateClaimProofPath(string $path): bool
    {
        return str_starts_with($path, self::DIRECTORY.'/')
            && ! str_contains($path, '..');
    }
}
