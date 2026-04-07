<?php

namespace App\Http\Controllers;

use App\Models\User; // Importa el modelo User (tabla users)
use Illuminate\Http\Request; // Para manejar solicitudes HTTP
use Illuminate\Support\Facades\Hash; // Para encriptar contraseñas

class UsuarioController extends Controller
{
    // =============================
    // FUNCIÓN INDEX (LISTAR USUARIOS)
    // =============================
    public function index()
    {
        // Traer todos los usuarios de la base de datos
        $usuarios = User::all();

        // Retorna la vista con los usuarios en la variable "usuarios"
        return view('admin.usuarios.index', compact('usuarios'));
    }

    // =============================
    // FUNCIÓN CREATE (FORMULARIO NUEVO)
    // =============================
    public function create()
    {
        // Retorna la vista donde se mostrará el formulario de registro
        return view('admin.usuarios.create');
    }

    // =============================
    // FUNCIÓN STORE (GUARDAR USUARIO)
    // =============================
    public function store(Request $request)
    {
        // Validaciones del formulario
        $request->validate([
            'name'     => 'required|max:255',                     // Nombre obligatorio
            'email'    => 'required|email|max:255|unique:users', // Correo único y válido
            'password' => 'required|max:250|confirmed',     // Contraseña obligatoria, mínimo 6, confirmada
        ]);

        // Crear un nuevo objeto de usuario
        $usuario = new User();
        $usuario->name     = $request->name; // Asignar nombre
        $usuario->email    = $request->email; // Asignar email
        $usuario->password =Hash::make($request['password']); // Encriptar contraseña
        $usuario->save(); // Guardar en la BD

        // Redirige con mensaje de éxito
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario creado satisfactoriamente')
            ->with('icono', 'success');
    }

    // =============================
    // FUNCIÓN SHOW (MOSTRAR DETALLES DE UN USUARIO)
    // =============================
    public function show($id)
    {
        // Busca el usuario por ID, si no existe lanza error 404
        $usuario = User::findOrFail($id);

        // Retorna la vista con el usuario encontrado
        return view('admin.usuarios.show', compact('usuario'));
    }

    // =============================
    // FUNCIÓN EDIT (FORMULARIO DE EDICIÓN)
    // =============================
    public function edit($id)
    {
        // Busca el usuario por ID
        $usuario = User::findOrFail($id);

        // Retorna la vista con los datos cargados para editar
        return view('admin.usuarios.edit', compact('usuario'));
    }

    // =============================
    // FUNCIÓN UPDATE (ACTUALIZAR USUARIO)
    // =============================
    public function update(Request $request, $id){

        // Busca el usuario, si no existe lanza error 404
        $usuario = User::find($id);
        // Validaciones del formulario
        $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|max:255|unique:users,email,' .$id, // Permite usar el mismo correo del usuario actual
            'password' => 'nullable|max:250|confirmed', // La contraseña puede ser opcional
        ]);


        // Actualiza los campos
        $usuario->name  = $request->name;
        $usuario->email = $request->email;

        // Si el formulario incluye una nueva contraseña, se encripta y actualiza
        if ($request->filled('password')) {
            $usuario->password =Hash::make($request['password']);
        }

        // Guardar cambios
        $usuario->save();

        // Redirige con mensaje de éxito
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Usuario actualizado satisfactoriamente')
            ->with('icono', 'success');
    }

    // =============================
    // FUNCIÓN DESTROY (ELIMINAR USUARIO)
    // =============================
    public function confirmDelete($id)
    {
        // Busca el usuario por ID
        $usuario = User::findOrFail($id);

        // Redirige con mensaje de éxito
        return view('admin.usuarios.delete', compact('usuario'));
    }
    public function destroy($id){
        User::destroy($id);
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Se elimino al usuario satisfactoriamente')
            ->with('icono', 'success');
    }

    public function apiIndex()
    {
        // Lista todos los usuarios
        $usuarios = User::all();
        return response()->json($usuarios);
    }

    public function apiShow($id)
    {
        // Muestra un usuario por ID
        $usuario = User::findOrFail($id);
        return response()->json($usuario);
    }

    public function apiStore(Request $request)
    {
        // Misma validación que tu store()
        $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|email|max:255|unique:users',
            'password' => 'required|max:250|confirmed',
        ]);

        $usuario = new User();
        $usuario->name     = $request->name;
        $usuario->email    = $request->email;
        $usuario->password = Hash::make($request['password']);
        $usuario->save();

        return response()->json([
            'message' => 'Usuario creado satisfactoriamente',
            'data'    => $usuario
        ], 201);
    }

    public function apiUpdate(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        // Misma validación que tu update()
        $request->validate([
            'name'     => 'required|max:255',
            'email'    => 'required|max:255|unique:users,email,' . $id,
            'password' => 'nullable|max:250|confirmed',
        ]);

        $usuario->name  = $request->name;
        $usuario->email = $request->email;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request['password']);
        }

        $usuario->save();

        return response()->json([
            'message' => 'Usuario actualizado satisfactoriamente',
            'data'    => $usuario
        ]);
    }

    public function apiDestroy($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return response()->json([
            'message' => 'Usuario eliminado satisfactoriamente'
        ]);
    }
}
