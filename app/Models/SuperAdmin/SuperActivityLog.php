<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;

class SuperActivityLog extends Model
{
    protected $connection = 'super_mysql';
    protected $guard = 'su_admin';
    protected $table = "activity_log";
    protected $primaryKey = "id";

    public function getCauser() {
        return $this->hasOne('App\Models\SuperAdmin\SuperAdmin', 'id', 'causer_id');
    }
}
