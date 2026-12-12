<?php

namespace App\Support;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use Illuminate\Support\Facades\Cache;

final class PublicCatalog
{
    public static function products(): array
    {
        return Cache::remember(SiteCache::KEYS[1], 30, function () {
            $products = Product::query()
                ->with(['category', 'imageClose', 'imageOpen'])
                ->where('status', 'published')
                ->listed()
                ->orderBy('sort_order')
                ->get()
                ->map->toPublicArray()
                ->values();

            $categories = ProductCategory::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->pluck('name');

            return [
                'schema_version' => '1.1',
                'summary' => [
                    'product_count' => $products->count(),
                    'categories' => $categories,
                ],
                'products' => $products,
            ];
        });
    }

    public static function projects(): array
    {
        return Cache::remember(SiteCache::KEYS[2], 30, function () {
            $projects = Project::query()
                ->with('image')
                ->where('status', 'published')
                ->listed()
                ->orderBy('sort_order')
                ->get()
                ->map->toPublicArray()
                ->values();

            return [
                'projects' => $projects,
                'project_count' => $projects->count(),
            ];
        });
    }
}
