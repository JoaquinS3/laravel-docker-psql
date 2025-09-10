<?php

use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\ManejoRutasController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/saludos', function () {
    return "Hola mundo";
});

Route::get('/saludosv2', function () {
    return "Hola mundo";
});

//Route::get ('/saludos/{curso?}',function ($curso= 'cruel'){
//    return "Hola curso " . $curso;
//});

Route::get('/saludos/{nombre}', function ($nombre) {
    return "Hola " . $nombre;
})->where('nombre', '[A-Za-z]+');

Route::get('/saludosp/parametros', function () {
    $parametroVista = "Jose";
    //return view('index',["variableparametro"=>$parametroVista]);
    return view('index', compact("parametroVista"));
});
Route::get(
    '/manejoRutas',
    [
        ManejoRutasController::class,
        'index'
    ]
);

Route::get(
    'inicioBlade/{tipoCafe?}',
    function ($tipoCafe = null) {
        $variableTexto = "<h1>Hola mundo<h1>";
        $variableHTML = "<h1>Hola mundo<h1>";
        $variableArray = [
            [
                "id" => 1,
                "nombre" => "Pepe",
                "telefono" => "4611234567",
                "edad" => 37
            ],
            [
                "id" => 2,
                "nombre" => "Paco",
                "telefono" => "4610987654",
                "edad" => 16
            ]
        ];
        $variableNumericaEdad = 37;
        //$tipoCafe=1;
        /*resultado del metodo  
        compact
        [
            "variableTexto"=$variableTexto
            "variablehtml"=$variableHTML
        ]
        */
        return view('inicioBlade', compact('variableTexto', 'variableHTML', 'variableArray', 'variableNumericaEdad', 'tipoCafe'));
    }
);

Route::get('inicioBladePlantilla',function () {
    return view('testBlade');
});

Route::get('inicioBladePlantilla/nuevo',function () {
    return view('testBladeNuevo');
});

Route::resource('categoria',CategoriaController::class);
Route::resource('tarea',TareaController::class);

Route::post('/login',[AuthController::class,'login'])->name('login');

Route::post('/logout',[AuthController::class,'logout'])->name('logout');

