<?php

namespace App\Http\Controllers;

use App\Models\Secretaria;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class SecretariaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $secretarias = Secretaria::with('user')->get();//para que tenga relacion con la tabla usuario
        return view('admin.secretarias.index', compact('secretarias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.secretarias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();//se creara una variable donde extraera
        //return response()->json($datos);//se va a imprimir en una cadena jason
        request()->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'dni' => 'required|unique:secretarias',
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email'    => 'required|max:255|unique:users', // Correo único y válido
            'password' => 'required|max:250|confirmed',     // Contraseña obligatoria, mínimo 6, confirmada
        ]);
        // Crear un nuevo objeto de usuario
        $usuario = new User();
        $usuario->name     = $request->nombres; // Asignar nombre
        $usuario->email    = $request->email; // Asignar email
        $usuario->password =Hash::make($request['password']); // Encriptar contraseña
        $usuario->save(); // Guardar en la BD

        // Crear un nuevo objeto secretaria

        $secretaria = new Secretaria();
        $secretaria->user_id = $usuario->id;
        $secretaria->nombres = $request->nombres;
        $secretaria->apellidos = $request->apellidos;
        $secretaria->dni = $request->dni;
        $secretaria->celular = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->direccion = $request->direccion;
        $secretaria->save();

        $usuario->assignRole('secretaria');//asignamos el rol para identificar su funcionalidad

        // Redirige con mensaje de éxito
        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Secretaria creado satisfactoriamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)//solo se va a recuperar el id
    {
        $secretaria = Secretaria::with('user')->findOrFail($id);
        return view('admin.secretarias.show', compact('secretaria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $secretaria = Secretaria::with('user')->findOrFail($id);
        return view('admin.secretarias.edit', compact('secretaria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $secretaria = Secretaria::find($id);//id de la secretaria
        //$usuario = user::find($id);

        request()->validate([ //buscar la validacion
            'nombres' => 'required',
            'apellidos' => 'required',
            'dni' => 'required|unique:secretarias,dni,'.$secretaria->id,
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email'    => 'required|max:255|unique:users,email,'.$secretaria->user->id, // Correo único y dependiente del usuario
            'password' => 'nullable|max:250|confirmed',     // Contraseña obligatoria, mínimo 6, confirmada
        ]);
        // Crear un nuevo objeto secretaria
        $secretaria->nombres = $request->nombres;
        $secretaria->apellidos = $request->apellidos;
        $secretaria->dni = $request->dni;
        $secretaria->celular = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->direccion = $request->direccion;
        $secretaria->save();

        $usuario =User::find($secretaria->user->id);// buscar al usuario y retorna con el id
        $usuario->name = $request->nombres;
        $usuario->email = $request->email;
            if ($request->filled('password')){//si es que existe el password
                $usuario->password = Hash::make($request['password']);
            }
        $usuario->save(); // Guardar en la BD

        // Retornar
        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Se actualizo satisfactoriamente')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function confirmDelete($id){//para visualizar la busqueda
        $secretaria = Secretaria::with('user')->findOrFail($id);
        return view('admin.secretarias.delete', compact('secretaria'));
    }

    public function destroy($id)
    {
        $secretaria = Secretaria::find($id);//buscamos la informacion con el id secretaria para poder eliminar
        //Eliminar al usuario asociado
        $user = $secretaria->user;
        $user->delete();

        //Eliminar a la secretaria
        $secretaria->delete();

        return redirect()->route('admin.secretarias.index')
            ->with('mensaje', 'Se Elimino satisfactoriamente')
            ->with('icono', 'success');
    }

    public function apiIndex()
    {
        // Lista todas las secretarias con su usuario en JSON
        $secretarias = Secretaria::with('user')->get();
        return response()->json($secretarias);
    }

    public function apiShow($id)
    {
        // Muestra una secretaria por ID con su usuario relacionado
        $secretaria = Secretaria::with('user')->findOrFail($id);
        return response()->json($secretaria);
    }

    public function apiStore(Request $request)
    {
        // Misma validación que tu store()
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'dni' => 'required|unique:secretarias',
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email'    => 'required|max:255|unique:users', // Correo único y válido
            'password' => 'required|max:250|confirmed',     // Contraseña obligatoria, confirmada
        ]);

        // Crear usuario
        $usuario = new User();
        $usuario->name     = $request->nombres;
        $usuario->email    = $request->email;
        $usuario->password = Hash::make($request['password']);
        $usuario->save();

        // Crear secretaria
        $secretaria = new Secretaria();
        $secretaria->user_id         = $usuario->id;
        $secretaria->nombres         = $request->nombres;
        $secretaria->apellidos       = $request->apellidos;
        $secretaria->dni             = $request->dni;
        $secretaria->celular         = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->direccion       = $request->direccion;
        $secretaria->save();

        // Asignar rol
        $usuario->assignRole('secretaria');

        return response()->json([
            'message' => 'Secretaria creada satisfactoriamente',
            'data'    => $secretaria->load('user')
        ], 201);
    }

    public function apiUpdate(Request $request, $id)
    {
        $secretaria = Secretaria::with('user')->findOrFail($id);

        // Misma validación que tu update()
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'dni' => 'required|unique:secretarias,dni,' . $secretaria->id,
            'celular' => 'required',
            'fecha_nacimiento' => 'required',
            'direccion' => 'required',
            'email'    => 'required|max:255|unique:users,email,' . $secretaria->user->id,
            'password' => 'nullable|max:250|confirmed',
        ]);

        // Actualizar secretaria
        $secretaria->nombres          = $request->nombres;
        $secretaria->apellidos        = $request->apellidos;
        $secretaria->dni              = $request->dni;
        $secretaria->celular          = $request->celular;
        $secretaria->fecha_nacimiento = $request->fecha_nacimiento;
        $secretaria->direccion        = $request->direccion;
        $secretaria->save();

        // Actualizar usuario asociado
        $usuario = User::find($secretaria->user->id);
        $usuario->name  = $request->nombres;
        $usuario->email = $request->email;
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request['password']);
        }
        $usuario->save();

        return response()->json([
            'message' => 'Secretaria actualizada satisfactoriamente',
            'data'    => $secretaria->load('user')
        ]);
    }

    public function apiDestroy($id)
    {
        $secretaria = Secretaria::with('user')->findOrFail($id);

        // Eliminar usuario asociado
        $user = $secretaria->user;
        $user->delete();

        // Eliminar secretaria
        $secretaria->delete();

        return response()->json([
            'message' => 'Secretaria eliminada satisfactoriamente'
        ]);
    }
}
