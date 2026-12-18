@extends('plantilla')
@section('apartado')
    <h2>Estas en completadas</h2>
    <ul>
        @foreach ($tareasCompletadas as $tarea)
            <li>{{$tarea}}</li>
        @endforeach
    </ul>
@endsection