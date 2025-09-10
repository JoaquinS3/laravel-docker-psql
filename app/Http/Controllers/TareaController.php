<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Tarea::all(); /*select * from categoria; */
        return view('tarea.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias=Categoria::pluck('categoria','id');
        return view('tarea.create',compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'tarea' => 'required|string',
                'avance' => 'required|decimal:0,1000'
            ]
        );
        //@dd($request->all());
        $tarea = Tarea::create($request->all());
        if ($tarea) {
            //@dd($request->all());
            return redirect()->route('tarea.index')->with('success', 'Tareaa creada correctamente');
        } else {
            return redirect()->route('tarea.index')->with('danger', 'Error creada correctamente');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tarea= DB::table('tarea')
            ->join('categoria','id','=','id_categoria')
            ->where('tarea.id_tarea',"=",$id)
            ->select('tarea','avance', 'categoria.categoria','categoria.descripcion')
            ->get();
        //$tarea = Tarea::find($id);
        return view('tarea.show', compact('tarea'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $categorias=Categoria::pluck('categoria','id');
        $tarea = Tarea::find($id);
        return view('tarea.edit', compact('tarea','categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tarea = Tarea::find($id);
        $request->validate(
            [
                'tarea' => 'required|max:15',
                'avance' => 'required|decimal:0,1000'
            ]
        );
        $tarea->update([
            'tarea' => $request->tarea,
            'avance' => $request->avance,
            'id_categoria' => $request->id_categoria,
        ]);
        if ($tarea) {
            return redirect()->route('tarea.edit', $tarea->id_tarea)->with('success', 'Tarea actualizada');
        } else {
            return redirect()->route('tarea.edit', $tarea->id_tarea)->with('danger', 'Error taera no actualizada');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tarea = Tarea::find($id)->delete();
        
        return redirect()->route('tarea.index')->with('danger', 'Tareaa eliminada');
        
    }
}
