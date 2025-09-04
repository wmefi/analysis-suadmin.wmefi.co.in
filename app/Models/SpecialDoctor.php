<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialDoctor extends Model
{
    use HasFactory, LogsActivity;
    use SoftDeletes;

    protected static $logAttributes = ["*"];

    protected static $logName = 'Special Doctors';

    protected static $logOnlyDirty = true;

    protected $guard = 'admin'; // Specify the "admin" guard

    protected $table = "special_doctors";

    protected $primaryKey = "id";

    protected $fillable = [

    'token','name','mobile','email','deleted_at'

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
