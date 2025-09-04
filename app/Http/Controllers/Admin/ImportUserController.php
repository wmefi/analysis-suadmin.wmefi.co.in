<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\SurveyDetails;
use App\Models\User;
use App\Models\MapSurvey;
use Excel;
use Session;
use Mail;
use App\Mail\PaymentMail;
use App\Http\Controllers\Admin\Imports\UsersImport;

class ImportUserController extends Controller
{

    public function importUsersAndMap(Request $request)
    {
        if ($request->method() == "POST")
        {

            $this->validate($request, [

                'import_file' => 'required|mimes:xls,xlsx',
                'surveyname' => 'required',
            ],
            [
                'surveyname.required'=>'Please select the survey name',
                'import_file.required' => 'Choose file to import the Users',
                'import_file.mimes' => 'Please upload only xls,xlsx format.',
            ]);

            $post = $request->except('import_file');


            if ($request->hasFile('import_file'))
            {

                $array = Excel::toArray(new UsersImport, $request->file('import_file'))[0];

                $data = array_splice($array, 0, 1);

                $host =  $request->getHost();
                $division = explode(".", $host);

                $hostPassword = ['esurvey' => 'weston@123', 'eportal' => 'weston@789', 'research' => 'weston@567', 'lifeline' => 'lifeline@123', 'beta' => 'beta@123'];


                // dd($hostPassword);

                if($post['generatePassword'])
                {
                    $password = 'weston@999';    //if generate pass checkbox selected by admin user.
                } else {
                    $password = 'weston@999';   //if not selected. added this condition for future use.
                }

                if (count($array) > 0) {
                    foreach ($array as $value) {
                        $row = array_combine($data[0], $value);
                        $re = '/DR\.|DR\s\.|DR\s/i';
                        $str = $row['Customer Name'];
                        $subst = '';
                        $result = trim(preg_replace($re, $subst, $str));
                        $nameToLower = strtolower(preg_replace('/[^a-zA-Z]+/', '', $result));

                        $password = Hash::make('weston@123');

                        $arr = ['name' => $row['Customer Name'], 'email' => $row['E-mail ID of Customer'], 'mobile' => "".$row['Mobile no. of Customer'], 'password' => $password, 'ask_password' => 1];

                        $user = User::where('email',$row['E-mail ID of Customer'])->first();


                        // check if email is null
                        if ($row['E-mail ID of Customer'] != null) {

                            // if user not exists then insert new record
                            if($user)
                            {

                                // here shud update the doctor email & phone. will do later.
                                $user->email = $row['E-mail ID of Customer'];
                                $user->name = $row['Customer Name'];
                            }
                            else
                            {
                                $user = User::create($arr);
                            }


                            $user->token = $this->encodeId($user->id);

                            $user->password = $password;
                            $user->ask_password = 1;

                            $user->save();
                        }

                        $sid = $request->get('surveyname');


                        if ($user != null) {


                            $row['Activity Number'] = trim(preg_replace('!\s+!', '', $row['Activity Number']));
                            $row['RBM Mobile'] = trim(preg_replace('!\s+!', '', $row['RBM Mobile']));
                            $row['ABM Mobile'] = trim(preg_replace('!\s+!', '', $row['ABM Mobile']));
                            $row['FLM Mobile'] = trim(preg_replace('!\s+!', '', $row['FLM Mobile']));
                            $row['SLM Mobile'] = trim(preg_replace('!\s+!', '', $row['SLM Mobile']));
                            $row['TLM Mobile'] = trim(preg_replace('!\s+!', '', $row['TLM Mobile']));


                            $existingRecord = MapSurvey::where('user_id', $user->id)
                                                        ->where('survey_id', $sid)
                                                        ->first();


                            $survey = MapSurvey::firstOrCreate(['user_id' => $user->id, 'survey_id' => $sid],['survey_status' => 'incomplete',
                                        'payment_status' => 'pending','amount' => 0,
                                        'rbm_mobile' => $row['RBM Mobile'], 'abm_mobile' => $row['ABM Mobile'],
                                        'flm_mobile' => $row['FLM Mobile'], 'slm_mobile' => $row['SLM Mobile'],
                                        'tlm_mobile' => $row['TLM Mobile'],
                                        'activity_no' => $row['Activity Number']]);


                            $survey->token = $this->encodeId($survey->id);
                            $survey->save();

                            //Send Welcome SMS Code to RBM, ABM, FLM, SLM, TLM
                            if($survey->wasRecentlyCreated){

                                    $survey->getSurveys->survey_name;

                                    $shortname = substr ($survey->getSurveys->survey_name, 0, 25);
                                    $dr_shortname = substr ($row['Customer Name'], 0, 25);

                                    $survey_welcome_sms_body = "Dear Dr. ".$dr_shortname.",\nWe have mailed a link for completing the survey on ".$shortname."...\nSincerely,\nWMEFI";
                                    $msg = urlencode($survey_welcome_sms_body);

                                    if($survey->rbm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->rbm_mobile); //    send survey completion msg to RBM
                                    }
                                    if($survey->abm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->abm_mobile); //    send survey completion msg to ABM
                                    }
                                    if($survey->flm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->flm_mobile); //    send survey completion msg to FLM
                                    }
                                    if($survey->slm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->slm_mobile); //    send survey completion msg to SLM
                                    }
                                    if($survey->tlm_mobile){
                                            Controller::sendWelcomeSMS($msg, $survey->tlm_mobile); //    send survey completion msg to TLM
                                    }

                            }

                        }
                    }

