<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginActivityLog extends Model
{
    use HasFactory;


    protected $guard = 'admin'; // Specify the "admin" guard

    protected $table = "login_activity_log";

    protected $primaryKey = "id";

    protected $fillable = [
        'user_id', 'log_name', 'description', 'activity_guid', 'subject_type', 'login_datetime', 'logout_datetime', 'ip_address', 'user_agent',
        'created_at', 'updated_at', 'deleted_at', 'created_by', 'updated_by', 'deleted_by'

    ];

    public function fullname()
    {
        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }

    public function getUser()
    {
        return $this->hasOne('App\Models\User','id','user_id');
    }

    public $timestamps = true;
}
