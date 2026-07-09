<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'location',
        'starts_at', 'ends_at', 'certificate_template', 'certificate_template_data',
        'is_active', 'is_archived', 'facilitator_name', 'facilitator_esign', 'facilitator_id',
        'latitude', 'longitude',
    ];

    protected $casts = [
        'starts_at'   => 'datetime',
        'ends_at'     => 'datetime',
        'is_active'   => 'boolean',
        'is_archived' => 'boolean',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withPivot('status', 'notified_upcoming')
                    ->withTimestamps();
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at->isFuture();
    }

    public function facilitator()
    {
        return $this->belongsTo(Facilitator::class);
    }

    public function facilitators()
    {
        return $this->belongsToMany(Facilitator::class, 'event_facilitator')
                    ->withPivot('sort_order')
                    ->orderBy('event_facilitator.sort_order');
    }

    // Helper: get effective facilitator name (from relation or manual)
    public function getFacilitatorDisplayName(): string
    {
        return $this->facilitator?->name ?? $this->facilitator_name ?? '';
    }

    // Helper: get effective esign path
    public function getFacilitatorEsignPath(): ?string
    {
        return $this->facilitator?->esign ?? $this->facilitator_esign ?? null;
    }
}
