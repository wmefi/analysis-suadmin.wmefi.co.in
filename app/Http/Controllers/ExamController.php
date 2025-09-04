<?php

namespace App\Http\Controllers;
use App\Models\MapSurvey;
use App\Models\SurveyDetails;
use App\Models\SurveyAnswers;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExamController extends Controller
{
    public function attainExam($token) {
        if(auth()->user()->registration_complete == 1)
        {
                $survey_id = $this->decodeId($token);

                Session::put('survey_id', $token);
                $questions = SurveyDetails::where('survey_id', $survey_id)->first();

                if(!is_null($questions->questions))
                {
                    $guid = $questions->survey_guid;
                    $userId = auth()->user()->id;

                    $post['user_id'] = $userId;
                    $post['survey_id'] = $survey_id;

                    $insertAnsRec = SurveyAnswers::updateOrCreate(
                                            ['user_id' => $userId, 'survey_id' => $survey_id],
                                            ['survey_start_date' => date('Y-m-d H:i:s')]);
                    return view('exam', ['guid' => $guid, 'questions' => $questions, 'userId' => $userId]);
                }
                else
                {
                    session()->flash('warning', 'Something went wrong, please check survey questionnaire');
                    return redirect()->back();
                }
            }
            else
            {
                return redirect('/landingPage');
            }
    }


            public function submitPaper(Request $request) {



                $data = $request->all();
                $guid = $data['guid'];
                $userId = auth()->user()->id;

                $survey_token = Session::get('survey_id');       //getting questionnaire token from session
                $survey_id = $this->decodeId($survey_token);  //decode token for questioonaire id

        //        dd($survey_id);
        //        $str = $this->deCryptStr($guid);
        //        list($userId, $sid) = explode("-", $str);

                if ($userId != '' && $survey_id != '') {
                    $q_user = SurveyAnswers::where(['user_id' => $userId, 'survey_id' => $survey_id])->first();

                    if ($request->ajax()) {
                        $answers = $request->input('answers');

                        $anser_arr = json_decode($q_user->questions_answers, true);

                        if(isset($anser_arr)){
                            if (count($anser_arr)) {
        //                        dd($anser_arr,"if");
                                $indx = array_search($answers['qt'], array_column($anser_arr, 'qt'));
                                if ($indx !== false) {
                                    $anser_arr[$indx] = $answers;
                                } else {
                                    $anser_arr[] = $answers;
                                }
                            }

                        }
                        else{
                            $anser_arr[] = $answers;
                        }
        //

                        $q_user->questions_answers = json_encode($anser_arr);
                        $q_user->disableLogging();   //we disabled/paused logging in activity log
                        if ($q_user->save()) {

                            return response()->json(['status' => TRUE]);
                        }
                        $q_user->enableLogging();   //we enabled/resumed logging in activity log
                        return response()->json(['status' => FALSE]);
                    } else {
                        $q_user->update(['questions_answers' => json_encode($data['qts']), 'survey_end_date' => date('Y-m-d H:i:s')]);

        //                $surveyStatus = \App\MapSurvey::where('survey_id', $survey_id)->first();
                        $surveyStatus = \App\Models\MapSurvey::where('survey_id', $survey_id)
                                                        ->where('user_id',auth()->user()->id)
                                                        ->first();
                        $surveyStatus->update(['survey_status' => 'complete','payment_status' => 'pending',
                                        'ip_address' => $_SERVER['REMOTE_ADDR'],'user_agent' => $_SERVER['HTTP_USER_AGENT']]);  //update survey status on Survey Completion and other details

                        $surveyData = SurveyDetails::where('survey_id', $survey_id)->first(); //sending survey name For Thank You page
        //                try {
        //                    session()->forget('doctor');
        //                    Mail::to("ratnakargundla@gmail.com")
        //                            ->send(new SurveyMail($q_user, $survey_name));
        //                } catch (\Swift_TransportException $ex) {
        //
        //                }
                    }

                    $shortname = substr ($surveyData->survey_name, 0, 25);
                    $dr_shortname = substr (auth()->user()->name, 0, 25);

                    $survey_completion_sms_body = "Dear Dr. ".$dr_shortname.",\nThank you for taking the time to complete survey on ".$shortname."...\nSincerely,\nWMEFI";

                    $msg = urlencode($survey_completion_sms_body);

                    if($surveyStatus->rbm_mobile){
                        Controller::sendCompletionSMS($msg, $surveyStatus->rbm_mobile); //    send survey completion msg to RBM
                    }
                    if($surveyStatus->abm_mobile){
                        Controller::sendCompletionSMS($msg, $surveyStatus->abm_mobile); //    send survey completion msg to ABM
                    }
                    if($surveyStatus->flm_mobile){
                        Controller::sendCompletionSMS($msg, $surveyStatus->flm_mobile); //    send survey completion msg to FLM
                    }
                    if($surveyStatus->slm_mobile){
                        Controller::sendCompletionSMS($msg, $surveyStatus->slm_mobile); //    send survey completion msg to SLM
                    }
                    if($surveyStatus->tlm_mobile){
                        Controller::sendCompletionSMS($msg, $surveyStatus->tlm_mobile); //    send survey completion msg to TLM
                    }

                    return view('thank_you', ['surveyData' => $surveyData]);
                }
                abort('400');
                session()->forget('survey_id');
            }

                public function showSurvey($token)
                {
                    $survey_id = $this->decodeId($token);

                    $questions = SurveyDetails::where('survey_id', $survey_id)->first();
                    $surveyanswers = SurveyAnswers::select('questions_answers')
                                           ->where('survey_id',$survey_id)
                                           ->where('user_id',auth()->user()->id)
                                            ->first();

                    return view('viewsurvey', ['questions' => $questions,'token'=>$token,
                                             'useranswers' =>json_decode($surveyanswers->questions_answers)]);
                }

                public function agreement($token)
                {
                    $survey_id = $this->decodeId($token);

                    $division = config('app.division');
                    $agreementData = \App\Models\MapSurvey::where('survey_id', $survey_id)
                                                    ->where('user_id',auth()->user()->id)
                                                    ->first();

                    $surveyData = SurveyDetails::where('survey_id', $survey_id)->first();
                    $survey_name = $surveyData['survey_name'];      //sending survey name For Agreement

                    $dr_signature = '';
                    if(file_exists(Storage::path("$division/digitalsignatures/".$agreementData->signature)))
                    {
                        $dr_signature = "data:image/png;base64,".base64_encode(file_get_contents(Storage::path("$division/digitalsignatures/".$agreementData->signature)));
                    }

                    return view('agreement', ['agreementData' => $agreementData, 'survey_name' => $survey_name,
                                             'token' => $token, 'dr_signature' => $dr_signature]);
                }

                public function printagreement($token)
                {
                    $survey_id = $this->decodeId($token);
                    $agreementData = \App\Models\MapSurvey::where('survey_id', $survey_id)
                                                    ->where('user_id',auth()->user()->id)
                                                    ->first();

                    $surveyData = SurveyDetails::where('survey_id', $survey_id)->first();
                    $survey_name = $surveyData['survey_name'];      //sending survey name For Agreement

                    $division = config('app.division');

                    $dr_signature = '';
                    if(file_exists(Storage::path("$division/digitalsignatures/".$agreementData->signature)))
                    {
                        $signature = storage_path('app/public/digital_signatures/' . $agreementData->signature);
                        $dr_signature = "data:image/png;base64,".base64_encode(file_get_contents(Storage::path("$division/digitalsignatures/".$agreementData->signature)));
                    }

                    $pdf = PDF::loadView('printagreement',['survey_name' => $survey_name, 'agreementData' => $agreementData, 'dr_signature' => $dr_signature]);
                    return $pdf->download('AgreementPrint.pdf');
                }

                public function printExamSurvey($token)
                {
                    $survey_id = $this->decodeId($token);

                    $questions = SurveyDetails::where('survey_id', $survey_id)->first();
                    $surveyanswers = SurveyAnswers::select('questions_answers')
                                            ->where('survey_id',$survey_id)
                                            ->where('user_id',auth()->user()->id)
                                            ->first();

                    $pdf = PDF::loadView('printExamSurvey',['questions' => $questions, 'useranswers' =>
                                                            json_decode($surveyanswers->questions_answers)]);
                    return $pdf->download('ExamSurveyPrint.pdf');
                }

                public function acceptAgreement($token) {
                    $survey_id = $this->decodeId($token);

                    $agreementData = MapSurvey::where('survey_id', $survey_id)
                    ->where('user_id',auth()->user()->id)
                    ->first();
                    $surveyData = SurveyDetails::where('survey_id', $survey_id)->first();
                    $survey_id = $surveyData['survey_id'];
                    $survey_name = $surveyData['survey_name'];
                    return view('showAgreement', ['agreementData' => $agreementData, 'survey_name' => $survey_name,
                                             'survey_id'=>$survey_id,'token' => $token]);
                }

                public function insertAgreementDate($survey_id)
                {

                    MapSurvey::where('user_id',auth()->user()->id)
                                ->where('survey_id',$survey_id)
                                ->update(['agreement_date' => date('Y-m-d H:i:s')]);
                }

                public function saveAgreementData(Request $request,$token)
                {
                    if ($request->method() == "POST") {
                        $post = $request->all();
                        $this->agreementValidator($post, $request)->validate();
                        $survey_id = $this->decodeId($token);

                        if($post['signature']){
                            $signature = "";
                            $img = str_replace('data:image/png;base64,', '', $request->get('signature'));
                            $img = str_replace(' ', '+', $img);
                            $imgdata = base64_decode($img);
                            $uni_name = auth()->user()->name .'-'.auth()->user()->id .'-'.$survey_id;
                            $division = config('app.division');
                            if(file_exists(Storage::path("$division/digitalsignatures/").$uni_name . '.png'))
                            {
                                unlink(Storage::path("$division/digitalsignatures/").$uni_name . '.png');
                            }
                            $file = Storage::path("$division/digitalsignatures/"). $uni_name . '.png';
                            $signature = $uni_name . '.png';
                            $success = file_put_contents($file, $imgdata);
                            $insert = MapSurvey::where('user_id',auth()->user()->id)
                                    ->where('survey_id',$survey_id)->first();
                            $insert->update(['agreement_date' => date('Y-m-d H:i:s'),
                                'signature' => $signature]);
                        }
                        if(isset($insert->signature) && $insert->signature != "")
                        {
                            return redirect('/survey/'. $token);
                        } else {
                            return view('errors.500');
                        }
                    }
                  abort(404);
                }

                public function agreementValidator(array $data, Request $request) {
                    $array = [
                        'accept' => 'required',
                        'signature' => 'required',
                    ];
                    $validator = Validator::make($data, $array);
                    $attributeNames = array(
                        'accept' => 'Accept Terms & Conditions',
                        'signature' => 'Digital Signature',
                    );
                    return $validator->setAttributeNames($attributeNames);
                }
}
