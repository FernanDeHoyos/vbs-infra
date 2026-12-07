<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Slide;
use App\Services\CmsImages;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CmsImageController extends Controller
{
    public function project(Request $request, string $slug, string $image, string $size, CmsImages $images): BinaryFileResponse
    {
        $project = Project::where('slug', $slug)->where('published', true)->firstOrFail();
        abort_unless(in_array("$image.webp", $project->publicImageFiles(), true), 404);

        return $images->response($request, $image, $size, public: true);
    }

    public function slide(Request $request, int $slide, string $image, string $size, CmsImages $images): BinaryFileResponse
    {
        $record = Slide::whereKey($slide)->where('published', true)->firstOrFail();
        abort_unless($record->image === "$image.webp", 404);

        return $images->response($request, $image, $size, public: true);
    }

    public function preview(Request $request, string $image, string $size, CmsImages $images): BinaryFileResponse
    {
        abort_unless($request->user()?->canEditContent(), 404);

        return $images->response($request, $image, $size, public: false);
    }
}
