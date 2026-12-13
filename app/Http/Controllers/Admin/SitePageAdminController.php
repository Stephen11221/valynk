<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SitePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SitePageAdminController extends Controller
{
    public function index(): View
    {
        $saved = SitePage::query()->whereIn('slug', array_keys(config('site-pages')))->get()->keyBy('slug');
        $pages = collect(config('site-pages'))
            ->except(['solutions', 'how-it-works', 'pricing'])
            ->map(fn (array $defaults, string $slug): SitePage => $saved->get($slug) ?? new SitePage($defaults));

        return view('admin.content', compact('pages'));
    }

    public function edit(SitePage $sitePage): View
    {
        abort_unless(array_key_exists($sitePage->slug, config('site-pages')), 404);

        $sitePage->content = array_replace(config('site-pages.'.$sitePage->slug.'.content', []), $sitePage->content ?? []);
        $copy = $sitePage->publicCopy();

        return view('admin.content-edit', [
            'sitePage' => $sitePage,
            'copy' => $copy,
            'masterclassRates' => $sitePage->slug === 'pricing' ? $sitePage->masterclassRates() : null,
        ]);
    }

    public function editPage(string $slug): View
    {
        abort_unless(array_key_exists($slug, config('site-pages')), 404);
        $sitePage = SitePage::where('slug', $slug)->first() ?? new SitePage(config('site-pages.'.$slug));

        return $this->edit($sitePage);
    }

    public function updatePage(Request $request, string $slug): RedirectResponse
    {
        abort_unless(array_key_exists($slug, config('site-pages')), 404);
        $sitePage = SitePage::where('slug', $slug)->first() ?? new SitePage(config('site-pages.'.$slug));

        return $this->update($request, $sitePage);
    }

    public function update(Request $request, SitePage $sitePage): RedirectResponse
    {
        abort_unless(array_key_exists($sitePage->slug, config('site-pages')), 404);

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'heading' => ['required', 'string', 'max:500'],
            'intro' => ['required', 'string', 'max:2000'],
            'is_published' => ['required', 'boolean'],
        ];
        $copyDefaults = config('site-page-copy.'.$sitePage->slug, []);
        $rules['copy'] = ['sometimes', 'array:'.implode(',', array_keys($copyDefaults))];
        foreach ($copyDefaults as $section => $fields) {
            $rules['copy.'.$section] = ['sometimes', 'array:'.implode(',', array_keys($fields))];
            foreach ($fields as $field => $default) {
                $fieldPath = "copy.$section.$field";
                if (is_array($default)) {
                    $rules[$fieldPath] = ['sometimes', 'array:'.implode(',', array_keys($default))];
                    foreach ($default as $key => $nestedDefault) {
                        $nestedPath = "$fieldPath.$key";
                        if (is_array($nestedDefault)) {
                            $rules[$nestedPath] = ['sometimes', 'array:title,description'];
                            $rules["$nestedPath.title"] = ['required_with:'.$nestedPath, 'string', 'max:180'];
                            $rules["$nestedPath.description"] = ['required_with:'.$nestedPath, 'string', 'max:2000'];
                        } else {
                            $rules[$nestedPath] = ['sometimes', 'required', 'string', 'max:2000'];
                        }
                    }

                    continue;
                }

                $rules[$fieldPath] = match (true) {
                    str_ends_with($field, '_path') => [
                        'sometimes', 'required', 'string', 'max:255',
                        'regex:~\A(?:images|logo|storage)/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(?:webp|avif|jpe?g|png|gif)\z~i',
                    ],
                    $field === 'email_address' && $section === 'contact_details' => ['sometimes', 'nullable', 'email', 'max:254'],
                    default => ['sometimes', 'required', 'string', 'max:2000'],
                };
            }
        }

        if ($sitePage->slug === 'pricing') {
            $rules += [
                'masterclass_rates' => ['sometimes', 'array:single,growth,group,group_discount'],
                'masterclass_rates.single' => ['sometimes', 'required', 'integer', 'min:1', 'max:1000000'],
                'masterclass_rates.growth' => ['sometimes', 'required', 'integer', 'min:1', 'max:1000000'],
                'masterclass_rates.group' => ['sometimes', 'required', 'integer', 'min:1', 'max:10000'],
                'masterclass_rates.group_discount' => ['sometimes', 'required', 'integer', 'min:0', 'max:99'],
            ];
        }

        $data = $request->validate($rules, [], [
            'masterclass_rates.single' => 'single masterclass price',
            'masterclass_rates.growth' => 'Growth Pass price',
            'masterclass_rates.group' => 'group rate per credit',
            'masterclass_rates.group_discount' => 'group discount',
        ]);

        DB::transaction(function () use ($sitePage, $data): void {
            SitePage::query()->firstOrCreate(['slug' => $sitePage->slug], config('site-pages.'.$sitePage->slug));
            $sitePage = SitePage::query()->where('slug', $sitePage->slug)->lockForUpdate()->firstOrFail();
            $content = array_replace($sitePage->content ?? [], [
                'eyebrow' => $data['eyebrow'] ?? '',
                'heading' => $data['heading'],
                'intro' => $data['intro'],
                'copy' => array_replace_recursive($sitePage->publicCopy(), $data['copy'] ?? []),
            ]);

            if (isset($data['masterclass_rates'])) {
                $content['masterclass_rates'] = array_replace($sitePage->masterclassRates(), array_map(intval(...), $data['masterclass_rates']));
            }

            $sitePage->update([
                'title' => $data['title'],
                'meta_description' => $data['meta_description'] ?? null,
                'content' => $content,
                'is_published' => (bool) $data['is_published'],
            ]);
        });

        if ($sitePage->slug === 'pricing') {
            return redirect()->route('admin.pages.edit', 'pricing')->with('status', 'Pricing saved.');
        }

        return redirect()->route($sitePage->slug === 'solutions' ? 'admin.solutions.index' : 'admin.content')->with('status', 'Page saved.');
    }
}
