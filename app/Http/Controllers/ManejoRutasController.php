<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManejoRutasController extends Controller
{
    function index(){
        $parametro="Nombre";
        //echo $parametro;
        //die();
        //dd($parametro);
        return view('manejoRutas.index',compact('parametro'));
    }
}
