<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SurveyDetails;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Admin\Exports\SurveyAllDoctorsExport;
use App\Models\SurveyAnswers;
use App\Models\User;
use App\Http\Controllers\Admin\Exports\SurveyCompletedExport;
use App\Http\Controllers\Admin\Exports\surveysListExport;
use App\Http\Controllers\Admin\Exports\SurveyDoctorsExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\MapSurvey;
use Barryvdh\DomPDF\Facade as PDF;


class SurveyController extends Controller
{
    public function surveyDetailsList(Request $request, $token=false)
    {
        if ($request->ajax()) {

            $surveyDetailsList = SurveyDetails::query();

            return Datatables::of($surveyDetailsList)
                ->addIndexColumn()
                ->addColumn('action', function($surveyDetailsList){

                    $edit = '<a href="/admin/surveyDetailsList/'.$surveyDetailsList->token.'"><button type="button" class=" btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/admin/deleteSurveyDetails/'.$surveyDetailsList->token.'" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm survey_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        if($token)
        {
            $surveyDetailsData = SurveyDetails::where(['token' => $token])->first();

            return view('admin.manage_survey_details.editSurveyDetails')->with('surveyDetailsData',$surveyDetailsData);
        }
        return view('admin.manage_survey_details.surveyDetailsList');
    }

    public function addSurveyDetails()
    {

        return view('admin.manage_survey_details.addSurveyDetails');
    }

    public function validator(array $data, Request $request) {

        $array = [
            'survey_name' => 'required|string|unique:survey_details',
            'survey_guid' => 'required|string|unique:survey_details',
            'survey_start_date' => 'required',
            'survey_end_date' => 'required',
            'survey_description' => 'required'
        ];

        if ($request->method() == "PUT") {
            $array['survey_name'] = 'required|string|unique:survey_details,survey_name,'.$data['survey_id'].',survey_id';
            $array['survey_guid'] = 'required|string|unique:survey_details,survey_guid,'.$data['survey_id'].',survey_id';
            $array['survey_start_date'] = 'required';
            $array['survey_end_date'] = 'required';
            $array['survey_description'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'survey_name' => 'Survey Name',
            'survey_guid' => 'Survey Link',
            'survey_end_date' => 'Survey End Date',
            'survey_start_date' => 'Survey Start Date',
            'survey_description' => 'Survey Description'
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addUpdateSurveyDetails(Request $request, $token=false)
    {
        if ($request->method() == "PUT") {
            $updateSurveyDetails = SurveyDetails::where(['token' => $token])->first();

            $post = $request->all();
            $post['survey_id'] = $updateSurveyDetails->survey_id;

            $this->validator($post, $request)->validate();

            $updateSurveyDetails->update($post);
            \Session::flash("success", "Survey Details updated successfully");
        }
        else{

            $post = $request->all();

            $this->validator($post, $request)->validate();

            $data = SurveyDetails::create($post);

            if ($data->survey_id) {
                $data->token = $this->encodeId($data->survey_id);
                $data->save();

                \Session::flash("success", "Survey Details created successfully.");
            }

        }
        return redirect()->route('surveyDetailsList');
    }

    public function deleteSurveyDetails($token) {

        $id = $this->decodeId($token);

        $deleteSurveyDetails = SurveyDetails::destroy($id);

        \Session::flash("success", "Survey Details deleted succesfully.");
        return redirect()->route('surveyDetailsList');
    }

    public function surveyDoctorsList() {
        $surveys = SurveyDetails::select(['survey_id', 'survey_name'])->get();
        return view('admin.manage_survey_details.surveyDoctorsList', ['surveys' => $surveys]);
    }

    protected function allSurveyDrsExportFormValidate(array $fun, Request $request) {
        return validator::make($fun, [
                    'survey_id1' => 'required'
                        ], [
                    "survey_id1.required" => "select survey to export the list."
        ]);
    }

    protected function exportValidator(array $fun, Request $request) {
        return validator::make($fun, [
                    'survey_id' => 'required',
                    'end_date' => 'nullable|after_or_equal:start_date'
                        ], [
                    "survey_id.required" => "select survey to export the list."
        ]);
    }

    public function exportAllDoctorsSurvey(Request $request) {
        $post = $request->all();

        $this->allSurveyDrsExportFormValidate($post, $request)->validate();
        $surveyName = SurveyDetails::select('survey_guid')->where('survey_id', $request->survey_id1)->first();

        $surveyAnswers = SurveyAnswers::where('survey_id', $request->survey_id1)->count();

        //check if survey answers count is 0
        if($surveyAnswers == 0)
        {
            session()->flash('error', 'No records to export.');
            return redirect()->back();
        }

        // return Excel::download(new SurveyAllDoctorsExport($request->all()), 'All_Mapped_Drs_List_Of_Survey_' . $surveyName->survey_guid . date('_d-m-Y_hia') . '.xlsx');

        return Excel::download(new SurveyAllDoctorsExport($request->all()), 'All_Mapped_Drs_List_Of_Survey_' . date('_d-m-Y_hia') . '.xlsx');
    }


    public function exportSurveyDoctors(Request $request) {
        $post = $request->all();
        $this->exportValidator($post, $request)->validate();
        $surveyName = SurveyDetails::select('survey_guid','questions')->where('survey_id', $request->survey_id)->first();

        $surveyAnswers = SurveyAnswers::where('survey_id', $request->survey_id)->count();

        // Check if survey questions are empty
        if (is_null($surveyName->questions)) {
            session()->flash('warning', 'Something went wrong!');
            return redirect()->back();
        }

        //check if survey answers count is 0
        if($surveyAnswers == 0)
        {
            session()->flash('error', 'No records to export.');
            return redirect()->back();
        }
        return Excel::download(new SurveyDoctorsExport($request->all()), 'Doctors_List_Of_Survey_' . $surveyName->survey_guid . date('_d-m-Y_hia') . '.xlsx');
    }

    public function SurveyDoctorsTableData(Request $request)
    {

        if ($request->ajax()) {

            $surveyList = SurveyAnswers::select(['survey_answers.id','survey_answers.user_id',
            'survey_answers.survey_id'])
            ->orderBy('survey_answers.survey_end_date', 'asc');


            return Datatables::of($surveyList->with('getUser'))

            ->filter(function ($query) use ($request) {
                if (intval($request->get('survey_id'))) {
                    // $query->whereRaw('survey_answers.survey_id = ' . $request->get('survey_id'))
                    $query->where('survey_answers.survey_id', $request->get('survey_id'))
                        ->join('survey_mapping', function($join)use($request) {
                        $join->on('survey_answers.user_id', '=', 'survey_mapping.user_id')
                        ->where('survey_mapping.survey_status','=','complete')
                        // ->where('survey_mapping.survey_id','=',$request->get('survey_id'));
                        ->where('survey_mapping.survey_id', $request->get('survey_id'));
                    });

                }

                if ($request->has('keyword')) {
                    $query->where(function ($query) use ($request) {
                        // Filter on related models using whereHas
                        $query->whereHas('getUser', function ($query) use ($request) {
                            $query->where('email', 'like', "%{$request->get('keyword')}%");
                        });

                        $query->orwhereHas('getUser', function ($query) use ($request) {
                            $query->where('name', 'like', "%{$request->get('keyword')}%");
                        });

                    });
                }


            })
                ->addIndexColumn()
                ->editColumn('name', function($doctor) {
                    return $doctor->getUser->name;
                })
                ->addColumn('email', function($doctor) {
                    return $doctor->getUser->email;
                })
                ->addColumn('profession', function($doctor) {
                    return $doctor->getUser->profession;
                })
                ->addColumn('address', function($doctor) {
                    return $doctor->getUser->address;
                })
                ->addColumn('mobile', function($doctor) {
                    return $doctor->getUser->mobile;
                })
                ->addColumn('action', function ($doctor) use ($request) {
                            $return='';$pan='';$cheque='';$visiting='';

                            if(isset($doctor->getUser->pan_copy)){
                                $return .= $pan='<a href="/admin/downloadDocuments/pan_copy/' . $doctor->getUser->pan_copy . '" target="_blank"><button type="button" class="btn btn-sm btn-primary" title="View PAN">PAN</button></a>&nbsp;';
                            }
                            if(isset($doctor->getUser->cancelled_cheque)){
                                $return .= $cheque ='<a href="/admin/downloadDocuments/cancelled_cheque/' .  $doctor->getUser->cancelled_cheque . '" target="_blank"><button type="button" class="btn btn-sm btn-success" title="View Cheque">Cheque</button></a>&nbsp;';
                            }
                            if(isset($doctor->getUser->visiting_card)){
                                $return .= $visiting ='<a href="/admin/downloadDocuments/visiting_card/' .  $doctor->getUser->visiting_card . '" target="_blank"><button type="button" class="btn btn-sm btn-info" title="View Visiting">Visiting Card</button></a>';
                            }
                            if($request->get('survey_id')){
                                $return .= '<a href="/admin/printExamSurvey/' . $request->get('survey_id') .'/'.$doctor->user_id. '">
                                            <button type="button" class="btn btn-sm btn-primary" title="View Exam Survey">Exam Survey</button></a>';
                                $return .= '<a href="/admin/printagreement/' . $request->get('survey_id').'/'.$doctor->user_id. '">
                                            <button type="button" class="btn btn-sm btn-danger" title="View Agreement">Agreement</button></a>';
                                $return .= '<a href="/admin/skipAgreementSign/' . $request->get('survey_id').'/'.$doctor->user_id. '">
                                            <button type="button" class="btn btn-sm btn-info" title="View Skip Sign" target="_blank">Skip Sign</button></a>';
                            }

                            if(isset($doctor->getUser->gst_invoice)){
                                $return .= $docs='<a href="/admin/downloadDocuments/gst_invoice/' . $doctor->getUser->gst_invoice . '" target="_blank">
                                <button type="button" class="btn btn-sm btn-primary" title="GST In">GST In</button></a>&nbsp;';
                            }

                            $return .= $docs='<a href="/admin/downloadKycDocs/' . $doctor->getUser->token . '" target="_blank">
                                <button type="button" class="btn btn-sm btn-warning" title="KYC Docs">KYC Docs</button></a>&nbsp;';

                            return $return;
                        })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.manage_survey_details.surveyDoctorsList');
    }

    protected function surveysCompletedtValidator(array $fun, Request $request) {
        return validator::make($fun, [
                    'start_date' => 'required',
                    'end_date' => 'required|after_or_equal:start_date'
                        ], [
                    "start_date.required" => "Select Start Date to Export",
                    "end_date.required" => "Select End Date to Export"
        ]);
    }

    public function surveysCompletedForm(Request $request)
    {
        return view('admin.manage_survey_details.surveysCompleted');
    }

    public function surveysCompleted(Request $request) {
        $post = $request->all();

        $this->surveysCompletedtValidator($post, $request)->validate();

        $surveyAnswers = SurveyAnswers::count();

        //check if survey answers count is 0
        if($surveyAnswers == 0)
        {
            session()->flash('error', 'No records to export.');
            return redirect()->back();
        }

        return Excel::download(new SurveyCompletedExport($request->all()), 'Completed_Surveys_By_Doctors_On' . date('_d-m-Y_hia') . '.xlsx');
    }

    public function surveysListExport() {

        $surveyData = SurveyDetails::get();

        // Check if survey details are empty
        if ($surveyData->isEmpty()) {
            session()->flash('error', 'No records to export.');
            return redirect()->back();

        }

        return Excel::download(new surveysListExport(), 'List_Of_Surveys_Uploaded_Till_Date' . date('_d-m-Y_hia') . '.xlsx');
    }

    public function downloadDocuments($dir, $filename)
    {
        try {
            if (auth('admin')->user()) {
                $division = config('app.division');
                $destinationPath = storage_path("app/public/$division/$dir/$filename");

                if (file_exists($destinationPath)) {
                    return response()->download($destinationPath);
                } else {
                    return response()->view('errors.404', [], 404);
                }
            } else {
                return response()->view('errors.500', [], 500);
            }
        } catch (\Exception $e) {
            \Log::error('Download error: ' . $e->getMessage());

            return response()->view('errors.500', [], 500);
        }
    }

    public function downloadKycDocs($tokan)
    {
        $FilePaths = User::select('name','pan_copy','cancelled_cheque','visiting_card','gst_invoice','optional_doc')->where('token', $tokan)->first();
        $isZipCreated = false;   //flag to check zip created or not
        $zip = new \ZipArchive();
        $fileName = 'KycFiles-Dr-'.$FilePaths->name.'.zip'; // Name of our archive to download


        $division = config('app.division');
        

        if ($zip->open(public_path($fileName), \ZipArchive::CREATE)== TRUE){
            if($FilePaths->pan_copy){
                $pan_file = storage_path("app/public/$division/pan_copy/$FilePaths->pan_copy");

                if(file_exists($pan_file)){
                    $relativeName = basename($pan_file);
                    $zip->addFile($pan_file, $relativeName);
                    $isZipCreated = true;
                }
            }
            if($FilePaths->cancelled_cheque){
                $cheque_file = storage_path("app/public/$division/cancelled_cheque/$FilePaths->cancelled_cheque");
                
                if(file_exists($cheque_file)){
                    $relativeName = basename($cheque_file);
                    $zip->addFile($cheque_file, $relativeName);
                    $isZipCreated = true;
                }
            }
        }
        if($isZipCreated == true){
            $zip->close();
        }
        try{
            return response()->download(public_path($fileName)); //download the zip file
        }catch(\Exception $e){
            return view('errors.500');
        }
    }


    public function printExamSurvey($survey_id, $user_id)
    {

        $questions = SurveyDetails::where('survey_id', $survey_id)->first();

        //dr answers from from table
        $surveyanswers = SurveyAnswers::select('questions_answers')
                                ->where('survey_id',$survey_id)
                                ->where('user_id',$user_id)
                                ->first();

        $userdata = User::where('id',$user_id)->first();    //dr data from from table

        //dr agreement data from from table
        $agreementData = MapSurvey::where('survey_id', $survey_id)
                                        ->where('user_id',$user_id)
                                        ->first();
                                        
        $division = config('app.division');

        $dr_signature = '';
        if(file_exists(Storage::path("$division/digitalsignatures/".$agreementData->signature)))
        {
            $signature = storage_path('app/public/digital_signatures/' . $agreementData->signature);
            $dr_signature = "data:image/png;base64,".base64_encode(file_get_contents(Storage::path("$division/digitalsignatures/".$agreementData->signature)));
        }


        $pdf = \PDF::loadView('admin.printSurveyQueAnsPdf',['questions' => $questions, 'useranswers' =>
                                                json_decode($surveyanswers->questions_answers),
                                                'userdata' => $userdata, 'agreementData' => $agreementData, 'dr_signature' => $dr_signature]);
        return $pdf->download('ExamSurveyPrint-' .$survey_id. '-' .$user_id.'-'. time() . '.pdf');
    }

    public function printAgreement($survey_id, $user_id)
    {
        error_reporting(E_ALL);
        $agreementData = MapSurvey::where('survey_id', $survey_id)
                                        ->where('user_id', $user_id)
                                        ->first();

        $user  = User::select('name','address')->where('id',$user_id)->first();

        $surveyData = SurveyDetails::where('survey_id', $survey_id)->first();
        $survey_name = $surveyData['survey_name'];      //sending survey name For Agreement

        $division = config('app.division');

        $dr_signature = '';
        if(file_exists(Storage::path("$division/digitalsignatures/".$agreementData->signature)))
        {
            $signature = storage_path('app/public/digital_signatures/' . $agreementData->signature);
            $dr_signature = "data:image/png;base64,".base64_encode(file_get_contents(Storage::path("$division/digitalsignatures/".$agreementData->signature)));
        }

        $pdf = \PDF::loadView('printagreement',['user'=>$user,'survey_name' => $survey_name, 'agreementData' => $agreementData, 'dr_signature' => $dr_signature]);
        return $pdf->download('AgreementPrint.pdf');
        //return view('printagreement', ['user'=>$user,'survey_name' => $survey_name, 'agreementData' => $agreementData]);
    }

    public function skipAgreementSign($survey_id, $user_id)
    {
        error_reporting(E_ALL);
        $agreementData = MapSurvey::where('survey_id', $survey_id)
                                        ->where('user_id', $user_id)
                                        ->first();
        $updata['skip_sign'] = 1;
        $agreementData->update($updata);

        return redirect("/admin/survey-doctors-list");
    }


}
