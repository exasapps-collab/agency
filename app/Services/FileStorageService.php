<?php

namespace App\Services;

use App\Models\FileAttachment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageService
{
    public const ALLOWED_DOCUMENT_MIMES = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function storePrivateDocument(UploadedFile $file, User $uploader, string $subfolder = 'documents'): FileAttachment
    {
        $mimeType = $file->getMimeType() ?: $file->getClientMimeType();
        $extension = self::ALLOWED_DOCUMENT_MIMES[$mimeType]
            ?? strtolower($file->getClientOriginalExtension() ?: 'bin');

        $uuid = (string) Str::uuid();
        $directory = sprintf('%s/%s/%s', trim($subfolder, '/'), now()->format('Y'), now()->format('m'));
        $filename = "{$uuid}.{$extension}";
        $storagePath = "{$directory}/{$filename}";

        $contents = $file->get();
        $checksum = hash('sha256', $contents);

        Storage::disk('private')->put($storagePath, $contents);

        return FileAttachment::create([
            'uuid' => $uuid,
            'disk' => 'private',
            'storage_path' => $storagePath,
            'original_name' => Str::limit($file->getClientOriginalName(), 250, ''),
            'mime_type' => $mimeType,
            'file_size_bytes' => $file->getSize() ?: strlen($contents),
            'sha256_checksum' => $checksum,
            'uploaded_by' => $uploader->id,
            'created_at' => now(),
        ]);
    }

    public function download(FileAttachment $attachment): StreamedResponse
    {
        $disk = Storage::disk($attachment->disk);

        if (! $disk->exists($attachment->storage_path)) {
            abort(404, 'File dokumen tidak ditemukan pada penyimpanan privat.');
        }

        return $disk->download($attachment->storage_path, $attachment->original_name, [
            'Content-Type' => $attachment->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
