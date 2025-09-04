<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Contracts\Activity;
use Spatie\Activitylog\LogOptions;
 
class SuperAdmin extends Authenticatable
{
    use HasFactory, LogsActivity;

    protected $connection = 'super_mysql';
    
    protected static $logAttributes = ["*"];

    protected static $logName = 'Super Admin log';

    protected static $logOnlyDirty = true;

    protected $guard = 'su_admin';

    protected $table = "su_admins";
    
    protected $primaryKey = "id";

    protected $fillable = [
        'admin_guid','name','email','password','is_active'
    ];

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
    
    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->ip_address = $_SERVER['REMOTE_ADDR'];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
             ->logAll()
             ->logOnlyDirty()
             ->dontSubmitEmptyLogs();
    }

    public $timestamps = true;
}
