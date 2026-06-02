<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ActualizarPerfilRequest;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{

    public function index()
    {
        return 'Mostrando Perfil de Usuario';
    }

    public function getActualizar()
    {
        return view('usuario.actualizar');
    }

    public function postActualizar(ActualizarPerfilRequest $request)
    {
        $usuario = Auth::user();
        $usuario->name = $request->get('nombre');
        
        if ($request->has('password')) {
            $usuario->password = bcrypt($request->get('password'));
        }
        
        $usuario->save();
        
        return redirect('/home')->with('correcto', 'Su perfil ha sido actualizado correctamente.');

    }
}