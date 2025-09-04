<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\SuperAdmin\Company;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\SuperAdmin\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{
    public function companyList(Request $request, $guid=false)
    {
        if ($request->ajax()) {

            $companyList = Company::query();

            return Datatables::of($companyList)
                ->addIndexColumn()
                ->addColumn('action', function($companyList){

                    $edit = '<a href="/suadmin/companyList/' . $companyList->token . '"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/suadmin/deleteCompany/' . $companyList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm admin_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        if($guid)
        {
            $company = Company::where(['token' => $guid])->first();
            return view('super_admin.manage_company.editCompany')->with('company', $company);
        }
        return view('super_admin.manage_company.companyList');
    }

    public function addCompany()
    {
        return view('super_admin.manage_company.addCompany');
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['name'] = 'required';
            $array['email'] = 'string|email|max:255';
        }
        else
        {
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'string|email|max:255'
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'name' => 'Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'contact_person' => 'Contact Person',
            'address' => 'Address',
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addUpdateCompany(Request $request, $guid=false)
    {
        if ($request->method() == "PUT") {
            $updateCompany = Company::where(['token' => $guid])->first();

            $post = $request->all();
            $post['id'] = $updateCompany->id;

            $this->validator($post, $request)->validate();

            $updateCompany->update($post);

            \Session::flash("success", "Successfully updated the company.");
        }
        else
        {
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $data = Company::create($post);

            if ($data->id) {
                $data->token = strtoupper((string) Str::uuid());
                $data->save();
            }

            \Session::flash("success", "Successfully created the company.");
        }

        return redirect()->route('companyList');
    }

    public function deleteCompany($guid) {
        Company::where(['token' => $guid])->first()->delete();

        \Session::flash("success", "Successfully deleted the company.");
        return redirect()->route('companyList');
    }
}
