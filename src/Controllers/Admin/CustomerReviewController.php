<?php

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Support\CustomerReviews;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

final class CustomerReviewController extends Controller
{
    public function index(Request $request, CustomerReviews $reviews): View
    {
        abort_unless(auth()->user()?->isEditor(), 403);

        $published = $request->query('status') === 'published';
        $files = $reviews->files($published);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator(
            $reviews->read(array_slice($files, ($page - 1) * 25, 25)),
            count($files),
            25,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('admin.reviews.index', compact('items', 'published'));
    }

    public function update(Request $request, string $review, CustomerReviews $reviews): RedirectResponse
    {
        abort_unless(auth()->user()?->isEditor(), 403);

        $published = $request->validate(['status' => 'required|in:pending,published'])['status'] === 'published';
        $changed = $reviews->move($review, $published);

        return back()->with($changed ? 'success' : 'error', $changed
            ? ($published ? 'نظر منتشر شد.' : 'نظر از سایت برداشته شد.')
            : 'وضعیت نظر تغییر نکرد. فهرست را دوباره بررسی کنید.');
    }
}
