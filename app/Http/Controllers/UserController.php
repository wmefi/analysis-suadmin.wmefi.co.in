<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsmtMapResult;
use App\Models\MapSurvey;
use App\Models\SuperAdmin\MasterDoctors;
use App\Models\User;
use App\Models\SuperAdmin\Specialty;
use App\Models\SuperAdmin\State;
use App\Models\SuperAdmin\Profession;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\SuperAdmin\City;

class UserController extends Controller
{
    public function landingPage($filter = "incomplete")
    {
        if(auth()->user()->registration_complete != 1)
        {
            return redirect('updateProfile/'.auth()->user()->token);
        }
        $date = Carbon::now()->subDays(60)->endOfDay();




        if($filter=="all"){
            $assessmentData = MapSurvey::select('survey_mapping.*')
                                        ->where('survey_mapping.user_id', '=', auth()->user()->id)
                                        ->where('survey_mapping.created_at', '>=', $date)
                                        ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                                        ->select('survey_mapping.*', 'survey_details.*', 'survey_mapping.created_at  as mappingDate')
                                        ->get();


        }elseif($filter=="complete")
        {
            $assessmentData = MapSurvey::select('survey_mapping.*')
            ->where('survey_mapping.user_id',auth()->user()->id)
            ->where('survey_mapping.survey_status','complete')
            ->where('survey_mapping.payment_status','pending')
            ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
            ->select('survey_mapping.*', 'survey_details.*', 'survey_mapping.created_at  as mappingDate')
            ->get();
        }elseif($filter == "paid"){
            $assessmentData = MapSurvey::select('survey_mapping.*')
                                        ->where('survey_mapping.user_id', auth()->user()->id)
                                        ->where('survey_mapping.survey_status','complete')
                                        ->where('survey_mapping.payment_status','done')
                                        ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                                        ->select('survey_mapping.*', 'survey_details.*', 'survey_mapping.created_at  as mappingDate')
                                        ->get();

        }else{
            $assessmentData = MapSurvey::select('survey_mapping.*')
                                        ->where('survey_mapping.user_id', auth()->user()->id)
                                        ->where('survey_mapping.created_at', '>=', $date)
                                        ->where('survey_mapping.survey_status','incomplete')
                                        ->join('survey_details', 'survey_mapping.survey_id', '=', 'survey_details.survey_id')
                                        ->select('survey_mapping.*', 'survey_details.*', 'survey_mapping.created_at  as mappingDate')
                                        ->get();

                                        // dd($assessmentData);

        }

        return view('landingPage', compact('filter', 'assessmentData'));
    }


    protected function uploadDoctorDocuments(Request $request, $updateProfile, $field, $division)
    {
        if($request->hasFile($field))
        {
            if(isset($updateProfile[$field]) && $updateProfile[$field] != "")
            {
                if(file_exists(Storage::path("$division/$field/").$updateProfile[$field]))
                    unlink(Storage::path("$division/$field/").$updateProfile[$field]);
            }

            $filenameWithExt = $request->file($field)->getClientOriginalName(); //Get filename with the extension
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME); //Get just filename
            $extension = $request->file($field)->getClientOriginalExtension(); //Get just ext
            $fileNameToStore = $filename.'_'.time().'.'.$extension; //Filename to store
            $request->file($field)->storeAs($division.'/'.$field, $fileNameToStore); //Upload Image
        }
        else
            $fileNameToStore = $updateProfile[$field];

