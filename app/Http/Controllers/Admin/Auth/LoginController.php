<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Contracts\Activity;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect(route('admin.dashboard'));
        }

        return view('admin.auth.login');
    }

    public function login(Request $request, $guard = null)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'email.required' => 'Email field is required',
            'password.required' => 'Password field is required'
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            if(Auth::guard('admin')->user()->user_prefix == "coordinator"){
            }
            else
            {
                $user = auth("admin")->user();
                activity('login')
                    ->performedOn((new \App\Models\Admin))
                    ->causedBy($user)
                    ->withProperties(['id' => $user->id, 'name' => $user->name,
                                    'ip_address' => $_SERVER['REMOTE_ADDR'], 'user_agent' => $_SERVER['HTTP_USER_AGENT']])
                    ->tap(function(Activity $activity) use($user) {
                        $activity->event = 'login';
                        $activity->subject_id = $user->id;
                    })
                    ->log('Login');

                return redirect()->route('admin.dashboard');
            }
            
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = auth("admin")->user();
        activity('logout')
            ->performedOn((new \App\Models\Admin))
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

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

}
