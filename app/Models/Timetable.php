<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    protected $fillable = [
        'masseuse_id',
        'day',
        'start_time',
        'end_time',
    ];

    public function masseuse()
    {
        return $this->belongsTo(Masseuse::class)->select(['id' ,'name']);
    }
}
