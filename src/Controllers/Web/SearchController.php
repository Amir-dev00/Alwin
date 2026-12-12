<?php

namespace App\Controllers\Web;

use App\Controllers\Controller;
use App\Models\Article;
use App\Models\Product;
use App\Models\Project;
use App\Support\PublicLanguage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $input = $request->query('q');
        $query = is_string($input) ? Str::limit(trim($input), 80, '') : '';
        $terms = array_slice(preg_split('/\s+/u', $this->normalize($query), -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 6);
        $groups = [];

        if ($terms !== []) {
            $productQuery = Product::query()->where('status', 'published')->listed()->orderBy('sort_order');
            $articleQuery = Article::query()->published()->listed()->latest('published_at');
            $productResults = PublicLanguage::english()
                ? $productQuery->get(['name', 'slug', 'product_type', 'folder_number'])
                : $this->matching($productQuery, ['name', 'slug', 'short_description'], $terms)->limit(8)->get(['name', 'slug']);
            $articleResults = PublicLanguage::english()
                ? $articleQuery->get(['id', 'title', 'slug'])
                : $this->matching($articleQuery, ['title', 'slug', 'excerpt'], $terms)->limit(8)->get(['title', 'slug']);

            $products = $productResults->map(fn (Product $product) => [
                'title' => PublicLanguage::english() ? PublicLanguage::productName($product->name, (string) $product->product_type, (int) $product->folder_number) : $product->name,
                'url' => route('products', ['q' => $product->name], absolute: false).'#product-catalog',
                'original' => false,
                'source' => $product->name,
            ]);

            $projects = $this->matching(Project::query()->where('status', 'published')->listed(), ['title', 'slug', 'summary', 'location'], $terms)
                ->orderBy('sort_order')->limit(8)->get(['title', 'slug'])
                ->map(fn (Project $project) => [
                    'title' => $project->title,
                    'url' => route('projects.show', $project, absolute: false),
                    'original' => true,
                ]);

            $articles = $articleResults->map(fn (Article $article) => [
                'title' => PublicLanguage::english() ? (PublicLanguage::article($article->id)[0] ?? $article->title) : $article->title,
                'url' => route('articles.show', $article, absolute: false),
                'original' => false,
                'source' => $article->title,
            ]);

            if (PublicLanguage::english()) {
                $matches = function (array $result) use ($terms): bool {
                    $text = $this->normalize($result['title'].' '.$result['source']);

                    return collect($terms)->every(fn (string $term) => str_contains($text, $term));
                };
                $products = $products->filter($matches)->take(8);
                $articles = $articles->filter($matches)->take(8);
            }

            $systems = collect([
                ['درب آکاردئونی', 'Folding Doors', 'folding bifold folding doors آکاردئونی تاشو', '/#folding-system'],
                ['لیفت اند اسلاید', 'Lift & Slide', 'lift slide sliding لیفت اسلاید کشویی', '/#lift-slide-system'],
                ['نمای کرتین‌وال', 'Curtain Wall', 'curtain wall facade نما کرتین وال', '/#curtain-wall-system'],
            ])->filter(function (array $system) use ($terms): bool {
                $haystack = $this->normalize(implode(' ', array_slice($system, 0, 3)));

                return collect($terms)->every(fn (string $term) => str_contains($haystack, $term));
            })->map(fn (array $system) => [
                'title' => PublicLanguage::text($system[0], $system[1]),
                'url' => $system[3],
                'original' => false,
            ]);

            $groups = [
                PublicLanguage::text('محصولات و سیستم‌ها', 'Products and systems') => $systems->concat($products),
                PublicLanguage::text('پروژه‌ها', 'Projects') => $projects,
                PublicLanguage::text('مقالات', 'Articles') => $articles,
            ];
        }

        return view('pages.search', compact('query', 'groups'));
    }

    private function matching(Builder $query, array $fields, array $terms): Builder
    {
        foreach ($terms as $term) {
            $query->where(function (Builder $query) use ($fields, $term): void {
                foreach ($fields as $field) {
                    $query->orWhereRaw("instr(lower(replace(replace(replace($field, 'ي', 'ی'), 'ك', 'ک'), '‌', ' ')), ?) > 0", [$term]);
                }
            });
        }

        return $query;
    }

    private function normalize(string $value): string
    {
        return mb_strtolower(strtr($value, ['ي' => 'ی', 'ك' => 'ک', '‌' => ' ']));
    }
}
