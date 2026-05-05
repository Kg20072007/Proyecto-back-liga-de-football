<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class President extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'year'
    ];

    //Un presidente tiene muchos equipos
    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}