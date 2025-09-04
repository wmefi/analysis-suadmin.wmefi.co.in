<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Model;


class State extends Model
{
    protected $connection = 'super_mysql';

    protected $table = 'master_state';
    
    protected $primaryKey = "state_id";

    protected $fillable = [
        'state_name', 'country_id', 'prefix'
    ];
    public $timestamps = false;
}
