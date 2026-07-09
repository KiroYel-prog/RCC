<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name', 'first_name', 'last_name', 'middle_name',
        'email', 'password', 'role', 'phone',
        'birthdate', 'gender', 'address', 'city', 'province', 'zip_code',
        'address_lat', 'address_lng',
        'google_id', 'facebook_id', 'avatar', 'oauth_provider',
        'profile_complete',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at'  => 'datetime',
            'password'           => 'hashed',
            'birthdate'          => 'date',
            'profile_complete'   => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Full name helper
    public function getFullNameAttribute(): string
    {
        if ($this->first_name && $this->last_name) {
            $mid = $this->middle_name ? ' ' . $this->middle_name . ' ' : ' ';
            return $this->first_name . $mid . $this->last_name;
        }
        return $this->name;
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class, 'registrations')
                    ->withPivot('status', 'notified_upcoming')
                    ->withTimestamps();
    }
}
