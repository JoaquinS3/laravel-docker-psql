@extends('layouts.master')
@section('title', 'Listado de Categoria')
@section('content')
    <h1>Listado de Categorias</h1>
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
        <a class="btn btn-success" href="{{ route('categoria.create') }}">
            Agregar nueva categoria</a>
    </div>
    <table class="table table-striped table-fixed">
        <thead>
            <tr>
                <th>Categoria</th>
                <th>Descripcion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($list as $categoria)
                <tr>
                    <td>{{ $categoria->categoria }}</td>
                    <td>{{ $categoria->descripcion }}</td>
                    <td><a class="btn btn-info" href={{ route('categoria.edit', $categoria->id) }}>
                            Editar
                        </a>
                    </td>
                    <td><a class="btn btn-info" href={{ route('categoria.show', $categoria->id) }}>
                            Mostrar
                        </a>
                    </td>
                    <td>
                        <form action="{{route('categoria.destroy',$categoria->id)}}" method="POST">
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
