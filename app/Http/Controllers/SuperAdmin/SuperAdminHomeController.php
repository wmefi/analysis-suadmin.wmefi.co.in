<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\SuperAdmin\Controller;
use App\Models\AsmtMapResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AssessmentInfo;
use App\Models\User;
use App\Models\SuperAdmin\SuperActivityLog;
use App\Models\SuperAdmin\MasterAsmtMap;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class SuperAdminHomeController extends Controller
{
    public function index()
    {
        return view('super_admin.dashboard');
    }

    public function activityLog(Request $request) {
        if ($request->ajax())
        {
            $logList = SuperActivityLog::orderBy("created_at", "desc")->get();

            return Datatables::of($logList)
                ->addIndexColumn()
                ->editColumn('subject_type', function($log) {
                    return last(explode("\\", $log->subject_type));
                })
                ->editColumn('causer_id', function($log) {
                    return $log->getCauser->name ?? "";
                })
                ->editColumn('created_at', function($log) {
                    return date("Y-m-d H:i:s A", strtotime($log->created_at));
                })
                ->make(true);
        }

        return view('super_admin.super_activity_log.logList');
    }

}
