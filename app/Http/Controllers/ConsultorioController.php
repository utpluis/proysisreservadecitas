<?php

namespace App\Http\Controllers;

use App\Models\Consultorio;
use App\Models\Paciente;
use App\Models\Secretaria;
use Illuminate\Http\Request;

class ConsultorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $consultorios = Consultorio::all();
        return view('admin.consultorios.index', compact('consultorios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.consultorios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();//se creara una variable donde extraera
        //return response()->json($datos);//se va a imprimir en una cadena jason

        request()->validate([
            'nombre' => 'required',
            'ubicacion' => 'required',
            'capacidad' => 'required',
            'especialidad' => 'required',
            'estado' => 'required',
        ]);

        Consultorio::create($request->all());//este codigo para que registre debe de contener en el modelo

        return redirect()->route('admin.consultorios.index')
            ->with('mensaje', 'Consultorio creado satisfactoriamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $consultorio = Consultorio::findOrFail($id);
        return view('admin.consultorios.show', compact('consultorio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $consultorio = Consultorio::findOrFail($id);
        return view('admin.consultorios.edit', compact('consultorio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        request()->validate([
            'nombre' => 'required',
            'ubicacion' => 'required',
            'capacidad' => 'required',
            'especialidad' => 'required',
            'estado' => 'required',
        ]);
        $consultorio= Consultorio::find($id);
        $consultorio->update($request->all());
        return redirect()->route('admin.consultorios.index')
            ->with('mensaje', 'Actualizado satisfactoriamente')
            ->with('icono', 'success');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $consultorio = Consultorio::findOrFail($id);
        return view('admin.consultorios.delete', compact('consultorio'));
    }
    public function destroy($id)
    {
        $consultorio = Consultorio::find($id);
        $consultorio->delete();
        return redirect()->route('admin.consultorios.index')
            ->with('mensaje', 'Consultorio eliminado satisfactoriamente')
            ->with('icono', 'danger');
    }

    public function apiIndex()
    {
        // Lista todos los consultorios
        $consultorios = Consultorio::all();
        return response()->json($consultorios);
    }

    public function apiShow($id)
    {
        // Muestra un consultorio por ID
        $consultorio = Consultorio::findOrFail($id);
        return response()->json($consultorio);
    }

    public function apiStore(Request $request)
    {
        // Misma validación que tu store()
        $request->validate([
            'nombre'       => 'required',
            'ubicacion'    => 'required',
            'capacidad'    => 'required',
            'especialidad' => 'required',
            'estado'       => 'required',
        ]);

        // Usa create como en tu store()
        $consultorio = Consultorio::create($request->all());

        return response()->json([
            'message' => 'Consultorio creado satisfactoriamente',
            'data'    => $consultorio
        ], 201);
    }

    public function apiUpdate(Request $request, $id)
    {
        // Misma validación que tu update()
        $request->validate([
            'nombre'       => 'required',
            'ubicacion'    => 'required',
            'capacidad'    => 'required',
            'especialidad' => 'required',
            'estado'       => 'required',
        ]);

        $consultorio = Consultorio::findOrFail($id);
        $consultorio->update($request->all());

        return response()->json([
            'message' => 'Consultorio actualizado satisfactoriamente',
            'data'    => $consultorio
        ]);
    }

    public function apiDestroy($id)
    {
        $consultorio = Consultorio::findOrFail($id);
        $consultorio->delete();

        return response()->json([
            'message' => 'Consultorio eliminado satisfactoriamente'
        ]);
    }
}
