<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\MapSurvey;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OtpController extends Controller
{
    public function verifyCaptcha(Request $request)
    {
          $host =  request()->getHost();

        if ($host == 'analysis20.wmefi.co.in') {
            return redirect('/login')->with('surveyclose_msg', 'This Link is currently disabled to login.');
        }
        $post = $request->all();

        $validator = Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/^[0-9]+$/'],
            'captchavalue' => 'required',
        ], [
            'mobile.required' => 'Mobile number is required.',
            'mobile.regex' => 'Mobile number must contain digits only.',
            'captchavalue.required' => 'Captcha number is required.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $mobile = $request->input('mobile');

            if ($mobile) {
                $length = strlen($mobile);

                if ($length < 10) {
                    $validator->errors()->add('mobile', 'Mobile number must be at least 10 digits.');
                } elseif ($length > 20) {
                    $validator->errors()->add('mobile', 'Mobile number must not exceed 20 digits.');
                }
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $captcha = Session::get('captcha');

        if (isset($post['captchavalue'])) {
            if ($post['captchavalue'] == $captcha) {

                $user = User::where('mobile', $request->get('mobile'))->first();

                if (is_null($user)) {
                    if ($post['mobile'] != '' && isset($post['mobile'])) {

                        $user = User::create([
                            'mobile' => $request->get('mobile')
                        ]);

                        if ($user->id) {
                            $user->token = $this->encodeId($user->id);
                            $user->save();
                        }
                    }
                }

                Auth::login($user);
                if (Auth::check()) {
                    $mappingExists = MapSurvey::where(['user_id' => $user->id, 'survey_id' => 1])->first();

                    if (is_null($mappingExists)) {
                        $survey = MapSurvey::Create(['user_id' => $user->id, 'survey_id' => 1, 'survey_status' => 'incomplete', 'payment_status' => 'pending']);
                        $survey->token = $this->encodeId($survey->id);
                        $survey->save();
                    }

                    return redirect('/updateProfile/' . auth()->user()->token);
                } else {
                    return redirect('/login');
                }
            } else {
                Session::flash('captcha_msg', 'CAPTCHA FAILED!!!');
                return redirect('/login');
            }
        } else {
            return redirect('/login');
        }
    }

    public function generateCaptcha()
    {
        $captcha = rand(1000, 9999);
        // $_SESSION["captcha"] = $captcha;
        session(['captcha' => $captcha]);
        $im = imagecreatetruecolor(50, 24);
        $bg = imagecolorallocate($im, 22, 86, 165);
        $fg = imagecolorallocate($im, 255, 255, 255);


        // Give the image a blue background
        imagefill($im, 0, 0, $bg);

        // Print the captcha text in the image
        // with random position & size
        imagestring($im, 5, 7, 5,  $captcha, $fg);

        // VERY IMPORTANT: Prevent any Browser Cache!!
        header("Cache-Control: no-store, no-cache, must-revalidate");

        // The PHP-file will be rendered as image
        header('Content-type: image/png');

        // Finally output the captcha as
        // PNG image the browser
        imagepng($im);

        // Free memory
        imagedestroy($im);

    }



    public function mobileLogin()
    {
        if(Auth::check())
        {
            return back();
        }
        return view('auth.mobile_login');
    }
}
