<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Model;


class Specialty extends Model
{
    protected $connection = 'super_mysql';
    
    protected $table = 'master_specialty';
    
    protected $primaryKey = "id";

    protected $fillable = [
        'token', 'pid', 'name'
    ];
    public $timestamps = false;
}
