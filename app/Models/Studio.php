<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $table = 'studios';
    protected $primaryKey = 'studio_id';
    public $timestamps = false;
    protected $fillable = ['studio'];
}
