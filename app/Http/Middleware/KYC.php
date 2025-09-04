<?php

namespace App\Http\Middleware;

use Closure;
use App\Http\Middleware\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\MapSurvey;
use App\Models\User;


use Symfony\Component\HttpFoundation\Response;

class KYC
{
    public function handle($request, Closure $next)
    {
        $expiry = Carbon::now()->subDays(45)->endOfDay();
        $activeSurveys = MapSurvey::where('user_id', auth()->user()->id)
                                    ->where('survey_status','incomplete')
                                    ->whereBetween('created_at', [$expiry, Carbon::now()])->get();
        $completedSurveys = MapSurvey::where('user_id', auth()->user()->id)
                                       ->where('survey_status','complete')->get();
        if(auth()->check())
        {
            // if (auth()->user()->registration_complete == 0) {
            //     return redirect('/update_profile/'. auth()->user()->token);
            // }
            if ( auth()->user()->registration_complete == 0 && count($activeSurveys) >= 1) {

                return redirect('/update_profile/'. auth()->user()->token);
            }
            else if(count($activeSurveys) == 0 && count($completedSurveys) == 0) {
                return response()->view('expiry_survey', ['surveyData' => "surveyData"]);
            }
            else if(count($activeSurveys) == 0 && count($completedSurveys) >= 1) {
                return $next($request);
            }
            else if(count($completedSurveys) >= 1)
            {
                return $next($request);
            }
        }

        return $next($request);
    }
}
