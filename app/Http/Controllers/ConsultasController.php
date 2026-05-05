<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Player;
use App\Models\Game;
use App\Models\Goal;

class ConsultasController extends Controller
{
    // app/Http/Controllers/ConsultasController.php
    public function index()
    {
        $goles = \App\Models\Goal::all(); 

        // Asegúrate de tener el Modelo Goal creado
        return view('nombre_de_tu_vista', compact('goles'));
    }
    public function consultas()
    {
        $equipos = Team::with('president')->get();
        $jugadores = Player::with('team')->get();
        $goles = Goal::with(['player','game'])->get();

        return response()->json([
            'equipos_con_presidente' => $equipos,
            'jugadores_con_equipo' => $jugadores,
            'goles_detalle' => $goles
        ]);
    }
}
