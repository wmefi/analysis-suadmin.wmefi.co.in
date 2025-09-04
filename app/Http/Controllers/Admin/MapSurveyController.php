<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\MapSurvey;
use App\Models\User;
use DataTables;
use App\Models\SurveyDetails;
use Session;
use App\Admin;
use App\Models\SurveyAnswers;
use DB;
use Illuminate\Support\Facades\Hash;

class MapSurveyController extends Controller
{
    public function mapSurvey() {
        $surveys = SurveyDetails::select(['survey_id', 'survey_name'])->orderBy('survey_name', 'ASC')->get();
        return view('admin.manage_survey_mapping.surveyMappingList')->with(['surveys' => $surveys]);
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT")
        {
            $array['amount'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'amount' => 'Amount',
            'utr' => 'UTR',
            'payment_date' => 'Payment Date',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function validator1(array $data, Request $request) {

        if ($request->method() == "POST") {
            $array['survey_name'] = 'required';
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'survey_name' => 'Survey Name',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function getUser(Request $request)
    {
        $mobile_email = $request->json('mobile_email');

        if (is_numeric($mobile_email)) {
            $user = User::select('name', 'email', 'mobile')
                ->where('mobile', $mobile_email)
                ->first();
        } else {
            $user = User::select('name', 'mobile', 'email')
                ->where('email', $mobile_email)
                ->first();
        }

        if (!is_null($user)) {
            return $user->toJson();
        }
    }

    public function mapValidator(array $data, Request $request)
    {
            $array['survey_id'] = 'required';
            $array['name'] = 'required';
            $array['amount'] = 'required|numeric';      //check validation amt must be in number
            $array['password'] = 'required';
            if(is_numeric($data['mobile_email'])){
                $array['mobile_email'] = 'required|digits:10';      //check validation if mobile
            }else{
                $array['mobile_email'] = 'required|email';      //check validation if email
            }

            $validator = Validator::make($data, $array);
            $attributeNames = array(
                'mobile_email' => '',
                'survey_id' => 'Survey',
                'name' => 'Name',
                'amount' => 'Amount',
                'password' => 'Password'
            );

        return $validator->setAttributeNames($attributeNames);
    }

    public function mapSurveyToUser(Request $request)
    {

        $post = $request->except('_token');


        $this->mapValidator($post, $request)->validate();

        if(is_numeric($request->get('mobile_email'))){
            $user = User::firstOrCreate(['mobile' => $request->get('mobile_email')],['name' =>$request->get('name')]);
        }else{
            $user = User::firstOrCreate(['email' => $request->get('mobile_email')],['name' =>$request->get('name')]);
        }
        if (!empty($request->get('password'))) {
            $hash_password = Hash::make($request->get('password'));
        } else {
            $hash_password = Hash::make('weston@123');   //default password if not given
        }


        if($user->wasRecentlyCreated)
        {
            $user->token = $this->encodeId($user->id);  //create token for user if its new and recently created
        }
        else {
            // Update existing user's name
            $user->name = $request->get('name');
            // $user->save();
        }

        $user->password = $hash_password;
        $user->save();

        $mapsurvey = MapSurvey::firstOrCreate(['user_id' => $user->id,'survey_id' => $request->get('survey_id')],
        ['amount' =>$request->get('amount'),'survey_status' => 'incomplete','payment_status' => 'pending']);


        if($mapsurvey->wasRecentlyCreated)
        {
            $mapsurvey->token = $this->encodeId($mapsurvey->id);
            $mapsurvey->save();

            \Session::flash("success", "Survey Mapped successfully.");
        }

        return redirect('admin/paymentUtr');
    }

    public function addUTR(Request $request, $token) {
        $id = $this->decodeId($token);
        $editSurvey = MapSurvey::findOrFail($id);

        if ($request->method() == "PUT") {
            $post = $request->all();

            $this->validator($post, $request)->validate();

            $updateSurvey = MapSurvey::find($id);
            if($post['payment_date'] != null){
                $updateSurvey->payment_date = date('Y-m-d', strtotime($post['payment_date']));
            }

            if($post['amount'] != null && $post['utr'] != null && $post['payment_date'] != null)
            {
                $post['payment_status'] = 'done';
            }
            unset($post['survey_status']);
            $updateSurvey->update($post);
            \Session::flash("success", "UTR added successfully.");

            return redirect('admin/paymentUtr');
        }

        $user = User::find($editSurvey->user_id);
        $survey = SurveyDetails::find($editSurvey->survey_id);

        return view('admin.manage_survey_mapping.addUTR', ['editSurvey' => $editSurvey, 'user' => $user, 'survey' => $survey]);
    }

    public function dataTableData(Request $request)
    {

        if ($request->ajax()) {


            $survey_map = MapSurvey::select(['survey_mapping.user_id', 'survey_mapping.token as mptoken', 'survey_mapping.survey_id',
                                             'survey_mapping.amount', 'survey_mapping.payment_date', 'survey_mapping.utr','survey_mapping.survey_status',
                                             'survey_mapping.payment_approved', 'users.email', 'users.mobile'])
                                   ->join('users', 'users.id', '=', 'survey_mapping.user_id');


            return Datatables::of($survey_map)
                ->filter(function ($query) use ($request) {
                     if($request->get('mobile') != ""){
                        $query->where('users.mobile', $request->get('mobile'));
                    }

                    if($request->get('email') != ""){
                        $query->where('users.email', $request->get('email'));
                    }
                })


                ->addIndexColumn()
                ->addColumn('action', function ($survey_map) {
                    $add = '<a href="/admin/addUTR/' . $survey_map->mptoken . '"><button type="button" class="btn btn-sm btn-success btn-out-dotted">Add</button></a>';
                    if($survey_map->survey_status == 'incomplete'){
                        $deleteSurveyMap = '<form method="POST" action="/admin/deleteSurveyMap/' . $survey_map->mptoken . '" accept-charset="UTF-8" class="delete" style="display:inline">
                            ' . csrf_field() . '
                            <input name="_method" value="DELETE" type="hidden">
                            <button type="button" class="btn btn-sm btn-danger btn-out-dotted survey_map_delete" title="Delete ">Delete</button>
                        </form>';
                        $return = $add.' '.$deleteSurveyMap;
                    }else{
                        $return = $add;
                    }
                    return $return;
                })
                ->editColumn('user_id', function($doctor) {
                    return $doctor->getUser->name;
                })
                ->addColumn('mobile', function($doctor) {
                    return $doctor->getUser->mobile;
                })
                ->addColumn('email', function($doctor) {
                    return $doctor->getUser->email;
                })
                ->addColumn('survey_id', function($doctor) {
                    return $doctor->getSurveys->survey_name;
                })

                ->make(true);
        }
    }


    public function deleteSurveyMap($token) {
        $id = $this->decodeId($token);

        $surveyMapping = MapSurvey::findOrFail($id);

        $surveyAnswer = SurveyAnswers::where('user_id', $surveyMapping->user_id)
                                            ->where('survey_id', $surveyMapping->survey_id)
                                            ->first();
        if($surveyAnswer){
            $deleteAns = SurveyAnswers::destroy($surveyAnswer->id);
        }
        $deleteMap = MapSurvey::destroy($id);

        return redirect('admin/paymentUtr');
    }


}
