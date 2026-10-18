<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Normalize the path so this works whether the app is served from the
        // domain root or a sub-directory (e.g. /ProDo/penews/public).
        $path = '/'.ltrim($request->path(), '/');
        $isAdmin = (bool) preg_match('#(^|/)admin($|/)#', $path);
        $isHealth = $path === '/up' || str_ends_with($path, '/up');
        $isDebugbar = str_contains($path, '_debugbar');

        if ($request->isMethod('GET') && ! $isAdmin && ! $isHealth && ! $isDebugbar) {
            $redirect = Redirect::where('old_url', $path)
                ->where('is_active', true)
                ->first();

            if ($redirect) {
                $redirect->increment('hits');

                return redirect($redirect->new_url, $redirect->status_code);
            }
        }

        return $next($request);
    }
}
