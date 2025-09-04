<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Builder;

class AdminController extends Controller
{
    public function adminList(Request $request, $token=false)
    {
        if ($request->ajax()) {

            $adminList = Admin::query();

            return Datatables::of($adminList)

            ->filter(function ($query) use ($request) {

                if ($request->has('keyword') != "")
                {
                    $query->whereRaw('(name like ? or email like ?)', [
                        "%{$request->get('keyword')}%","%{$request->get('keyword')}%"]);
                }
            })
                ->addIndexColumn()
                ->addColumn('action', function($adminList){

                    $edit = '<a href="/admin/adminList/'.$adminList->token.'"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/admin/deleteAdmin/'.$adminList->token.'" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm admin_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        if($token)
        {
            $adminData = Admin::where(['token' => $token])->first();

            return view('admin.manage_admin.editAdmin')->with('adminData',$adminData);
        }
        return view('admin.manage_admin.adminList');
    }

    public function addAdmin()
    {
        return view('admin.manage_admin.addAdmin');
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array['email'] = 'required|string|email|max:255|unique:admin,email,'.$data['id'];
            $array['name'] = 'required';
        }
        else{
            $array = [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:admin',
                'password' => 'required|string',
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

    public function addUpdateAdmin(Request $request, $token=false)
    {
        if ($request->method() == "PUT") {
            $updateAdmin = Admin::where(['token' => $token])->first();

            $post = $request->all();
            $post['updated_by'] = auth('admin')->user()->id;
            $post['id'] = $updateAdmin->id;

            $post['user_type'] = 1;
            $post['user_prefix'] = "admin";

            if ($request->password != "")
            {
                $post['password'] = Hash::make($request->password);
            }else{
                unset($post['password']);
            }

            $this->validator($post, $request)->validate();

            $updateAdmin->update($post);
            \Session::flash("success", "Admin updated successfully");
        }
        else{
            $post = $request->all();

            $this->validator($post, $request)->validate();
            $post['password'] = Hash::make($post['password']);

            $post['created_by'] = auth('admin')->user()->id;
            $post['user_type'] = 1;
            $post['user_prefix'] = "admin";


            $data = Admin::create($post);

            if ($data->id) {
                $data->token = $this->encodeId($data->id);
                $data->save();
                \Session::flash("success", "Admin created successfully.");
            }

        }
        return redirect()->route('admin.adminList');
    }


    public function deleteAdmin($token) {

        $id = $this->decodeId($token);

        $deleteAdmin = Admin::destroy($id);

        \Session::flash("success", "Admin deleted succesfully.");
        return redirect()->route('admin.adminList');
    }
}
