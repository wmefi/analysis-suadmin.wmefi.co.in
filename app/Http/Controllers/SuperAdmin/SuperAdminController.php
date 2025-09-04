<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\SuperAdmin\SuperAdmin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\SuperAdmin\Controller;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class SuperAdminController extends Controller
{
    public function adminList(Request $request, $guid=false)
    {
        if ($request->ajax()) {

            $adminList = SuperAdmin::query();

            return Datatables::of($adminList)
                ->addIndexColumn()
                ->addColumn('action', function($adminList){

                    $edit = '<a href="/suadmin/adminList/' . $adminList->admin_guid . '"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/suadmin/deleteAdmin/' . $adminList->admin_guid . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm admin_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->editColumn('is_active', function(SuperAdmin $user) {
                    return $user->is_active ? "Yes" : "No";
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        if($guid)
        {
            $adminData = SuperAdmin::where(['admin_guid' => $guid])->first();
            return view('super_admin.manage_admin.editAdmin')->with('adminData', $adminData);
        }
        return view('super_admin.manage_admin.adminList');
    }

    public function addAdmin()
    {
        return view('super_admin.manage_admin.addAdmin');
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['email'] = 'required|string|email|max:255|unique:super_mysql.su_admins,email,'.$data['id'];
            $array['name'] = 'required';
        }
        else
        {
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:super_mysql.su_admins',
                'password' => 'required|string'
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'name' => 'Name',
            'password' => 'Password',
            'email' => 'Email',
        );
        return $validator->setAttributeNames($attributeNames);
    }

    public function addUpdateAdmin(Request $request, $guid=false)
    {
        if ($request->method() == "PUT") {
            $updateAdmin = SuperAdmin::where(['admin_guid' => $guid])->first();

            $post = $request->all();
            $post['id'] = $updateAdmin->id;

            if ($request->password != "")
                $post['password'] = Hash::make($request->password);
            else
                unset($post['password']);

            $this->validator($post, $request)->validate();

            $updateAdmin->update($post);

            \Session::flash("success", "Successfully updated the Super Admin.");
        }
        else
        {
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $post['password'] = Hash::make($post['password']);




             
            $data = SuperAdmin::create($post);

            if ($data->id) {
                $data->admin_guid = strtoupper((string) Str::uuid());
                $data->save();
            }

            \Session::flash("success", "Successfully created the Super Admin.");
        }

        return redirect()->route('suadmin.adminList');
    }

    public function deleteAdmin($guid) {
        SuperAdmin::where(['admin_guid' => $guid])->first()->delete();

        \Session::flash("success", "Successfully deleted the Super Admin.");
        return redirect()->route('suadmin.adminList');
    }
}
