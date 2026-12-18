<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Tarea;

class PaginaController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function resumen()
    {
        $tareasCompletadas = ['sql', 'java'];
        $tareasPendientes = ['php', 'javaScript'];
        return view('resumen', compact('tareasPendientes', 'tareasCompletadas'));
    }


    public function tarea(int $id)
    {
        $idNuevo = $id;
        return view('tarea',compact('idNuevo'));
    }

    public function equipo($nombre=null){
        $equipo=['Ana', 'Jorge'];
        $nombreNuevo = $nombre;
        return view('equipo', compact('equipo', 'nombreNuevo'));
    }

    public function tareas(){
        $tareas = Tarea::all();

        return view('tareas', compact('tareas'));

    }
}
