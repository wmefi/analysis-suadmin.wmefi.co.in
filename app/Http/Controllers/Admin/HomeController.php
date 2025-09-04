<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use App\Models\AdminActivityLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Models\State;
use App\Models\Specialty;
use App\Models\Profession;
use App\Models\SurveyDetails;
use App\Models\SurveyAnswers;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $doctors_count = User::count();
        $surveys_count = SurveyDetails::count();

        $totalSurveysCompletedCount = SurveyAnswers::join('survey_mapping', function ($join) {
            $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                 ->where('survey_mapping.survey_status', '=', 'complete')
                 ->on('survey_answers.survey_id', '=', 'survey_mapping.survey_id');
          })
          ->count();

        $surveysCompletedTodayCount = SurveyAnswers::join('survey_mapping', function ($join) use ($today) {
        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                ->where('survey_mapping.survey_status', '=', 'complete')
                ->on('survey_answers.survey_id', '=', 'survey_mapping.survey_id');
        $join->whereDate('survey_answers.survey_end_date', $today);
        })
        ->count();

          $formattedDate = $today->toDateString();

          $currentTime = Carbon::now();
  
          $formattedTime = $currentTime->toTimeString();
  
  
          $surveyWiseCount = SurveyAnswers::select('survey_details.survey_name', DB::raw('count(*) as completed_count'))
            ->join('survey_mapping', function ($join) use ($today) {
              $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                   ->where('survey_mapping.survey_status', '=', 'complete')
                   ->on('survey_answers.survey_id', '=', 'survey_mapping.survey_id');
              $join->whereDate('survey_answers.survey_end_date', $today);
            })
            ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
            ->groupBy('survey_details.survey_name') 
            ->get();


        return view('admin.dashboard', compact('totalSurveysCompletedCount', 'surveysCompletedTodayCount', 'surveyWiseCount'));
    }

}