        return $fileNameToStore;
    }

    public function updateProfile(Request $request, $token)
    {
        if ($request->method() == "POST")
        {
            $post = $request->except('_token');
            $updateProfile = User::where('token', $token)->first();
            $post['id'] = $updateProfile->id;
            $division = config('app.division');

            $this->profileValidator($post, $updateProfile)->validate();
            $post["pan_copy"] = $this->uploadDoctorDocuments($request, $updateProfile, "pan_copy", $division);
            $post["cancelled_cheque"] = $this->uploadDoctorDocuments($request, $updateProfile, "cancelled_cheque", $division);

            $post['registration_complete'] = 1;
            $post['state'] = State::where('state_id', $post['state'])->value('state_name');
            $updateProfile->update($post);

            return redirect()->route('landingPage');
        }

        $profileData = User::where('token', $token)->first();
        $profileData->state = State::where('state_name', $profileData->state)->value('state_id');

        $states = State::all();
        return view('doctor_profile.profileForm')->with([
            'profileData' => $profileData,
            'states' => $states,
        ]);
    }

    protected function profileValidator(array $data, $validationData)
    {
        $array = [
            'name'=> 'required|string|max:255',
            'email'=> 'required|string|email|max:255|unique:users,email,'.$data['id'],
            'mobile'=> 'nullable|numeric|unique:users,mobile,'.$data['id'],
            'pan_no' =>'required',
            'gender'=> 'required',
            'state' => 'required',
            'city' => 'required',
            'pincode' => 'required|numeric',
            'mci_no' => 'required',
        ];

        if($validationData->pan_copy == "" || isset($data['pan_copy']))
            $array['pan_copy'] = 'required|mimes:jpeg,png,jpg,pdf|max:10240';

        if($validationData->cancelled_cheque == "" || isset($data['cancelled_cheque']))
            $array['cancelled_cheque'] = 'required|mimes:jpeg,png,jpg,pdf|max:10240';

        $messages = [
                'pan_copy.max' => 'The PAN Copy field must not be greater than 10 MB.',
                'cancelled_cheque.max' => 'The Cancelled Cheque Card field must not be greater than 10 MB.',
            ];
            $validator = Validator::make($data, $array, $messages);

        $attributeNames = $array = [
            'name' => 'Name',
            'email' => 'Email',
            'pan_no' => 'PAN No',
            'gender' => 'Gender',
            'state' => 'State',
            'city' => 'City',
            'pincode' => 'Pincode',
            'mci_no' => 'MCI Registration No',
            'pan_copy' =>'Pan Copy',
            'cancelled_cheque' => 'Cancelled Cheque',
        ];

        return $validator->setAttributeNames($attributeNames);
    }

    public function downloadFile($folder, $file)
    {
        return Storage::download("$folder/$file");
    }

    public function downloadDocs($mr_guid,$file)
    {
        try {
            if (auth()->user()) {

                $division = config('app.division');
                $asmtMapData = AsmtMapResult::where('mr_guid', $mr_guid)->first();
                $destinationPath = storage_path("app/public/$division/$asmtMapData->assessment_id/$asmtMapData->doc_id/$file");

                return response()->file($destinationPath, [
                    "Pragma" => "no-cache",
                    "Expires" => "Fri, 01 Jan 1990 00:00:00 GMT",
                    "Cache-Control" => "no-cache, must-revalidate, no-store, max-age=0, private"
                ]);
            }else
            {
                return view('errors.500');
            }
        } catch (\Exception $e) {
            return view('errors.500');
        }
    }

    public function showPopupFiles($dir, $filename)
    {
        try {
            if (auth()->user()) {

                $division = config('app.division');
                $destinationPath = storage_path("app/public/$division/$dir/$filename");

                return response()->file($destinationPath, [
                    "Pragma" => "no-cache",
                    "Expires" => "Fri, 01 Jan 1990 00:00:00 GMT",
                    "Cache-Control" => "no-cache, must-revalidate, no-store, max-age=0, private"
                ]);
            }
            else
            {
                return view('errors.500');
            }
        } catch (\Exception $e) {
            return view('errors.500');
        }
    }

    public function specialties($id)
    {
        $specialties = Specialty::select('id', 'name')->where('pid', $id)->get();
        return view('doctor_profile.specialties',compact('specialties'));
    }

    public function cities($id) {
        $cities = City::select('city_id', 'city_name')->where('state_id', $id)->get();
        return view('doctor_profile.cities', compact('cities'));
    }
}
