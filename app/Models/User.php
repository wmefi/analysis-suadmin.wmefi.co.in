<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, LogsActivity;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $table = "users";

    protected $primaryKey = "id";

    protected $fillable = [

        'id', 'name', 'email', 'mobile', 'token','registration_complete','password','address','state','city','pincode','mci_no','profession','specialty','degree','diploma','pg_degree','pan_no','agree','gender','diplomate','superspeciality', 'answers','bank_name','account_no','branch','ifsc_code','survey_start_date','survey_end_date','payment','gst','gst_in',
        'name_in_bank','pan_copy','cancelled_cheque','visiting_card','registration_complete','ask_password','gst_invoice', 'optional_doc'

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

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

    public function getCity()
    {
        return $this->hasOne('App\Models\City','city_id','city');
    }
}
