<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PMOD extends Model
{
    use HasFactory;

    protected $table = 'mfs';

    protected $fillable = [
        'mf_name',
    ];

    public function cars()
    {
        return $this->hasMany(car::class, 'mf_id');
    }
}