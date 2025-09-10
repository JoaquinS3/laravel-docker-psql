@extends('layouts.master')
@section('title', 'Crear nueva tarea')
@section('content')
    <h1>Crear nueva tarea</h1>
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
            <form action="{{ route('tarea.store') }}" method='POST'>
                @csrf
                <div class="mb-2">
                    <label>Tarea</label>
                    <input type="text" name="tarea" id="tarea" value="{{old('tarea')}}" />
                </div>
                <div class="mb-2">
                    <label>Avance</label>
                    <input type="text" name="avance" id="avance" value="{{old('avance')}}" />
                </div>
                <div class="mb-2">
                    <label>Categorias</label>
                    <select name="id_categoria" id="id_categoria">
                    @foreach ($categorias as $key => $value)
                        <option value="{{$key}}" {{old("id_categoria")==$key ? "selected" : " "}}>
                            {{$value}}
                        </option>
                    @endforeach
                    </select>
                </div>
                <button class="btn btn-success" type="Submit">Agregar</button>
                <a class="btn btn-info" href="{{ route('tarea.index') }}">Regresar</a>
            </form>
        </div>
    </div>
@endsection
