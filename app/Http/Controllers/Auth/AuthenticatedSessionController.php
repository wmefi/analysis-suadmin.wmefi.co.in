<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Activitylog\Contracts\Activity;
use Hash;
use App\Models\User;
use Carbon\Carbon;
use App\Models\LoginActivityLog;
use Session;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        if (Auth::guard('web')->check()) {            
            return redirect(route('landingPage'));
        }
        
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
       
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        $charid = strtoupper(md5(uniqid(rand(), true)));
        $hyphen = chr(45); // "-"
        $uuid = chr(123) // "{"
                . substr($charid, 0, 8) . $hyphen
                . substr($charid, 8, 4) . $hyphen
                . substr($charid, 12, 4) . $hyphen
                . substr($charid, 16, 4) . $hyphen
                . substr($charid, 20, 12)
                . chr(125); // "}"
        $GUID = trim($uuid, "{}");

        
        $logData  = array();
            $logData['user_id'] = auth()->user()->id;
            $logData['log_name'] = "default";
            $logData['description'] = "login";
            $logData['activity_guid'] = $GUID;
            $logData['subject_type'] = "App\User";
            $logData['login_datetime'] = date('Y-m-d H:i:s');
            $logData['ip_address'] = $_SERVER['REMOTE_ADDR'];
            $logData['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
            
            $insertData = LoginActivityLog::create($logData);
            if($insertData){
               Session::put('activity_guid', $insertData->activity_guid); 
            }
        

        if($user)
        {
            if(auth()->user()->registration_complete == 1)
            {
                return redirect('/landingPage');
            }
            return redirect('updateProfile/'. auth()->user()->token);
        }
            return redirect()->route('login')->with(['error' => 'Invalid login credentials!']);
        
        // return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $login_guid = session()->get('activity_guid');

        $updateLooutDateTime = LoginActivityLog::where('activity_guid', $login_guid)
                                                ->where('user_id', '=' , auth()->user()->id)
                                                ->where('logout_datetime', '=' , null)->first();
        if($updateLooutDateTime){
            $updateLooutDateTime->update(['logout_datetime' => date('Y-m-d H:i:s')]);
        }
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/landingPage');
    }
}
