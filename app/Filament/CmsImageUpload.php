<?php

namespace App\Filament;

use App\Services\CmsImages;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CmsImageUpload
{
    public static function make(string $name, string $label, int $maxEdge = 1600): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->disk('cms')
            ->visibility('private')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(8192)
            // The stored key has two renditions instead of a root-level file.
            ->fetchFileInformation(false)
            ->preventFilePathTampering()
            ->saveUploadedFileUsing(
                fn (TemporaryUploadedFile $file, FileUpload $component): string => app(CmsImages::class)
                    ->optimize($file->getRealPath(), $component->getStatePath(), $maxEdge)
            )
            ->getUploadedFileUsing(function (string $file): ?array {
                $disk = Storage::disk('cms');

                return $disk->exists("small/$file") ? [
                    'name' => $file,
                    'size' => $disk->size("small/$file"),
                    'type' => 'image/webp',
                    'url' => route('cms.preview', ['image' => pathinfo($file, PATHINFO_FILENAME), 'size' => 'small']),
                ] : null;
            });
    }
}
