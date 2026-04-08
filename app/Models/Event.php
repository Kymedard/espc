<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'location',
        'image',
        'status',
        'featured',
        'max_participants',
        'registration_required'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'status' => 'boolean',
        'featured' => 'boolean',
        'registration_required' => 'boolean',
        'max_participants' => 'integer'
    ];

    /**
     * Scope a query to only include active events.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope a query to only include upcoming events.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    /**
     * Scope a query to only include past events.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePast($query)
    {
        return $query->where('end_date', '<', now());
    }

    /**
     * Scope a query to only include featured events.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Get the event registrations for the event.
     */
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Get the image URL.
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/events/' . $this->image);
        }

        return 'https://via.placeholder.com/800x400/4F46E5/FFFFFF?text=' . urlencode($this->title);
    }

    /**
     * Get the number of registered participants.
     *
     * @return int
     */
    public function getRegisteredCountAttribute()
    {
        return $this->registrations()->count();
    }

    /**
     * Get the number of available spots.
     *
     * @return int|null
     */
    public function getAvailableSpotsAttribute()
    {
        if (!$this->registration_required || !$this->max_participants) {
            return null;
        }

        return $this->max_participants - $this->registered_count;
    }

    /**
     * Check if registration is still open.
     *
     * @return bool
     */
    public function isRegistrationOpen()
    {
        if (!$this->registration_required) {
            return false;
        }

        if ($this->max_participants && $this->registered_count >= $this->max_participants) {
            return false;
        }

        return $this->start_date > now();
    }
}
