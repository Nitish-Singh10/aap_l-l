<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Table name (optional if your table is "bookings")
    protected $table = 'bookings';

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'phone',
        'branch',
        'date',
        'slot_time',
        'total',
        'booked_services',
    ];

    // Automatically cast JSON fields to array/object
    protected $casts = [
        'booked_services' => 'array',
    ];
}
