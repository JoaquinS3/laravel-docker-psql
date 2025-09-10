@extends('layouts.master')
@section('title', 'Crear nueva categoria')
@section('content')
    <h1>Crear nueva categoria</h1>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-6">
            <form action="{{ route('categoria.store') }}" method='POST'>
                @csrf
                <div class="mb-2">
                    <label>Categoria</label>
                    <input type="text" name="categoria" id="categoria" value="{{old('categoria')}}" />
                </div>
                <div class="mb-2">
                    <label>Descripcion</label>
                    <input type="text" name="descripcion" id="categoria" value="{{old('descripcion')}}" />
                </div>
                <button class="btn btn-success" type="Submit">Agregar</button>
                <a class="btn btn-info" href="{{ route('categoria.index') }}">Regresar</a>
            </form>
        </div>
    </div>
@endsection
