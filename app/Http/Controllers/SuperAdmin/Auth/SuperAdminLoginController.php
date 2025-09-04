<?php

namespace App\Http\Controllers\SuperAdmin\Auth;

use App\Http\Controllers\SuperAdmin\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Support\Facades\Auth;

class SuperAdminLoginController extends Controller
{    
    public function __construct()
    {
        config([                
            'activitylog.database_connection' => 'super_mysql'            
        ]);
    }
    
    public function showLoginForm()
    {
        if (Auth::guard('su_admin')->check()) {
            return redirect(route('suadmin.dashboard'));
        }

        return view('super_admin.auth.login');
    }

    public function login(Request $request)
    {   
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'email.required' => 'Email field is required',
            'password.required' => 'Password field is required'  
        ]);
        
        if (Auth::guard('su_admin')->attempt($credentials)) {            
            $user = auth("su_admin")->user();
            
            activity('login')
                ->performedOn((new \App\Models\SuperAdmin\SuperAdmin))
                ->causedBy($user)
                ->withProperties(['id' => $user->id, 'name' => $user->name,
                                  'ip_address' => $_SERVER['REMOTE_ADDR'], 'user_agent' => $_SERVER['HTTP_USER_AGENT']])
                ->tap(function(Activity $activity) use($user) {
                    $activity->event = 'login';
                    $activity->subject_id = $user->id;
                })
                ->log('Login');
            
            return redirect()->route('suadmin.dashboard');
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = auth("su_admin")->user();
        activity('logout')
            ->performedOn((new \App\Models\SuperAdmin\SuperAdmin))
            ->causedBy($user)
            ->withProperties([
                'id' => $user->id, 'name' => $user->name,
                'ip_address' => $_SERVER['REMOTE_ADDR'], 
                'user_agent' => $_SERVER['HTTP_USER_AGENT']
            ])
            ->tap(function(Activity $activity) use($user) {
                $activity->event = 'logout';            
                $activity->subject_id = $user->id;
            })
            ->log('Logout');
        
        Auth::guard('su_admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('suadmin.login');
    }

}
