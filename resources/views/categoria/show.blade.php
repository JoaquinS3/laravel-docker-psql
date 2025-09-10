@extends('layouts.master')
@section('title','Informacion de la categoria')
@section('content')
    <table class="table table-striped">
        <tr>
            <td>Categoria:</td>
            <td>{{$categoria->categoria}}</td>
        </tr>
        <tr>
            <td>Descripcion:</td>
            <td>{{$categoria->descripcion}}</td>
        </tr>
    </table>
    <a class="btn btn-info" href="{{ route('categoria.index') }}">Regresar</a>
@endsection