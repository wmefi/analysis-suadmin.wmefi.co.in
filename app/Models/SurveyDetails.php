<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\SurveyDetails;

class SurveyDetails extends Model
{
    use HasFactory, LogsActivity;
    use SoftDeletes;

    protected static $logAttributes = ["*"];

    protected static $logName = 'Survey Details';

    protected static $logOnlyDirty = true;

    protected $guard = 'admin'; // Specify the "admin" guard

    protected $table = "survey_details";

    protected $primaryKey = "survey_id";

    protected $dates = ['deleted_at'];

    protected $fillable = [

    'token','survey_guid','survey_name', 'questions','survey_description','created_at','updated_at','deleted_at','created_by','updated_by','deleted_by','survey_start_date','survey_end_date'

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
