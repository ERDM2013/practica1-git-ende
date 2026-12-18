<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;
 
// Página principal: ahora muestra NUESTRA vista
Route::get('/', function () {
    return view('inicio');
});
 
// Conservamos la bienvenida original en otra URL
/* Route::get('/laravel', function () {
    return view('welcome');
});


 Route::get('/suma/{num1}/{num2}', function ($num1, $num2) {
    return "La suma es: " . $num1 + $num2;
 })
 ->whereNumber('num1')
 ->whereNumber('num2');
 */
/* 1. */
/*  Route::get('/', function () {
    $persona = [
        "nombre" => "Sara",
        "correo" => "sara@ejemplo.com",
        "tel" => "123456"
    ];
    //dump($persona);
    //dd($persona);
    return view('welcome');
});  */

/* 2. Conectar rutas con Vistas */
Route::get('/contacto', function () {
    return view('contacto');
});

/* Enrutar sin pasar datos */
/* Route::view('/contacto','contacto'); */
/* Route::redirect('/contacto','/',302); */

/* 3. RUTAS CON PARÁMETROS */
/* Route::get('/producto/{id}', function(string $id){
        return "Producto con id: $id";
}); */
/* Una ruta más compleja que hacepta /{any}/producto/{any}/revisado/{any} */
/* Route::get(
  "{lang}/producto/{id}/revisado/{revisadoID}",
    function (string $lang, string $id, string $revisadoID){
        return "Idioma: $lang, producto con id: $id, y revisadoID: $revisadoID";
    }
); */

/* 4. RUTAS CON PARÁMETROS OPCIONALES */
/* Route::get(
  "/producto/{categoria?}",
    function (string $categoria=null){
        return "Producto de la categoría: $categoria";
    }
); */

/* 5.Validación de Parámetros, encadenando funciones que sirven  */
/* Route::get('/producto/{id}', function(string $param){
        return "Producto con id: $param";
})->whereNumber("id"); */
/* 
Route::get('/usuario/{nombreUsuario}', function(string $param){
        return "Usuario con nombre: $param";
})->whereAlphaNumeric("nombreUsuario"); */

/* Route::get(
  "{lang}/producto/{id}/revisado/{revisadoID}",
    function (string $idioma, string $prod_id, string $rev_ID){
        return "Idioma: $idioma, producto con id: $prod_id, y revisadoID: $rev_ID";
    }
)
->whereIn("lang",["en","es","fr"]) 
->whereNumber("id")
->whereNumber("revisadoID")
; */

/* 6. Validación con REGEX */
/* Route::get('/usuario/{nombreUsuario}', function(string $param){
       // 
})->where("nombreUsuario", '[a-z]+'); */

/* Route::get(
  "{lang}/producto/{id}/revisado/{revisadoID}",
    function (string $idioma, string $prod_id, string $rev_ID){
        return "Idioma: $idioma, producto con id: $prod_id, y revisadoID: $rev_ID";
    }
)->where(["lang" => '[a-z]{2}', 'id' => '\d{4,}', 'revisadoID' => '\d{2,}']); */
 

/* parametro que acepta cualquier caracter */
/* Route::get("/buscar/{pag}",
    function (string $b){
        return "buscar página: $b";
    }
)->where("pag",'.+'); */

/* 7. Generar-nombrar rutas y redirigir sin utilizar el método ::get */
/*  Route::get('/', function () {
    $contactoUrl = route('contactoFormulario');
    dump($contactoUrl);

    return view('welcome');
}); 

Route::view('/contactoFormulario','contacto')->name('contactoFormulario');  */

/* Crear la ruta usuario/perfil con el nombre perfil y 
redirigir /usuario-conectado a /usuario/perfil */
/* Route::get('/usuario/perfil', function(){})->name('perfil');
Route::get('/usuario-conectado', function(){
         return redirect()->route('perfil');
        //return to_route('perfil');
}); */

/* 8. Crear grupos de rutas */

/* Route::prefix('admin')->group(function(){
    Route::get('/usuarios',function(){
        return '/admin/usuarios';
    });
}); */


Route::view('/plantilla', 'plantilla')->name('plantilla');
/* Route::get('/pendientes', 'pendientes')->name('pendientes');
Route::get('/completadas', 'completadas')->name('completadas');  */
Route::get('/', [PaginaController::class,'index']);
Route::get('/resumen', [PaginaController::class, 'resumen'])->name('resumen');
Route::get('/tarea/{id}', [PaginaController::class, 'tarea'])->whereNumber('id');
Route::get('/equipo/{nombre}', [PaginaController::class, 'equipo']);
Route::get('/tareas', [PaginaController::class, 'tareas']);