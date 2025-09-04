<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\SuperAdmin\Division;
use App\Models\SuperAdmin\Company;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\SuperAdmin\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\App;
use App\Models\SuperAdmin\MasterDoctors;
use App\Http\Controllers\Controller as CommonController;

class DivisionController extends Controller
{
    private $db_name;
    private $db_username;
    private $db_password;
    private $cpanel_prefix;
    private $cpanel_username;
    private $cpanel_password;
    private $root_domain;
    private $division_root;
    private $cpanel_theme = "jupiter";

    /**
    * Creates a new database schema.

    * @param  string $schemaName The new schema name.
    * @return bool
    */
    private function createDivisionDB($dbName)
    {
        DB::connection("dynamic_mysql")->statement("CREATE DATABASE $dbName;");
    }

    private function configureConnectionByName($dbName)
    {
        // Just get access to the config.
        $config = App::make('config');

        // Will contain the array of connections that appear in our database config file.
        $connections = $config->get('database.connections');

        // This line pulls out the default connection by key (by default it's `mysql`)
        $defaultConnection = $connections['dynamic_mysql'];

        // Now we simply copy the default connection information to our new connection.
        $newConnection = $defaultConnection;
        // Override the database name.
        $newConnection['database'] = $dbName;

        // This will add our new connection to the run-time configuration for the duration of the request.
        App::make('config')->set('database.connections.'.$dbName, $newConnection);
    }

