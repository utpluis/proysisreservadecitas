<?php

namespace App\Http\Controllers;


use App\Models\Configuracione;
use App\Models\Doctor;
use App\Models\Secretaria;
use App\Models\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use function Laravel\Prompts\text;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctores = Doctor::with('user')->get();//para que tenga relacion con la tabla usuario
        return view('admin.doctores.index', compact('doctores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.doctores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();//se creara una variable donde extraera
        //return response()->json($datos);//se va a imprimir en una cadena jason
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'codigo_medico' => 'required',
            'especialidad' => 'required',
            'email' => 'required|max:250|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);
        // Crear un nuevo objeto doctor
        $usuario = new User();
        $usuario->name     = $request->nombres; // Asignar nombre
        $usuario->email    = $request->email; // Asignar email
        $usuario->password =Hash::make($request['password']); // Encriptar contraseña
        $usuario->save(); // Guardar en la BD

        $doctor = new Doctor();
        $doctor->user_id = $usuario->id;
        $doctor->nombres = $request->nombres;
        $doctor->apellidos = $request->apellidos;
        $doctor->telefono = $request->telefono;
        $doctor->codigo_medico = $request->codigo_medico;
        $doctor->especialidad = $request->especialidad;
        $doctor->save();

        $usuario->assignRole('doctor');//asignamos el rol para identificar su funcionalidad

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Doctor creado satisfactoriamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::find($id);
        request()->validate([ //buscar la validacion
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'codigo_medico' => 'required',
            'especialidad' => 'required',
            'email'    => 'required|max:255|unique:users,email,'.$doctor->user->id, // Correo único y dependiente del usuario
            'password' => 'nullable|max:250|confirmed',     // Contraseña obligatoria, mínimo 6, confirmada
        ]);
        // Crear un nuevo objeto
        $doctor->nombres = $request->nombres;
        $doctor->apellidos = $request->apellidos;
        $doctor->telefono = $request->telefono;
        $doctor->codigo_medico = $request->codigo_medico;
        $doctor->especialidad = $request->especialidad;
        $doctor->save();

        $usuario =User::find($doctor->user->id);// buscar al usuario y retorna con el id
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;
        if ($request->filled('password')){//si es que existe el password
            $usuario->password = Hash::make($request['password']);
        }
        $usuario->save(); // Guardar en la BD

        // Retornar
        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Se actualizo satisfactoriamente')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.delete', compact('doctor'));
    }
    public function destroy($id)
    {
        $doctor = Doctor::find($id);
        //Eliminar al usuario asociado
        $user= $doctor->user;
        $user->delete();
        //Eliminar al doctor
        $doctor->delete();

        return redirect()->route('admin.doctores.index')
            ->with('mensaje', 'Doctor eliminado satisfactoriamente')
            ->with('icono', 'danger');
    }
    public function reportes(){
        return view('admin.doctores.reportes');
    }
    public function pdf(){
        $configuracion = Configuracione::latest()->first();
        $doctores = Doctor::all();
        $pdf = \PDF::loadView('admin.doctores.pdf',compact('configuracion','doctores'));
        //Incluir la numeracion de paginas y el pie de pagina
        $pdf->output();
        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $canvas->page_text(20,800,"Impreso por: ".Auth::user()->email,null,10,array(0,0,0));
        $canvas->page_text(270,800,"Página {PAGE_NUM} de {PAGE_COUNT}",null,10,array(0,0,0));
        $canvas->page_text(450,800,"Fecha: " . \Carbon\Carbon::now()->format('d-m-Y')." - ". \Carbon\Carbon::now()->format('H:i:s'),null,10,array(0,0,0));

        return $pdf->stream();
    }
    public function apiIndex()
    {
        return response()->json(Doctor::with('user')->get());
    }

    public function apiShow($id)
    {
        return response()->json(Doctor::with('user')->findOrFail($id));
    }

    public function apiStore(Request $request)
    {
        // Usa tu mismo método store pero devolviendo JSON
        $doctor = $this->store($request);
        return response()->json(['message' => 'Doctor creado', 'data' => $doctor]);
    }

    public function apiUpdate(Request $request, $id)
    {
        $doctor = $this->update($request, $id);
        return response()->json(['message' => 'Doctor actualizado']);
    }

    public function apiDestroy($id)
    {
        $this->destroy($id);
        return response()->json(['message' => 'Doctor eliminado']);
    }
}
