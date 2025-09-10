@extends('layouts.master')
@section('title', 'Crear nueva categoria')
@section('content')
    <h1>Editar categoria</h1>
    @if (session('success'))
        <div class='alert alert-success'>
            {{ session('success') }}
        </div>
    @endif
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
            <form action="{{ route('categoria.update', $categoria->id) }}" method='POST'>
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label>Categoria</label>
                    <input type="text" name="categoria" id="categoria"
                        value="{{ old('categoria', $categoria->categoria) }}" />
                </div>
                <div class="mb-2">
                    <label>Descripcion</label>
                    <input type="text" name="descripcion" id="categoria"
                        value="{{ old('descripcion', $categoria->descripcion) }}" />
                </div>
                <button class="btn btn-success" type="Submit">Agregar</button>
                <a class="btn btn-info" href="{{ route('categoria.index') }}">Regresar</a>
            </form>
        </div>
    </div>
@endsection
