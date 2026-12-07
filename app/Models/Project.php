<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'project_category_id', 'title', 'slug', 'description', 'location', 'year',
        'published', 'featured', 'cover', 'before', 'cover_alt', 'before_alt', 'gallery', 'show_comparison',
    ];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'featured' => 'boolean', 'show_comparison' => 'boolean', 'gallery' => 'array'];
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project): void {
            if ($project->cover) {
                $project->legacy_cover = null;
            }

            if ($project->before) {
                $project->legacy_before = null;
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function imageFiles(): array
    {
        return array_values(array_filter([$this->cover, $this->before, ...($this->gallery ?? [])]));
    }

    public function publicImageFiles(): array
    {
        return array_filter([$this->cover, $this->show_comparison ? $this->before : null, ...($this->gallery ?? [])]);
    }
}
