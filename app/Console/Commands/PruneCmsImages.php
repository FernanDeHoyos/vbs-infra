<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Models\Slide;
use App\Services\CmsImages;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneCmsImages extends Command
{
    protected $signature = 'cms:prune-images {--delete : Elimina los archivos encontrados}';

    protected $description = 'Localiza imágenes del CMS sin referencias y con más de 48 horas';

    public function handle(): int
    {
        $disk = Storage::disk('cms');
        $cutoff = now()->subHours(48)->timestamp;
        $count = 0;
        $referenced = array_fill_keys(Slide::whereNotNull('image')->pluck('image')->all(), true);

        foreach (Project::cursor() as $project) {
            foreach ($project->imageFiles() as $file) {
                $referenced[$file] = true;
            }
        }

        foreach (['small', 'large'] as $size) {
            foreach ($disk->files($size) as $path) {
                $file = basename($path);

                if (! preg_match('/^'.CmsImages::FILE_PATTERN.'\.webp$/D', $file)
                    || isset($referenced[$file]) || $disk->lastModified($path) >= $cutoff) {
                    continue;
                }

                $count++;

                if ($this->option('delete')) {
                    $disk->delete($path);
                }
            }
        }

        $this->info($count.($this->option('delete') ? ' archivos eliminados.' : ' archivos que se pueden eliminar.'));

        return self::SUCCESS;
    }
}
