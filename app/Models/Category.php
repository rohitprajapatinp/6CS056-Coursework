<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    // One category has many destinations
    public function destinations(){
        return $this->hasMany(Destination::class);
    }
}
