<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset
xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    @foreach($seopages as $seopagesrc)
    <url>
        <loc>{{ ($seopagesrc->slug=='home')?url('/'):url($seopagesrc->slug) }}</loc>
        <lastmod>{{ $seopagesrc->updated_at->format('c') }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach

    @foreach($pages as $page)
    <url>
        <loc>{{ url($page->slug) }}</loc>
        <lastmod>{{ $page->updated_at->format('c') }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach

    @foreach($categories as $category)
    <url>
        <loc>{{ url('products/'.$category->slug) }}</loc>
        <lastmod>{{ $category->updated_at->format('c') }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($products as $product)
    <url>
        <loc>{{ url('product/'.$product->slug) }}</loc>
        <lastmod>{{ $product->updated_at->format('c') }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    @endforeach

    @foreach($blogs as $blog)
    <url>
        <loc>{{ url('blog/'.$blog->slug) }}</loc>
        <lastmod>{{ $blog->updated_at->format('c') }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.6</priority>
    </url>
    @endforeach

</urlset>