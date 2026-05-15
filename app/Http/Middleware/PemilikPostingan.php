<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class PemilikPostingan
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $currentUser = Auth::user();
        $requestedPost = Post::findOrFail($request->id);

        if ($currentUser->id != $requestedPost->author) {
            return response()->json([
                'message' => 'You are not authorized to perform this action',
            ], 403);
        }

        return $next($request);
    }
}
