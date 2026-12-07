<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_editor')->default(false);
        });

        Schema::create('project_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_category_id')->constrained()->restrictOnDelete();
            $table->string('title', 140);
            $table->string('slug', 140)->unique();
            $table->text('description');
            $table->string('location', 140)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->boolean('published')->default(false)->index();
            $table->boolean('featured')->default(false);
            $table->string('cover')->nullable();
            $table->string('before')->nullable();
            $table->boolean('show_comparison')->default(true);
            $table->string('cover_alt', 180)->nullable();
            $table->string('before_alt', 180)->nullable();
            $table->string('legacy_cover')->nullable();
            $table->string('legacy_before')->nullable();
            $table->json('gallery')->nullable();
            $table->timestamps();
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('caption', 45);
            $table->string('eyebrow', 100)->nullable();
            $table->string('lead', 80);
            $table->string('emphasis', 80)->nullable();
            $table->string('summary', 280)->nullable();
            $table->string('alt', 180);
            $table->string('image')->nullable();
            $table->string('legacy_image')->nullable();
            $table->boolean('published')->default(false)->index();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        DB::transaction(function () {
            $categories = [];
            foreach (config('vbs.categories') as $slug => $name) {
                $categories[$slug] = DB::table('project_categories')->insertGetId([
                    'slug' => $slug,
                    'name' => $name,
                ]);
            }

            foreach (config('vbs.projects') as $slug => $project) {
                DB::table('projects')->insert([
                    'project_category_id' => $categories[$project['category']],
                    'slug' => $slug,
                    'title' => $project['title'],
                    'description' => $project['description'],
                    'published' => $project['published'],
                    'featured' => $slug === 'renovacion-de-patio',
                    'legacy_cover' => $project['after'],
                    'legacy_before' => $project['before'],
                    'cover_alt' => $project['after_alt'],
                    'before_alt' => $project['before_alt'],
                ]);
            }

            foreach (config('vbs.slides') as $position => $slide) {
                $image = $slide['image'];
                unset($slide['image']);

                DB::table('slides')->insert($slide + [
                    'legacy_image' => $image,
                    'published' => true,
                    'position' => $position,
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('project_categories');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_editor'));
    }
};
