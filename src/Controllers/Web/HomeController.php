<?php

namespace App\Controllers\Web;

use App\Controllers\Controller;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Project;
use App\Support\CustomerReviews;
use App\Support\Site;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(CustomerReviews $reviews): View
    {
        $page = Site::page('home');
        $featuredNumbers = [3, 8, 11];
        $featuredProducts = Product::query()->with(['imageClose', 'imageOpen'])
            ->where('status', 'published')->listed()
            ->whereIn('product_type', ['window', 'door_or_window'])
            ->whereIn('folder_number', $featuredNumbers)
            ->whereHas('imageClose')->whereHas('imageOpen')
            ->get()->keyBy('folder_number');

        return view('pages.home', [
            'page' => $page,
            'featuredProducts' => collect($featuredNumbers)->map(fn (int $number) => $featuredProducts->get($number))->filter(),
            'blocks' => $page?->blockMap() ?? [],
            'partners' => Partner::query()->with('image')->where('is_active', true)->orderBy('sort_order')->get(),
            'customerReviews' => $reviews->read(array_slice($reviews->files(true), 0, 18)),
            'reviewProjects' => Project::query()->where('status', 'published')->listed()->orderBy('sort_order')->get(['id', 'title']),
            'projects' => Project::query()->with('image')->where('status', 'published')->where('show_on_home', true)->orderBy('sort_order')->limit(3)->get(),
        ]);
    }
}
