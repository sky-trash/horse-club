<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
  protected $fillable = [
    'title',
    'description',
    'event_date',
    'location',
    'max_participants',
    'image'
  ];

  protected $casts = [
    'event_date' => 'datetime',
  ];

  public function bookings()
  {
    return $this->hasMany(Booking::class);
  }

  public function getAvailableSpotsAttribute()
  {
    $bookedCount = $this->bookings()->where('status', 'confirmed')->count();
    return $this->max_participants - $bookedCount;
  }
}
