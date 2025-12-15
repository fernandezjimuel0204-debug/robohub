<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckApproved
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->status !== 'approved') {
            return redirect()->route('pending.approval');
        }

        return $next($request);
    }
}