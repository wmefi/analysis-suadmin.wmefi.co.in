<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
 
class Division extends Model
{
    use LogsActivity;

    protected $connection = 'super_mysql';
    
    protected static $logAttributes = ["*"];

    protected static $logName = 'Super Admin log';

    protected static $logOnlyDirty = true;

    protected $guard = 'su_admin';

    protected $table = "divisions";
    
    protected $primaryKey = "id";

    protected $fillable = [
        'token', 'company_id', 'name', 'code', 'email', 'phone', 'contact_person'
    ];
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
    
    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip_address = $_SERVER['REMOTE_ADDR'];
    }

    public $timestamps = true;
    
    public function getCompany() {
        return $this->hasOne('App\Models\SuperAdmin\Company', 'id', 'company_id');
    }
}
