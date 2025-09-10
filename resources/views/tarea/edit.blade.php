@extends('layouts.master')
@section('title', 'Crear nueva tarea')
@section('content')
    <h1>Editar tarea</h1>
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
            <form action="{{ route('tarea.update', $tarea->id_tarea) }}" method='POST'>
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label>Tarea</label>
                    <input type="text" name="tarea" id_tarea="tarea"
                        value="{{ old('tarea', $tarea->tarea) }}" />
                </div>
                <div class="mb-2">
                    <label>Descripcion</label>
                    <input type="text" name="avance" id_tarea="tarea"
                        value="{{ old('avance', $tarea->avance) }}" />
                </div>
                <select name="id_categoria" id="id_categoria">
                    @foreach ($categorias as $key => $value)
                        <option value="{{$key}}" {{old("id_categoria",$tarea->id_categoria)==$key ? "selected" : " "}}>
                            {{$value}}
                        </option>
                    @endforeach
                    </select>
                <button class="btn btn-success" type="Submit">Agregar</button>
                <a class="btn btn-info" href="{{ route('tarea.index') }}">Regresar</a>
            </form>
        </div>
    </div>
@endsection
