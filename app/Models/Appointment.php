<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'phone',
        'department',
        'preferredDate',
        'message',
        'status'
    ];

    protected $casts = [
        'preferredDate' => 'date'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}