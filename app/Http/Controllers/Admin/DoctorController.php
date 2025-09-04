<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\SuperAdmin\Profession;
use App\Models\SuperAdmin\Specialty;
use App\Models\SuperAdmin\State;
use App\Models\SuperAdmin\City;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class DoctorController extends Controller
{
    public function doctorList(Request $request, $token=false)
    {
        if ($request->ajax()) {

            $doctorList = User::query();

            return Datatables::of($doctorList)
                ->addIndexColumn()
                ->addColumn('action', function($doctorList){

                    $edit = '<a href="/admin/doctorList/' . $doctorList->token . '"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/admin/deleteDoctor/' . $doctorList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm doctor_delete_alert">Delete</button></form>';

                    $profile = "";
                    if($doctorList->registration_complete == 1)
                    {
                        $profile = '<a href="/admin/downloadProfile/' . $doctorList->token . '"><button type="button" class="btn btn-sm btn-success">Profile</button></a>';
                    }


                    return $edit.' '.$delete .' '. $profile;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        if($token)
        {

            $id = $this->decodeId($token);

            $doctorData = User::find($id);

            $doctorData->profession = Profession::where('name', $doctorData->profession)->value('id');
            $doctorData->specialty = Specialty::where('name', $doctorData->specialty)
                    ->where('pid', $doctorData->profession)
                    ->value('id');
            $doctorData->state = State::where('state_name', $doctorData->state)->value('state_id');

            $states = State::all();
            $professions = Profession::all();

            return view('admin.manage_doctor.editDoctor')->with([
                'doctorData' => $doctorData,
                'states' => $states,
                'professions'=>$professions
            ]);
        }
        return view('admin.manage_doctor.doctorList');
    }

    public function addDoctor()
    {
        $states = State::all();

        $professions = Profession::all();

        return view('admin.manage_doctor.addDoctor')->with([
            'states' => $states,
            'professions'=>$professions
        ]);
    }

    public function specialties($id) {

        $specialties = Specialty::select('id', 'name')
                ->where('pid', $id)
                ->get();

        return view('admin.manage_doctor.specialties', compact('specialties'));
    }

    public function cities($id) {
        $cities = City::select('city_id', 'city_name')
                ->where('state_id', $id)
                ->get();
        return view('admin.manage_doctor.cities', compact('cities'));
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "POST") {
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required',

                'pan_copy' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf',
                'cancelled_cheque' => 'nullable|max:10240|mimes:jpg,jpeg,png,pdf',
                'visiting_card' => 'nullable|max:5000|mimes:jpg,jpeg,png,pdf',
                'gst_invoice' => 'nullable|max:5000|mimes:jpg,jpeg,png,pdf',
                'optional_doc' => 'nullable|max:5000|mimes:jpg,jpeg,png,pdf',
            ];

            if($data['gst'] == 1)
            {
                $array['gst_in'] = 'required';
            }

            $messages = [
                'pan_copy.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'pan_copy.max'   => 'The PAN Copy field must not be greater than 10 MB.',

                'cancelled_cheque.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'cancelled_cheque.max'   => 'The Cancelled Cheque field must not be greater than 10 MB.',

                'visiting_card.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'visiting_card.max'   => 'The Visiting Card field must not be greater than 5 MB.',

                'gst_invoice.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'gst_invoice.max'   => 'The GST Invoice field must not be greater than 5 MB.',

                'optional_doc.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'optional_doc.max'   => 'The Optional Document field must not be greater than 5 MB.',
            ];

            $validator = Validator::make($data, $array, $messages);
        } else {

            // dd($request['pan_copy']);

            $array = [
                'email'=> 'required|string|email|max:255|unique:users,email,'.$data['id'],
                'name' => 'required|string|max:255',
            ];

            if($request['pan_copy'])
            {
                $array['pan_copy'] = 'max:5000|mimes:jpg,jpeg,png,pdf';
            }

            if($request['cancelled_cheque'])
            {
                $array['cancelled_cheque'] = 'max:5000|mimes:jpg,jpeg,png,pdf';
            }

            if($request['visiting_card'])
            {
                $array['visiting_card'] = 'max:5000|mimes:jpg,jpeg,png,pdf';
            }

            if($request['gst_invoice'])
            {
                $array['gst_invoice'] = 'max:5000|mimes:jpg,jpeg,png,pdf';
            }

            if($request['optional_doc'])
            {
                $array['optional_doc'] = 'max:5000|mimes:jpg,jpeg,png,pdf';
            }

            if($request['gst'] == 1)
            {
                $array['gst_in'] = 'required';
            }

            $messages = [
                'pan_copy.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'pan_copy.max'   => 'The PAN Copy field must not be greater than 5 MB.',

                'cancelled_cheque.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'cancelled_cheque.max'   => 'The Cancelled Cheque field must not be greater than 5 MB.',

                'visiting_card.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'visiting_card.max'   => 'The Visiting Card field must not be greater than 5 MB.',

                'gst_invoice.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'gst_invoice.max'   => 'The GST Invoice field must not be greater than 5 MB.',

                'optional_doc.mimes' => 'Please upload only jpeg,png,jpg,pdf format.',
                'optional_doc.max'   => 'The Optional Document field must not be greater than 5 MB.',
            ];

            $validator = Validator::make($data, $array, $messages);
        }


        $attributeNames = array(
            'name' => 'Name',
            'email' => 'Email',
            'password' => 'Password',
        );

        return $validator->setAttributeNames($attributeNames);
    }

    protected function uploadDoctorDocuments(Request $request, $updateProfile, $field, $division)
    {
        if ($request->hasFile($field)) {
            $filePath = $division . '/' . $field . '/' . $updateProfile[$field];


            if(isset($updateProfile[$field]) && $updateProfile[$field] != "")
            {
                if(file_exists(Storage::path($filePath)))
                    unlink(Storage::path($filePath));
            }

            $filenameWithExt = $request->file($field)->getClientOriginalName();
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            $extension = $request->file($field)->getClientOriginalExtension();
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;

            $request->file($field)->storeAs($division . '/' . $field, $fileNameToStore);

            return $fileNameToStore;
        }

        return $updateProfile[$field] ?? null;
    }

    public function addUpdateDoctor(Request $request, $token=false)
    {
        $division = config('app.division');

        if ($request->method() == "PUT")
        {
            $post = $request->all();

            $id = $this->decodeId($token);

            $updateProfile = User::find($id);

            $post['id'] = $updateProfile->id;

            $this->validator($post, $request)->validate();

            $post["pan_copy"] = $this->uploadDoctorDocuments($request, $updateProfile, "pan_copy", $division);
            $post["visiting_card"] = $this->uploadDoctorDocuments($request, $updateProfile, "visiting_card", $division);
            $post["cancelled_cheque"] = $this->uploadDoctorDocuments($request, $updateProfile, "cancelled_cheque", $division);
            $post["optional_doc"] = $this->uploadDoctorDocuments($request, $updateProfile, "optional_doc", $division);
            $post["gst_invoice"] = $this->uploadDoctorDocuments($request, $updateProfile, "gst_invoice", $division);

            if ($request->password != "")
            {
                $post['password'] = Hash::make($request->password);
            }else{
                unset($post['password']);
            }

            $post['profession'] = Profession::where('id', $post['profession'])->value('name');
            $post['specialty'] = Specialty::where('id', $post['specialty'])->value('name');
            $post['state'] = State::where('state_id', $post['state'])->value('state_name');

            $updateProfile->update($post);
            \Session::flash("success", "doctor details have been successfully updated.");
        }
        else
        {

            $post = $request->all();
            $this->validator($post, $request)->validate();


            $post["pan_copy"] = $this->uploadDoctorDocuments($request, $post, "pan_copy", $division);
            $post["visiting_card"] = $this->uploadDoctorDocuments($request, $post, "visiting_card", $division);
            $post["cancelled_cheque"] = $this->uploadDoctorDocuments($request, $post, "cancelled_cheque", $division);
            $post["optional_doc"] = $this->uploadDoctorDocuments($request, $post, "optional_doc", $division);
            $post["gst_invoice"] = $this->uploadDoctorDocuments($request, $post, "gst_invoice", $division);

            if (!empty($post['password'])) {
                $post['password'] = Hash::make($post['password']);
            } else {
                unset($post['password']);
            }

            // dd($filenames);


            $profile = User::create($post);

            $profile->profession = Profession::where('id', $request->get('profession'))->value('name');
            $profile->specialty = Specialty::where('id', $request->get('specialty'))->value('name');
            $profile->state = State::where('state_id', $request->get('state'))->value('state_name');


            if ($profile->id) {
                $profile->token = $this->encodeId($profile->id);
                $profile->save();
            }

            \Session::flash("success", "New doctor details have been successfully created.");
        }
        return redirect()->route('doctorList');
    }

    public function deleteDoctor($token) {

        $id = $this->decodeId($token);
        $deleteUser = User::destroy($id);
        \Session::flash("success", "doctor have been successfully deleted.");
        return redirect()->route('doctorList');
    }

    public function downloadFile($folder, $file) {

        return Storage::download("$folder/$file");
    }

    public function showPopupFiless($dir, $filename)
    {
        try {
            if (auth("admin")->user()) {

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

    public function downloadProfile($token) {

        $id = $this->decodeId($token);

        $data = User::find($id);

        if($id != null)
        {
            if (is_numeric($data['state'])){
                $data['state'] = State::where('state_id',$data['state'])->value('state_name');
            }
            $data['city'] = City::where('city_id',$data['city'])->value('city_name');
            $pdf = PDF::loadView('admin.manage_doctor.printprofileform',['data' => $data]);
            return $pdf->download('ProfilePrint_'. $data->name . '_' . $data->mobile .'.pdf');
        }

        return redirect()->route('doctorList');
    }
}
