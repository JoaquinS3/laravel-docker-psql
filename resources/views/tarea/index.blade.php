@extends('layouts.master')
@section('title', 'Listado de Tareas')
@section('content')
    <h1>Listado de Tareas</h1>
    @if (session('success'))
        <div class='alert alert-success'>
            {{ session('success') }}
        </div>
    @endif
    @if (session('danger'))
        <div class='alert alert-danger'>
            {{ session('danger') }}
        </div>
    @endif
    <div class="mb-4">
        <a class="btn btn-success" href="{{ route('tarea.create') }}">
            Agregar nueva tarea</a>
    </div>
    <table class="table table-striped table-fixed">
        <thead>
            <tr>
                <th>Tarea</th>
                <th>Avance</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($list as $tarea)
                <tr>
                    <td>{{ $tarea->tarea }}</td>
                    <td>{{ $tarea->avance }}</td>
                    <td><a class="btn btn-info" href={{ route('tarea.edit', $tarea->id_tarea) }}>
                            Editar
                        </a>
                    </td>
                    <td><a class="btn btn-info" href={{ route('tarea.show', $tarea->id_tarea) }}>
                            Mostrar
                        </a>
                    </td>
                    <td>
                        <form action="{{route('tarea.destroy',$tarea->id_tarea)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger bt-sm" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No hay elementos</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
