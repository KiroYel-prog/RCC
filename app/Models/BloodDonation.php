<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodDonation extends Model
{
    protected $fillable = ['user_id', 'donated_at', 'venue', 'blood_type', 'volume_ml', 'status', 'notes'];

    protected $casts = ['donated_at' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Next eligible date — 3 months after last donation
    public static function nextEligibleDate(int $userId): ?\Carbon\Carbon
    {
        $last = static::where('user_id', $userId)
            ->where('status', 'completed')
            ->latest('donated_at')
            ->first();

        return $last ? $last->donated_at->addMonths(3) : null;
    }
}
