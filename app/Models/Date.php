<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Date extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'document_type',
        'document',
        'email',
        'phone',
        'day',
        'hour',
        'cost',
        'duration',
    ];

    public function massages()
    {
        return $this->belongsToMany(Massage::class);
    }

    public function masseuses()
    {
        return $this->belongsToMany(Masseuse::class);
    }
}
