<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\Product;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with(['blogCategory', 'admin'])->published()->latest('published_at');

        if ($request->filled('category')) {
            $query->whereHas('blogCategory', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('excerpt', 'like', "%{$term}%")
                  ->orWhere('body', 'like', "%{$term}%");
            });
        }

        // Get Top Featured Blog (when browsing first page with no search/category filters)
        $featuredBlog = null;
        if (!$request->filled('category') && !$request->filled('search') && (!$request->filled('page') || $request->page == 1)) {
            $featuredBlog = Blog::published()->orderByDesc('views')->first();
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = BlogCategory::where('is_active', true)->withCount(['blogs' => fn($q) => $q->published()])->get();
        $trendingBlogs = Blog::published()->orderByDesc('views')->take(4)->get();
        $recommendedProducts = Product::active()->take(3)->get();

        return view('frontend.blog.index', compact(
            'blogs',
            'categories',
            'featuredBlog',
            'trendingBlogs',
            'recommendedProducts'
        ));
    }

    public function show(string $slug)
    {
        $blog = Blog::with(['blogCategory', 'admin'])->published()->where('slug', $slug)->firstOrFail();
        $blog->increment('views');

        $related = Blog::published()->where('id', '!=', $blog->id)
            ->where('blog_category_id', $blog->blog_category_id)
            ->latest('published_at')->take(3)->get();

        if ($related->isEmpty()) {
            $related = Blog::published()->where('id', '!=', $blog->id)->latest('published_at')->take(3)->get();
        }

        $categories = BlogCategory::where('is_active', true)->withCount(['blogs' => fn($q) => $q->published()])->get();
        $trendingBlogs = Blog::published()->where('id', '!=', $blog->id)->orderByDesc('views')->take(4)->get();
        $recommendedProducts = Product::active()->take(3)->get();

        return view('frontend.blog.show', compact('blog', 'related', 'categories', 'trendingBlogs', 'recommendedProducts'));
    }
}
