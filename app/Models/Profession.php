<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Profession extends Model
{
    protected $connection = 'super_mysql';

    protected $table = 'master_profession';

    protected $primaryKey = "id";

    protected $fillable = [
         'token', 'name'
    ];
    public $timestamps = false;
}
