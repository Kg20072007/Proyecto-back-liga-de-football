<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class goal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'player_id',
        'game_id'
    ];

    //un gol pertenece a un jugador
    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    //un gol pertenece a un juego
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}