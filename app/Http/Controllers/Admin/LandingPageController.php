<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Services\SitemapGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $pages = LandingPage::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', '%'.$q.'%')
                        ->orWhere('slug', 'like', '%'.$q.'%');
                });
            })
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('admin.pages.index', ['pages' => $pages, 'q' => $q]);
    }

    public function create()
    {
        return view('admin.pages.form', ['page' => new LandingPage(['is_active' => true]), 'pageTitle' => 'Create Landing Page']);
    }

    public function store(Request $request)
    {
        LandingPage::create($this->validated($request));
        app(SitemapGenerator::class)->write();

        return redirect()->route('admin.pages.index')->with('status', 'Landing page created successfully.');
    }

    public function edit(LandingPage $page)
    {
        return view('admin.pages.form', ['page' => $page, 'pageTitle' => 'Edit Landing Page']);
    }

    public function update(Request $request, LandingPage $page)
    {
        $page->update($this->validated($request, $page));
        app(SitemapGenerator::class)->write();

        return redirect()->route('admin.pages.index')->with('status', 'Landing page updated successfully.');
    }

    public function destroy(LandingPage $page)
    {
        $page->delete();
        app(SitemapGenerator::class)->write();

        return redirect()->route('admin.pages.index')->with('status', 'Landing page deleted.');
    }

    private function validated(Request $request, LandingPage $page = null)
    {
        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug, 'is_active' => $request->boolean('is_active')]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['required', 'string', 'max:190', Rule::unique('landing_pages', 'slug')->ignore($page ? $page->id : null)],
            'eyebrow' => ['nullable', 'string', 'max:190'],
            'heading' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['boolean'],
            'faq_json' => ['nullable', 'string', function ($attribute, $value, $fail) {
                $raw = trim((string) $value);
                if ($raw === '') {
                    return;
                }
                $decoded = json_decode($raw, true);
                if (!is_array($decoded)) {
                    $fail('The FAQ field must be a valid JSON array (or left empty).');

                    return;
                }
                foreach ($decoded as $item) {
                    if (!is_array($item) || !array_key_exists('question', $item) || !array_key_exists('answer', $item)) {
                        $fail('Each FAQ entry needs a "question" and an "answer".');

                        return;
                    }
                }
            }],
        ]);

        $raw = trim((string) $request->input('faq_json'));
        $data['faq_items'] = $raw === '' ? [] : json_decode($raw, true);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        unset($data['faq_json']);

        return $data;
    }
}
