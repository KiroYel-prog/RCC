<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facilitator extends Model
{
    protected $fillable = ['name', 'title', 'esign', 'esign_data'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
