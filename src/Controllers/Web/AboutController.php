<?php

namespace App\Controllers\Web;

use App\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->to(route('contact', $request->query()).'#about', 301);
    }
}
