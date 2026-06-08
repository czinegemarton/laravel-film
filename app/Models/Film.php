<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Film extends Model
{
    
    protected $table = 'films';
    protected $primaryKey = 'film_id';

    
    public $timestamps = false;

    
    protected $fillable = [
        'title',
        'release_year',
        'duration_minutes',
        'description',
        'language_id',
        'country_id',
        'genre_id',
        'rating_avg',
        'subtitles',
        'studio_id',
        'film_cover',
    ];

    
    protected $casts = [
        'release_year'     => 'integer',
        'duration_minutes' => 'integer',
        'language_id'      => 'integer',
        'country_id'       => 'integer',
        'genre_id'         => 'integer',
        'studio_id'        => 'integer',
        'rating_avg'       => 'float',
        'subtitles'        => 'boolean',
    ];

    

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class, 'language_id', 'lang_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'genre_id', 'genre_id');
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class, 'studio_id', 'studio_id');
    }

    public function directors(): BelongsToMany
    {
        return $this->belongsToMany(
            Director::class,
            'film_directors',
            'film_id',
            'director_id'
        );
    }

    
    public function actors(): BelongsToMany
    {
        return $this->belongsToMany(
            Person::class,
            'film_people',
            'film_id',
            'person_id'
        )
            ->withPivot('role_id', 'character_name')
            ->wherePivot('role_id', 2);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'film_id', 'film_id');
    }

    
    public function recalculateRatingAvg(): void
    {
        $this->rating_avg = (float) $this->ratings()->avg('rating');
        $this->save();
    }
}
