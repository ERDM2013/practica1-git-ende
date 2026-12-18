@extends('plantilla')
@section('apartado')
    <h2>Estas en pendientes</h2>
    <ul>
      
            @if (empty($tareasPendientes)){
                <p>No hay tareas pendientes</p>
            }
                
            @else
              @foreach ($tareasPendientes as $tarea)
            <li>{{$tarea}}</li>
           
        @endforeach
    </ul>
    @endif
@endsection