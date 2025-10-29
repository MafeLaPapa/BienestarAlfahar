<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'last_name',
        'document_type',
        'document',
        'email',
        'phone',
        'date',
        'program_id',
    ];

    protected static function booted()
    {
        static::creating(function ($workshop) {
            $workshop->date = now()->toDateString();
        });
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
