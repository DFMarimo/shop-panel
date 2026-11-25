<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    private const PROFILE_EDIT_ROUTE = 'profile.edit';

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || (!blank($user->name) && !blank($user->last_name))) {
            return $next($request);
        }

        $message = 'لطفا ابتدا نام و نام خانوادگی خود را تکمیل کنید.';

        if ($request->is('api/*')) {
            return response()->json([
                'message' => $message,
                'profile_complete' => false,
            ], 409);
        }

        if (Route::has(self::PROFILE_EDIT_ROUTE) && !$request->routeIs(self::PROFILE_EDIT_ROUTE)) {
            return redirect()
                ->route(self::PROFILE_EDIT_ROUTE)
                ->with('warning', $message);
        }

        return back()->with('warning', $message);
    }
}
