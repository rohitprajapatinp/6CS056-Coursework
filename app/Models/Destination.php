<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'location',
        'province',
        'latitude',
        'longitude',
        'best_season',
        'description',
        'image',
    ];

    // Each destination belongs to one category
    public function category(){
        return $this->belongsTo(Category::class);
    }

    // One destination has many reviews
    public function reviews(){
        return $this->hasMany(Review::class);
    }

    // Many-to-many with users via the wishlists pivot table
    public function wishlistedBy(){
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }
}
