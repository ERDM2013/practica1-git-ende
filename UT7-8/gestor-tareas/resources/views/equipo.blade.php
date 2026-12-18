@extends('plantilla')

@section('apartado')

@if(isset($equipo) && isset($nombreNuevo))
    <p>El nombre del equipo es: {{$nombreNuevo}}
        <ul>
    @foreach($equipo as $e)
        <li>{{$e}}</li>
    @endforeach

        </ul>
@else
        <p> No estan los dos compoletados </p>

@endif

@endsection