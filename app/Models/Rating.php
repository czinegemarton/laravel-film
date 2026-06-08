<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    protected $table = 'ratings';
    public $timestamps = false;
    protected $fillable = ['film_id', 'rating'];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class, 'film_id', 'film_id');
    }
}
