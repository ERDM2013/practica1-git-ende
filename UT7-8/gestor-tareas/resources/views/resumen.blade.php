@extends('plantilla')

@section('apartado')
    <h2>Tareas Pendientes</h2>
    <ul>
        @foreach ($tareasPendientes as $tarea)
            <li>{{ $tarea }}</li>
        @endforeach
    </ul>

    <h2>Tareas Completadas</h2>
    <ul>
        @foreach ($tareasCompletadas as $tarea)
            <li>{{ $tarea }}</li>
        @endforeach
    </ul>
@endsection