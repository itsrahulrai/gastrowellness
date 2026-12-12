<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ url('/') }}</loc><changefreq>daily</changefreq><priority>1.0</priority></url>
    <url><loc>{{ route('shop') }}</loc><changefreq>daily</changefreq><priority>0.9</priority></url>
    <url><loc>{{ route('blog.index') }}</loc><changefreq>daily</changefreq><priority>0.9</priority></url>
    <url><loc>{{ route('about') }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('contact') }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('faq') }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('profile') }}</loc><changefreq>monthly</changefreq><priority>0.7</priority></url>
    @foreach($categories as $cat)
    <url><loc>{{ route('shop.category', $cat->slug) }}</loc><lastmod>{{ $cat->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod><changefreq>weekly</changefreq><priority>0.85</priority></url>
    @endforeach
    @foreach($subcategories as $sub)
        @if($sub->category)
        <url><loc>{{ route('shop.subcategory', ['categorySlug' => $sub->category->slug, 'subcategorySlug' => $sub->slug]) }}</loc><lastmod>{{ $sub->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod><changefreq>weekly</changefreq><priority>0.80</priority></url>
        @endif
    @endforeach
    @foreach($products as $product)
    <url><loc>{{ route('product.show', $product->slug) }}</loc><lastmod>{{ $product->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod><changefreq>weekly</changefreq><priority>0.80</priority></url>
    @endforeach
    @foreach($blogs as $blog)
    <url><loc>{{ route('blog.show', $blog->slug) }}</loc><lastmod>{{ $blog->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod><changefreq>weekly</changefreq><priority>0.75</priority></url>
    @endforeach
    @foreach($pages as $pg)
    <url><loc>{{ route('page.show', $pg->slug) }}</loc><lastmod>{{ $pg->updated_at?->toAtomString() ?? now()->toAtomString() }}</lastmod><changefreq>monthly</changefreq><priority>0.60</priority></url>
    @endforeach
</urlset>
