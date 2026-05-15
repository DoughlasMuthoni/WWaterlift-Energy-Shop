<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url><loc>{{ url('/') }}</loc><changefreq>daily</changefreq><priority>1.0</priority></url>
    <url><loc>{{ url('/products') }}</loc><changefreq>daily</changefreq><priority>0.9</priority></url>
    <url><loc>{{ url('/about') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ url('/contact') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ url('/privacy-policy') }}</loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
    <url><loc>{{ url('/terms') }}</loc><changefreq>yearly</changefreq><priority>0.3</priority></url>
    <url><loc>{{ url('/shipping-policy') }}</loc><changefreq>yearly</changefreq><priority>0.4</priority></url>
    <url><loc>{{ url('/refund-policy') }}</loc><changefreq>yearly</changefreq><priority>0.4</priority></url>
    <url><loc>{{ url('/return-policy') }}</loc><changefreq>yearly</changefreq><priority>0.4</priority></url>

    @foreach($categories as $category)
    <url>
        <loc>{{ url('/products?category=' . $category->slug) }}</loc>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($products as $product)
    @if($product->category)
    <url>
        <loc>{{ url('/products/' . $product->category->slug . '/' . $product->slug) }}</loc>
        <lastmod>{{ $product->updated_at->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endif
    @endforeach

</urlset>
