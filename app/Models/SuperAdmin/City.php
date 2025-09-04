<?php

namespace App\Models\SuperAdmin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $connection = 'super_mysql';

    protected $table = 'master_city';
    
    protected $primaryKey = "city_id";

    protected $fillable = [
        'city_name', 'state_id', 'state_name'
    ];
    public $timestamps = false;
}
