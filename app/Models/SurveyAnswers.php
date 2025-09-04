<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;


class SurveyAnswers extends Model
{
    use SoftDeletes;
    use HasFactory, LogsActivity;

    protected static $logAttributes = ["*"];

    protected static $logName = 'Survey Answers';

    protected static $logOnlyDirty = true;

    protected $guard = 'admin'; // Specify the "admin" guard

    protected $table = "survey_answers";

    protected $primaryKey = "id";

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id', 'survey_id', 'questions_answers','survey_status', 
        'survey_start_date','survey_end_date','created_at','updated_at','deleted_at','created_by','updated_by','deleted_by'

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

    public function getUser()
    {
        return $this->hasOne('App\Models\User','id','user_id');
    }
    
    public function getSurveyName()
    {
        return $this->hasOne('App\Models\SurveyDetails','survey_id','survey_id');
    }

    public $timestamps = true;
}
