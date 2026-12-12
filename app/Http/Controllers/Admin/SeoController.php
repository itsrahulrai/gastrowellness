<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\SeoPage;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        SeoPage::ensureSeeded();

        $seoPages      = SeoPage::orderBy('id')->get();
        $products      = Product::select('id', 'name', 'slug', 'meta_title', 'meta_description')->orderBy('name')->get();
        $categories    = Category::select('id', 'name', 'slug', 'meta_title', 'meta_description')->orderBy('name')->get();
        $subcategories = Subcategory::with('category:id,name')->select('id', 'category_id', 'name', 'slug', 'meta_title', 'meta_description')->orderBy('name')->get();
        $blogs         = Blog::select('id', 'title', 'slug', 'meta_title', 'meta_description')->latest('id')->get();
        $cmsPages      = Page::select('id', 'title', 'slug', 'meta_title', 'meta_description')->orderBy('title')->get();

        return view('admin.seo.index', compact(
            'seoPages',
            'products',
            'categories',
            'subcategories',
            'blogs',
            'cmsPages'
        ));
    }

    public function updatePage(Request $request, SeoPage $seoPage)
    {
        $data = $request->validate([
            'meta_title'       => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:320',
            'meta_keywords'    => 'nullable|string|max:500',
            'meta_robots'      => 'required|in:index, follow,noindex, nofollow,index, nofollow,noindex, follow',
        ]);

        $seoPage->update($data);
        SeoPage::clearCache();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $seoPage->page_name . ' SEO updated successfully.',
            ]);
        }

        return back()->with('success', $seoPage->page_name . ' SEO updated successfully.');
    }

    public function updateEntity(Request $request)
    {
        $data = $request->validate([
            'entity_type'      => 'required|in:product,category,subcategory,blog,page',
            'entity_id'        => 'required|integer',
            'meta_title'       => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:320',
        ]);

        $model = match ($data['entity_type']) {
            'product'     => Product::findOrFail($data['entity_id']),
            'category'    => Category::findOrFail($data['entity_id']),
            'subcategory' => Subcategory::findOrFail($data['entity_id']),
            'blog'        => Blog::findOrFail($data['entity_id']),
            'page'        => Page::findOrFail($data['entity_id']),
        };

        $model->update([
            'meta_title'       => $data['meta_title'],
            'meta_description' => $data['meta_description'],
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'SEO updated successfully.',
            ]);
        }

        return back()->with('success', 'SEO updated successfully.');
    }

    public function autoFillMissing(Request $request)
    {
        $updated = 0;

        foreach (Product::all() as $prod) {
            $title = $prod->meta_title ?: \Illuminate\Support\Str::limit($prod->name . ' - GastroWellness', 60, '');
            $descSource = trim(preg_replace('/\s+/', ' ', strip_tags($prod->short_description ?: $prod->description ?: '')));
            $desc = $prod->meta_description ?: ($descSource
                ? \Illuminate\Support\Str::limit($descSource, 155, '...')
                : \Illuminate\Support\Str::limit('Buy ' . $prod->name . ' online at GastroWellness. Doctor-formulated Ayurvedic remedy for safe & natural digestive relief.', 155, '...'));

            if (empty($prod->meta_title) || empty($prod->meta_description)) {
                $prod->update(['meta_title' => $title, 'meta_description' => $desc]);
                $updated++;
            }
        }

        foreach (Category::all() as $cat) {
            $title = $cat->meta_title ?: \Illuminate\Support\Str::limit($cat->name . ' - Ayurvedic Treatments', 60, '');
            $descSource = trim(preg_replace('/\s+/', ' ', strip_tags($cat->description ?? '')));
            $desc = $cat->meta_description ?: ($descSource
                ? \Illuminate\Support\Str::limit($descSource, 155, '...')
                : 'Explore doctor-verified Ayurvedic herbal remedies for ' . $cat->name . ' at GastroWellness. Safe, natural & effective digestive care.');

            if (empty($cat->meta_title) || empty($cat->meta_description)) {
                $cat->update(['meta_title' => $title, 'meta_description' => $desc]);
                $updated++;
            }
        }

        foreach (Subcategory::all() as $sub) {
            $title = $sub->meta_title ?: \Illuminate\Support\Str::limit($sub->name . ' - GastroWellness', 60, '');
            $desc = $sub->meta_description ?: 'Explore doctor-verified Ayurvedic herbal treatments for ' . $sub->name . ' at GastroWellness. Safe, natural & effective care.';

            if (empty($sub->meta_title) || empty($sub->meta_description)) {
                $sub->update(['meta_title' => $title, 'meta_description' => $desc]);
                $updated++;
            }
        }

        foreach (Blog::all() as $blog) {
            $title = $blog->meta_title ?: \Illuminate\Support\Str::limit($blog->title, 60, '');
            $descSource = trim(preg_replace('/\s+/', ' ', strip_tags($blog->excerpt ?: $blog->body ?: '')));
            $desc = $blog->meta_description ?: \Illuminate\Support\Str::limit($descSource ?: 'Read expert Ayurvedic medical guide at GastroWellness.', 155, '...');

            if (empty($blog->meta_title) || empty($blog->meta_description)) {
                $blog->update(['meta_title' => $title, 'meta_description' => $desc]);
                $updated++;
            }
        }

        foreach (Page::all() as $pg) {
            $title = $pg->meta_title ?: \Illuminate\Support\Str::limit($pg->title . ' - GastroWellness', 60, '');
            $descSource = trim(preg_replace('/\s+/', ' ', strip_tags($pg->content ?? '')));
            $desc = $pg->meta_description ?: \Illuminate\Support\Str::limit($descSource ?: ($pg->title . ' - GastroWellness Ayurvedic Healthcare & Clinic.'), 155, '...');

            if (empty($pg->meta_title) || empty($pg->meta_description)) {
                $pg->update(['meta_title' => $title, 'meta_description' => $desc]);
                $updated++;
            }
        }

        return back()->with('success', "Auto-generated SEO for {$updated} item(s) successfully.");
    }
}
