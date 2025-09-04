<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;

class Company extends Model
{
    use LogsActivity;

    protected $connection = 'super_mysql';
    
    protected static $logAttributes = ["*"];

    protected static $logName = 'Super Admin log';

    protected static $logOnlyDirty = true;

    protected $guard = 'su_admin';

    protected $table = "companies";
    
    protected $primaryKey = "id";

    protected $fillable = [
        'token', 'name', 'email', 'phone', 'contact_person', 'address'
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
}
