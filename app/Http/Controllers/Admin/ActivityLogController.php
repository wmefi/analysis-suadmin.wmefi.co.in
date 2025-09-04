<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\User;
use App\Models\SurveyDetails;
use App\Models\LoginActivityLog;
use DB;
use App\Models\MapSurvey;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    public function activityList()
    {
        $surveys = SurveyDetails::select(['survey_id', 'survey_name'])->orderBy('survey_name', 'ASC')->get();
        $doctors = User::all(['id','name']);

        return view('admin.activity_log.logList')->with(['surveys' => $surveys, 'doctors' => $doctors]);
    }

    public function getDoctorName($survey_id) {

        if($survey_id)
        {
            $doctorname = MapSurvey::join('users', 'survey_mapping.user_id', '=', 'users.id')
            ->select('survey_mapping.*', 'users.name')
            ->where('survey_mapping.survey_id', $survey_id)
            ->get();
            //dd("hi",$doctorname);
            return view('admin.activity_log.doctorName', compact('doctorname'));
        }
        else
        {
            $doctors = User::all(['id','name']);
            //dd("hello",$doctors);
            return view('admin.activity_log.Sdoctorname', ['doctors' => $doctors]);
        }

    }



    public function FilterSurveyDoctorsTableData(Request $request)
    {
       
        $startDate = date('Y-m-d 00:00:00', strtotime($request->start_date));

        $endDate = date('Y-m-d 23:59:59', strtotime($request->end_date));
        

            if($request->survey_id && $request->user_id)
            {
                // dd($request->user_id);
                $logs = MapSurvey::select('survey_mapping.*', 'users.name','survey_details.survey_name')
                    ->join('users', 'survey_mapping.user_id', '=', 'users.id')
                    ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                    ->where('survey_mapping.survey_id', $request->survey_id)
                    ->where('survey_mapping.user_id', $request->user_id)
                    ->whereBetween('survey_mapping.updated_at', [$startDate, $endDate]);
                    // ->get();

                    // dd($logs);
            }
            elseif($request->survey_id)
            {

                $logs = MapSurvey::select('survey_mapping.*', 'users.name', 'survey_details.survey_name')
                    ->join('users', 'survey_mapping.user_id', '=', 'users.id')
                    ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                    ->where('survey_mapping.survey_id', $request->survey_id)
                    ->whereBetween('survey_mapping.updated_at', [$startDate, $endDate]);
                    // ->get();
            }
            elseif($request->user_id)
            {

                $logs = MapSurvey::join('users', 'survey_mapping.user_id', '=', 'users.id')
                        ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                        ->where('survey_mapping.user_id', $request->user_id)
                        ->select('survey_mapping.*', 'users.name', 'survey_details.survey_name')
                        ->whereBetween('survey_mapping.updated_at', [$startDate, $endDate]);
                        // ->get();

            }else{
                $logs = [];
            }

        return DataTables::of($logs)
                            ->filter(function ($query) use ($request) {
                                if($request->get('survey_id') != "" && $request->get('keyword') != ""){
                                    $query->where('users.name', 'like', "%{$request->get('keyword')}%");
                                }

                            })
                            ->editColumn('ip_address', function ($logs) use ($request){
                                if($logs->ip_address){
                                    return '<a href="https://whatismyipaddress.com/ip/' .$logs->ip_address. '" target="_blank" style="color:#6d6b77;">'.$logs->ip_address.'</a>';
                                }
                            })
                            ->escapeColumns([])
                            ->addIndexColumn()
                            ->make(true);
    }
    
    public function getLoginHistory(){
        return view('admin.login_history.loginHistoryList');
    }

    public function loginHistoryDataTableData(Request $request) {

        $loginhistory = LoginActivityLog::select('login_activity_log.*', 'users.name')
                        ->join('users', 'login_activity_log.user_id', '=', 'users.id');

        return DataTables::of($loginhistory)
                            ->filter(function ($query) use ($request) {

                                if ($request->has('keyword')) {
                                    $query->where(function ($query) use ($request) {
                                        // Filter on related models using whereHas
                                        $query->whereHas('getUser', function ($query) use ($request) {
                                            $query->where('name', 'like', "%{$request->get('keyword')}%");
                                        });

                                    });
                                }

                            })
                            ->editColumn('ip_address', function ($loginhistory) use ($request){
                                if($loginhistory->ip_address){
                                    return '<a href="https://whatismyipaddress.com/ip/' .$loginhistory->ip_address. '" target="_blank" style="color:#6d6b77;">'.$loginhistory->ip_address.'</a>';
                                }
                            })
                            ->addIndexColumn()
                            ->escapeColumns([])
                            ->make(true);
    }
}
