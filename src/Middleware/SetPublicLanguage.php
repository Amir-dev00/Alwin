<?php

namespace App\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SetPublicLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $language = $request->query('lang');

        if (in_array($language, ['fa', 'en'], true)) {
            $request->session()->put('public_language', $language);
        }

        return $next($request);
    }
}