    public function divisionList(Request $request, $guid=false)
    {
        if ($request->ajax()) {

            $divisionList = Division::query();

            return Datatables::of($divisionList)
                ->addIndexColumn()
                ->addColumn('action', function($divisionList){

                    $edit = '<a href="/suadmin/divisionList/' . $divisionList->token . '"><button type="button" class="btn btn-sm btn-info">Edit</button></a>';
                    $delete = '<form method="POST" action="/suadmin/deleteDivision/' . $divisionList->token . '" accept-charset="UTF-8" class="delete" style="display:inline">
                    ' . csrf_field() . '
                    <input name="_method" value="DELETE" type="hidden">
                    <button type="button" class="btn btn-danger btn-sm admin_delete_alert">Delete</button></form>';

                    return $edit.' '.$delete;
                })
                ->editColumn('company_id', function($division) {
                    return $division->getCompany->name ?? "";
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        if($guid)
        {
            $division = Division::where(['token' => $guid])->first();
            $companies = Company::select(['id', 'name'])->get();

            return view('super_admin.manage_division.editDivision', ['division' => $division, "companies" => $companies]);
        }

        return view('super_admin.manage_division.divisionList');
    }

    public function addDivision()
    {
        $companies = Company::select(['id', 'name'])->get();
        return view('super_admin.manage_division.addDivision', ["companies" => $companies]);
    }

    public function validator(array $data, Request $request) {

        if ($request->method() == "PUT") {
            $array = [
                'company_id' => 'required',
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255'
            ];
        }
        else
        {
            $array = [
                'company_id' => 'required',
                'name' => 'required|string|max:255',
                'code' => 'required|string|alpha_num|max:255|unique:super_mysql.divisions',
                'email' => 'required|string|email|max:255'
            ];
        }

        $validator = Validator::make($data, $array);
        $attributeNames = array(
            'company_id' => 'Company',
            'name' => 'Name',
            'code' => 'Code',
            'email' => 'Email',
            'phone' => 'Phone',
            'contact_person' => 'Contact Person'
        );

        return $validator->setAttributeNames($attributeNames);
    }

    public function addUpdateDivision(Request $request, $guid=false)
    {
        if ($request->method() == "PUT") {
            $updateDivision = Division::where(['token' => $guid])->first();

            $post = $request->all();
            $post['id'] = $updateDivision->id;
            $this->validator($post, $request)->validate();
            unset($post['code']);

            $updateDivision->update($post);
            \Session::flash("success", "Successfully updated the division.");
        }
        else
        {
            //
            $post = $request->all();
            $this->validator($post, $request)->validate();
            $division = Division::create($post);

            if ($division->id)
            {
                $this->cpanel_prefix = getenv("CPANEL_PREFIX");
                $division->token = strtoupper((string) Str::uuid());
                $division->code = strtolower($division->code);
                $division->save();

                $sub_domain = $division->code;
                $db_connection = $this->cpanel_prefix.$sub_domain;

                $admin_data = [
                    "token" =>  md5(1),
                    "user_type" => 1,
                    "user_prefix" => "admin",
                    "name" =>  "Administrator",
                    "email" => $sub_domain."_admin@wmefi.co.in",
                    "password" => Hash::make($sub_domain."admin@".date("Y")),
                    "created_at" => date("Y-m-d H:i:s"),
                    "updated_at" => date("Y-m-d H:i:s")
                ];

                $columns = implode(", ", array_keys($admin_data));
                $filler = array_fill(0, count($admin_data), "?");
                $qmarks = implode(", ", $filler);

                /* ********** FOR LOCAL CREATION OF DB & TABLES ********** */
                $this->createDivisionDB($db_connection);
                $this->configureConnectionByName($db_connection);

                $contents = Storage::get('public/sql/division.sql');
                $contents = str_replace("[DIV]", $sub_domain, $contents);
                DB::connection($db_connection)->unprepared($contents);

                DB::connection($db_connection)->insert("INSERT INTO ".$sub_domain."_admin($columns) VALUES ($qmarks)", array_values($admin_data));
                /* ********** FOR LOCAL CREATION OF DB & TABLES ********** */

                /* CREATE FOLDERS PER DIVIDION */
                $path = "public/$sub_domain";
                @mkdir(Storage::path($path));

                $folders =  [
                    "pan_copy", "visiting_card", "cancelled_cheque", "gst_invoice", "digitalsignatures", "optional_doc"
                ];
                foreach($folders as $folder){
                    if (!Storage::exists($path."/".$folder)) {
                        @mkdir(Storage::path($path."/".$folder));
                    }
                }
                /* CREATE FOLDERS PER DIVIDION */

            }
        }

        return redirect()->route('divisionList');
    }

    public function deleteDivision($guid) {
        Division::where(['token' => $guid])->first()->delete();

        \Session::flash("success", "Successfully deleted the division.");
        return redirect()->route('divisionList');
    }

    /* ******************* CPANEL OPERATIONS ******************* */
    private function performCpanelOperation($buildRequest, $operation)
    {
        try
        {
            $message = "Something went wrong!";
            $openSocket = fsockopen('localhost', 2082);
            if(!$openSocket)
            {
                switch ($operation) {
                    case "createdb":
                        $message = "There was some error while creating the database!";
                        break;
                    case "createdbuser":
                        $message = "There was some error while creating the database user!";
                        break;
                    case "addusertodb":
                        $message = "There was some error while adding user to the database!";
                        break;
                    case "addsubdomain":
                        $message = "There was some error while creating the subdomain!";
                        break;
                }

                \Session::flash("error", $message);
                return;
            }

            $authString = $this->cpanel_username.":".$this->cpanel_password;
            $authPass = base64_encode($authString);
            $buildHeaders  = "GET ".$buildRequest."\r\n";
            $buildHeaders .= "HTTP/1.0\r\n";
            $buildHeaders .= "Host:localhost\r\n";
            $buildHeaders .= "Authorization: Basic ".$authPass."\r\n";
            $buildHeaders .= "\r\n";

            fputs($openSocket, $buildHeaders);
            while(!feof($openSocket)) {
                fgets($openSocket,128);
            }

            fclose($openSocket);

            \Session::flash("success", "Successfully created the division.");
        }
        catch (\Exception $ex) {
            \Session::flash("error", $message);
        }
    }
    /* ******************* CPANEL OPERATIONS ******************* */
}
