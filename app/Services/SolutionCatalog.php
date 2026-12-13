<?php

namespace App\Services;

use App\Models\SitePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SolutionCatalog
{
    public function save(Request $request, ?string $solution = null, ?int $providerUserId = null): void
    {
        $rules = [
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1000'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'age_range' => ['required', 'string', 'max:150'],
            'tone' => ['required', Rule::in(['pink', 'blue', 'green', 'gold', 'purple', 'teal', 'orange'])],
            'image_url' => ['nullable', 'url:https', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo' => ['required', 'integer', 'between:0,7'],
            'support_intro' => ['required', 'string', 'max:500'],
            'highlights' => ['required', 'string', 'max:1000'],
            'benefits' => ['required', 'string', 'max:3000'],
            'areas' => ['required', 'array', 'min:1', 'max:8'],
            'areas.*' => ['required', 'array:title,points,image_url'],
            'areas.*.title' => ['required', 'string', 'max:180'],
            'areas.*.points' => ['required', 'string', 'max:2000'],
            'areas.*.image_url' => ['nullable', 'url:https', 'max:2000'],
        ];
        if ($providerUserId === null) {
            $rules += [
                'remove_image' => ['sometimes', 'boolean'],
                'cta_label' => ['required', 'string', 'max:80'],
                'cta_route' => ['required', Rule::in(['get-connected', 'contact', 'register', 'development.landing', 'development.register'])],
                'is_published' => ['required', 'boolean'],
                'show_on_homepage' => ['sometimes', 'boolean'],
            ];
        }

        $data = $request->validate($rules);
        $removeImage = (bool) ($data['remove_image'] ?? false);
        $image = $data['image'] ?? null;
        $data += [
            'cta_label' => 'Get Connected',
            'cta_route' => 'get-connected',
            'is_published' => false,
        ];
        $data['image_url'] = $data['image_url'] ?? null;
        $data['tagline'] = $data['tagline'] ?? null;
        $data['highlights'] = $this->lines($data['highlights'], 'highlights', 4);
        $data['benefits'] = $this->lines($data['benefits'], 'benefits', 10);
        $data['is_published'] = (bool) $data['is_published'];
        $data['photo'] = (int) $data['photo'];
        $data['icon'] = 'star';
        $areas = [];
        foreach (array_values($data['areas']) as $index => $area) {
            $areas[] = [
                'title' => $area['title'],
                'points' => $this->lines($area['points'], "areas.$index.points", 8),
                'image_url' => $area['image_url'] ?? null,
                'photo' => $data['photo'],
                'tone' => ['pink', 'blue', 'green', 'purple'][$index % 4],
                'icon' => ['brain', 'bullseye', 'mountain', 'people-group'][$index % 4],
            ];
        }
        $data['areas'] = $areas;

        $uploadedPath = null;
        $oldImagePath = null;
        unset($data['image'], $data['remove_image']);
        try {
            DB::transaction(function () use ($data, $solution, $providerUserId, $image, $removeImage, &$uploadedPath, &$oldImagePath): void {
                SitePage::query()->firstOrCreate(['slug' => 'solutions'], [
                    'title' => 'Solutions | VALYNK', 'content' => [], 'is_published' => true,
                ]);
                $page = SitePage::query()->where('slug', 'solutions')->lockForUpdate()->firstOrFail();
                $solutions = $page->solutionDetails();
                if ($solution !== null) {
                    abort_unless(isset($solutions[$solution]), 404);
                    $data['icon'] = $solutions[$solution]['icon'];
                    foreach ($data['areas'] as $index => &$area) {
                        $area['photo'] = $solutions[$solution]['areas'][$index]['photo'] ?? $data['photo'];
                    }
                    unset($area);
                } else {
                    $solution = Str::slug($data['title']);
                    if ($solution === '' || isset($solutions[$solution])) {
                        throw ValidationException::withMessages(['title' => 'Please use a unique solution title.']);
                    }
                }
                $data['provider_user_id'] = $providerUserId ?? $solutions[$solution]['provider_user_id'] ?? null;
                $data['show_on_homepage'] = $providerUserId === null
                    && (bool) ($data['show_on_homepage'] ?? $solutions[$solution]['show_on_homepage'] ?? false);
                $oldImagePath = $solutions[$solution]['image_path'] ?? null;
                $data['image_path'] = $removeImage ? null : $oldImagePath;
                if ($image) {
                    $uploadedPath = $image->store('solutions', 'public');
                    if ($uploadedPath === false) {
                        throw ValidationException::withMessages(['image' => 'The image could not be saved. Please try again.']);
                    }
                    $data['image_path'] = $uploadedPath;
                }
                $content = $page->content ?? [];
                if (isset($content['deleted_solutions'])) {
                    $content['deleted_solutions'] = array_values(array_filter(
                        (array) $content['deleted_solutions'],
                        fn ($deletedSolution): bool => is_string($deletedSolution) && $deletedSolution !== $solution,
                    ));
                }
                $content['solutions'][$solution] = $data;
                $page->update(['content' => $content]);
            });
        } catch (\Throwable $exception) {
            if ($uploadedPath) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }
        if ($oldImagePath && ($uploadedPath || $removeImage)) {
            Storage::disk('public')->delete($oldImagePath);
        }
    }

    public function delete(string $solution): void
    {
        $imagePath = null;

        DB::transaction(function () use ($solution, &$imagePath): void {
            SitePage::query()->firstOrCreate(['slug' => 'solutions'], [
                'title' => 'Solutions | VALYNK', 'content' => [], 'is_published' => true,
            ]);
            $page = SitePage::query()->where('slug', 'solutions')->lockForUpdate()->firstOrFail();
            $solutions = $page->solutionDetails();
            abort_unless(array_key_exists($solution, $solutions), 404);

            $imagePath = $solutions[$solution]['image_path'] ?? null;
            $content = $page->content ?? [];
            if (isset($content['solutions']) && is_array($content['solutions'])) {
                unset($content['solutions'][$solution]);
            }
            if (array_key_exists($solution, config('solutions'))) {
                $deletedSolutions = array_filter((array) ($content['deleted_solutions'] ?? []), 'is_string');
                $deletedSolutions[] = $solution;
                $content['deleted_solutions'] = array_values(array_unique($deletedSolutions));
            }

            $page->update(['content' => $content]);
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    /** @return list<string> */
    private function lines(string $value, string $field, int $maximum): array
    {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', $value)), fn (string $line): bool => $line !== ''));
        if (count($lines) < 1 || count($lines) > $maximum) {
            throw ValidationException::withMessages([$field => "Enter between 1 and $maximum items, one per line."]);
        }

        return $lines;
    }
}
