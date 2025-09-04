<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectToAdminLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }
        else
        {
            config([
                'activitylog.default_auth_driver' => 'admin'
            ]);

            $prefix = Auth::guard('admin')->user()->user_prefix;

            // dd($prefix);
            if ($request->route()->getPrefix() != "/$prefix") {
                return redirect("/$prefix/dashboard");
            }


        }
        return $next($request);
    }
}
