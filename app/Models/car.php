<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class car extends Model
{
    use HasFactory;

    protected $table = 'car';

    protected $fillable = [
        'make',
        'model',
        'produced_on',
        'mf_id',
        'image',
    ];

    public function manufacturer()
    {
        return $this->belongsTo(PMOD::class, 'mf_id');
    }
}