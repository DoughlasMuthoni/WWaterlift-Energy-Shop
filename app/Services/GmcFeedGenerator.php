<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class GmcFeedGenerator
{
    public function generate(): string
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $xml = new \SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"></rss>'
        );

        $channel = $xml->addChild('channel');
        $channel->addChild('title', 'Waterlift Energy Limited');
        $channel->addChild('link', config('app.url'));
        $channel->addChild('description', 'Water and energy solutions — Kenya');

        foreach ($products as $product) {
            $item = $channel->addChild('item');
            $g = 'http://base.google.com/ns/1.0';

            $item->addChild('g:id', htmlspecialchars($product->sku), $g);
            $item->addChild('g:title', htmlspecialchars($product->name), $g);

            $desc = $product->short_description ?: strip_tags($product->description ?? '');
            $desc = mb_substr($desc, 0, 5000);
            $item->addChild('g:description', htmlspecialchars($desc), $g);

            $item->addChild('g:link', url("/products/{$product->category->slug}/{$product->slug}"), $g);

            if ($product->primary_image_path) {
                $item->addChild('g:image_link', url(Storage::url($product->primary_image_path)), $g);
            }

            $item->addChild('g:price', number_format($product->compare_at_price ?? $product->price, 2) . ' KES', $g);
            if ($product->hasDiscount()) {
                $item->addChild('g:sale_price', number_format($product->price, 2) . ' KES', $g);
            }
            $item->addChild('g:availability', $product->stock_status === 'in_stock' ? 'in stock' : 'out of stock', $g);
            $item->addChild('g:condition', 'new', $g);

            if ($product->brand) {
                $item->addChild('g:brand', htmlspecialchars($product->brand), $g);
            }

            $item->addChild('g:mpn', htmlspecialchars($product->sku), $g);
            $item->addChild(
                'g:product_type',
                htmlspecialchars('Water & Energy > ' . $product->category->name),
                $g
            );
        }

        $feedXml = $xml->asXML();
        Cache::put('gmc_feed', $feedXml, now()->addHours(24));

        return $feedXml;
    }

    public function getCached(): ?string
    {
        return Cache::get('gmc_feed');
    }
}
