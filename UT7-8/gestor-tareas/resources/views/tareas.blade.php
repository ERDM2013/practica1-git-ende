<h3> Tareas de BD </h3>
<table border="1">
    <tr><th>Titulo</th><th>Descripcion</th>
        @foreach ($tareas as $tarea)
    </tr>
    <td>{{$tarea->titulo}}</td>
    <td>{{$tarea->descripcion}}</td>

        @endforeach
</tr>