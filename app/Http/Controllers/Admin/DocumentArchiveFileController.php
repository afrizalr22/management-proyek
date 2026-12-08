<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Filesystem\FilesystemAdapter;
use App\Http\Controllers\Controller;
use App\Models\DocumentArchive;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentArchiveFileController extends Controller
{
    public function preview(DocumentArchive $archive): StreamedResponse
    {
        return $this->sendFile($archive, 'inline');
    }

    public function download(DocumentArchive $archive): StreamedResponse
    {
        return $this->sendFile($archive, 'attachment');
    }

    private function sendFile(
        DocumentArchive $archive,
        string $disposition
    ): StreamedResponse {
        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('local');

        abort_unless($disk->exists($archive->file_path), 404, 'Berkas arsip tidak ditemukan.');

        return $disk->response(
            $archive->file_path,
            'dokumen-'.$archive->id.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ],
            $disposition
        );
    }
}