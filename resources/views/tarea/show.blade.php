@extends('layouts.master')
@section('title','Informacion de la tarea')
@section('content')
    <table class="table table-striped">
        <tr>
            <td>Categoria:</td>
            <td>{{$tarea[0]->tarea}}</td>
        </tr>
        <tr>
            <td>Avance:</td>
            <td>{{$tarea[0]->avance}}</td>
        </tr>
        <tr>
            <td>Categoria:</td>
            <td>{{$tarea[0]->categoria}}</td>
        </tr>
        <tr>
            <td>Descripcion:</td>
            <td>{{$tarea[0]->descripcion}}</td>
        </tr>
    </table>
    <a class="btn btn-info" href="{{ route('tarea.index') }}">Regresar</a>
@endsection