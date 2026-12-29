<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'destination_id',
        'rating',
        'comment',
    ];

    // Each review belongs to one user
    public function user(){
        return $this->belongsTo(User::class);
    }

    // Each review belongs to one destination
    public function destination(){
        return $this->belongsTo(Destination::class);
    }
}