<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Contracts\Activity;
use Illuminate\Database\Eloquent\SoftDeletes;

class MapSurvey extends Model
{
    use SoftDeletes;
    use HasFactory, LogsActivity;

    protected static $logAttributes = ["*"];

    protected static $logName = 'Survey Map';

    protected static $logOnlyDirty = true;

    protected $guard = 'admin'; // Specify the "admin" guard

    protected $table = "survey_mapping";

    protected $primaryKey = "id";

    protected $dates = ['deleted_at'];

    protected $fillable = [
        
        'token', 'user_id','survey_id','survey_status', 'payment_status','payment_date','amount', 'utr','tds','amount_transferred',
        'bank_name','mail_sent', 'payment_approved', 'approval_date', 'approved_by', 'created_at', 'updated_at', 'deleted_at', 'created_by', 'updated_by', 'deleted_by',
        'signature','rbm_mobile', 'abm_mobile', 'activity_no', 'flm_mobile', 'slm_mobile', 'tlm_mobile', 'ip_address', 'user_agent', 'skip_sign'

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

    public function getUser() {

        return $this->hasOne('App\Models\User', 'id', 'user_id');
    }

    public function getSurveys() {

        return $this->belongsTo('App\Models\SurveyDetails', 'survey_id', 'survey_id');
    }

    public function getDrName() {

        return $this->belongsTo('App\Models\User', 'id', 'user_id');

    }

    public $timestamps = true;
}
