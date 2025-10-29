<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masseuse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
    ];

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function dates()
    {
        return $this->belongsToMany(Date::class);
    }
}
