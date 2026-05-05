<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'local_goals',
        'away_goals'
    ];

    //un juego tiene muchos goles
    public function goals()
    {
        return $this->hasMany(Goal::class);
    }

    //Relación de muchos a muchos con equipos
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_game');
    }
}