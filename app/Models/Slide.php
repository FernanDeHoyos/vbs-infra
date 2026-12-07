<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = [
        'caption', 'eyebrow', 'lead', 'emphasis', 'summary', 'alt', 'image', 'published',
    ];

    protected static function booted(): void
    {
        static::saving(function (Slide $slide): void {
            if ($slide->image) {
                $slide->legacy_image = null;
            }
        });

        static::creating(function (Slide $slide): void {
            $slide->position = (static::max('position') ?? -1) + 1;
        });
    }

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
