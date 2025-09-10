<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Categoria::all(); /*select * from categoria; */
        return view('categoria.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categoria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'categoria' => 'required|alpha',
                'descripcion' => 'required|string'
            ]
        );
        $categoria = Categoria::create($request->all());
        if ($categoria) {
            //@dd($request->all());
            return redirect()->route('categoria.index')->with('success', 'Categoria creada correctamente');
        } else {
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categoria = Categoria::find($id);
        return view('categoria.show', compact('categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categoria = Categoria::find($id);
        return view('categoria.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $categoria = Categoria::find($id);
        $request->validate(
            [
                'categoria' => 'required|max:10',
                'descripcion' => 'required|max:10'
            ]
        );
        $categoria->update([
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion,
        ]);
        if ($categoria) {
            return redirect()->route('categoria.edit', $categoria->id)->with('success', 'Categoria actualizada');
        } else {
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $categoria = Categoria::find($id)->delete();
        if ($categoria) {
            return redirect()->route('categoria.index')->with('danger', 'Categoria eliminada');
        } else {
        }
    }
}
