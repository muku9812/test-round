<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AgeCheckMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $age = $request->input('age');

        if ($age < 18) {
            session()->flash('error', 'You must be 18 or older to access this page.');
            return redirect()->route('denied');
        }

        return $next($request);
    }
}
