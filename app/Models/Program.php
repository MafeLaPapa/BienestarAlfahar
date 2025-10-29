<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'package',
        'sessions',
        'duration',
        'cost',
    ];

    public function workshops()
    {
        return $this->belongsToMany(Workshop::class);
    }
}
