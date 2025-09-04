<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectToSuperAdminLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('su_admin')->check()) {
            return redirect()->route('suadmin.login'); 
        }
        else
        {
            config([                
                'activitylog.database_connection' => 'super_mysql',
                'activitylog.default_auth_driver' => 'su_admin'
            ]);
        }
        
        return $next($request);
    }
}
