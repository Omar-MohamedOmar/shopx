<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckKycStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('web')->user();
        $status = $user->kyc?->status;

        if (in_array($status, ['pending', 'rejected', null])) {
            return redirect()->route('vendor.dashboard');
        }

        if ($status === 'approved') {
            return $next($request);
        }

        return abort(403);
    }
}
