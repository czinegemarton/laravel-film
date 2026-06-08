<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Director extends Model
{
    protected $table = 'directors';
    protected $primaryKey = 'director_id';
    public $timestamps = false;
    protected $fillable = ['name'];
}
