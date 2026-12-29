<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // One user has many reviews
    public function reviews(){
        return $this->hasMany(Review::class);
    }

    // Many-to-many with destinations via the wishlists pivot table
    public function wishlist(){
        return $this->belongsToMany(Destination::class, 'wishlists')->withTimestamps();
    }

    // Helper to check is the user is an admin
    public function isAdmin():bool{
        return $this->role === 'admin';
    }
}