                    Session::flash('success', 'Imported successfully.');
                }
                else
                {
                    Session::flash('error', 'No records found. Please check import file.');
                }

            }
        }
        $surveys = SurveyDetails::all();
        return view('admin.import_users.importUserandMap', ['surveys' => $surveys]);
    }



    public function bulkImport(Request $request)
    {
        if ($request->method() == "POST")
        {
            $request->validate([
                'xl_file' => 'required|mimes:xls,xlsx',
            ],[
                'xl_file.required' => 'Please choose Import File'
            ]);

            $post = $request->except('xl_file');

            if ($request->hasFile('xl_file'))
            {
                $xl_arr = Excel::toArray(new UsersImport, $request->file('xl_file'))[0];

                array_splice($xl_arr, 0, 1);    //  remove the first rec/row of array

                $host =  $request->getHost();
                $division = explode(".", $host)[0];

                $hostPassword = ['esurvey' => 'weston@123', 'eportal' => 'weston@789', 'research' => 'weston@567', 'lifeline' => 'lifeline@123', 'beta' => 'beta@123'];



                if($post['generatePassword'])
                {
                    // $password = $hostPassword[$division];       //if generate pass checkbox selected by admin user.
                    $password = 'weston@999';
                } else {
                    // $password = $hostPassword[$division];        //if not selected. added this condition for future use.

                    $password = 'weston@999';
                }

                    $totalcount['docCreated'] = $totalcount['docExisting'] = $totalcount['mapCreatedCount'] = $totalcount['mapSkipCount'] = $totalcount['surveyNotFoundCount'] = 0;


                    if(count($xl_arr) > 0)
                    {
                        foreach ($xl_arr as $row)
                        {
                            $row[2] = trim($row[2]);    // name - remove white spaces from name
                            $row[3] = str_replace([' ', '+'],'', $row[3]);  // mobile - remove space & + from mobile
                            $row[4] = trim(preg_replace('!\s+!', '', $row[4])); // email - remove spaces
                            $row[5] = trim(preg_replace('!\s+!', '', $row[5])); // amount - remove spaces
                            $row[6] = trim(preg_replace('!\s+!', '', $row[6])); // rbm - remove spaces
                            $row[7] = trim(preg_replace('!\s+!', '', $row[7])); // abm - remove spaces
                            $row[9] = trim(preg_replace('!\s+!', '', $row[9])); // flm - remove spaces
                            $row[10] = trim(preg_replace('!\s+!', '', $row[10])); // slm - remove spaces
                            $row[11] = trim(preg_replace('!\s+!', '', $row[11])); // tlm - remove spaces

                            $surveyName = SurveyDetails::select('survey_name')
                                                        ->where(['survey_id' => $row[1]])
                                                        ->first();

                            $user = User::where('email',$row[4])->first();

                             // check if email is null
                            if ($row[4] != null) {


                                // if user not exists then insert new record
                                if(is_null($user))
                                {
                                    $user_arr = [
                                        'name' => $row[2],
                                        'mobile' => $row[3],
                                        'email' => $row[4],
                                        'password' =>  Hash::make($password),
                                        'ask_password' => 1,
                                    ];

                                    $user = User::create($user_arr);

                                    // $user->disableLogging();   //we disabled/paused logging in activity log

                                    $user->token = $this->encodeId($user->id);

                                    // $user->password = $password;
                                    // $user->ask_password = 1;

                                    $user->save();

                                    if ($user->wasRecentlyCreated)
                                    {
                                        $totalcount['docCreated'] = $totalcount['docCreated'] + 1;
                                    }
                                    else
                                    {
                                        $totalcount['docExisting'] = $totalcount['docExisting'] + 1;
                                    }
                                }

                            }


                            //// Below code is for check & Map the survey
                            if ($user != null && $row[4] != null)
                            {

                                $surveyName1 = SurveyDetails::where('survey_id', $row[1])->get();


                                if ($surveyName1->isEmpty())
                                {

                                    $totalcount['surveyNotFoundCount'] = $totalcount['surveyNotFoundCount'] + 1;

                                    // Stored the survey not found record for display
                                        $surveyNotFoundrecords[] = [
                                            'email' => $user->email,
                                            'survey_name' => $row[1]
                                        ];


                                        Session::flash('surveyNotFoundrecords', $surveyNotFoundrecords);
                                }
                                else
                                {
                                    $survey = MapSurvey::firstOrCreate(['user_id' => $user->id, 'survey_id' => $row[1]],['survey_status' => 'incomplete',
                                    'payment_status' => 'pending','amount' => 0,
                                    'rbm_mobile' => $row[6], 'abm_mobile' => $row[7],
                                    'flm_mobile' => $row[9], 'slm_mobile' => $row[10],
                                    'tlm_mobile' => $row[11],
                                    'activity_no' => $row[8]]);

                                    // $survey->disableLogging();   //we disabled/paused logging in activity log


                                    if($survey->wasRecentlyCreated){


                                        $survey->token = $this->encodeId($survey->id);
                                        $survey->save();

                                        if(isset($survey->getSurveys->survey_name))
                                        {
                                            //Send Welcome SMS Code to RBM, ABM, FLM, SLM, TLM
                                            $survey->getSurveys->survey_name;
                                            $shortname = substr ($survey->getSurveys->survey_name, 0, 25);
                                            $dr_shortname = substr ($row[2], 0, 25);

                                            $survey_welcome_sms_body = "Dear Dr. ".$dr_shortname.",\nWe have mailed a link for completing the survey on ".$shortname."...\nSincerely,\nWMEFI";
                                            $msg = urlencode($survey_welcome_sms_body);

                                            if($survey->rbm_mobile){
                                                    Controller::sendWelcomeSMS($msg, $survey->rbm_mobile); //    send survey completion msg to RBM
                                            }
                                            if($survey->abm_mobile){
                                                    Controller::sendWelcomeSMS($msg, $survey->abm_mobile); //    send survey completion msg to ABM
                                            }
                                            if($survey->flm_mobile){
                                                    Controller::sendWelcomeSMS($msg, $survey->flm_mobile); //    send survey completion msg to FLM
                                            }
                                            if($survey->slm_mobile){
                                                    Controller::sendWelcomeSMS($msg, $survey->slm_mobile); //    send survey completion msg to SLM
                                            }
                                            if($survey->tlm_mobile){
                                                    Controller::sendWelcomeSMS($msg, $survey->tlm_mobile); //    send survey completion msg to TLM
                                            }
                                        }

                                    }

                                    if ($survey->wasRecentlyCreated) {
                                        $totalcount['mapCreatedCount'] = $totalcount['mapCreatedCount'] + 1;

                                        $createdRecords[] = [
                                            'email' => $user->email,
                                            'survey_name' => $surveyName->survey_name
                                        ];

                                        Session::flash('createdRecords', $createdRecords);

                                    } else {
                                        $totalcount['mapSkipCount'] = $totalcount['mapSkipCount'] + 1;

                                        // Stored the skipped record for display
                                        $skippedRecords[] = [
                                            'email' => $user->email,
                                            'survey_name' => $surveyName->survey_name
                                        ];

                                        Session::flash('skippedRecords', $skippedRecords);
                                    }
                                }

                            }

                        }

                        Session::flash('success', 'Imported successfully.');
                        Session::flash('docCreated', $totalcount['docCreated']);
                        Session::flash('docExisting', $totalcount['docExisting']);
                        Session::flash('mapCreatedCount', $totalcount['mapCreatedCount']);
                        Session::flash('mapSkipCount', $totalcount['mapSkipCount']);
                        Session::flash('surveyNotFoundCount', $totalcount['surveyNotFoundCount']);

                    } else
                    {
                        Session::flash('error', 'No records found. Please check import file.');
                    }
            }
            return redirect()->route('import.bulkImport');
        }
        $surveys = SurveyDetails::all();

        return view('admin.import_users.bulkImport', compact('surveys'));
    }

}


