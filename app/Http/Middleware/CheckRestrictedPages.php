<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckRestrictedPages
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $page = $request->route('page');

        $restricted = DB::table('restricted_pages')
            ->where('page', $page)
            ->first();

        if ($restricted) {
            return redirect()->away($restricted->redirectTo);
        }

        return $next($request);
    }
}
