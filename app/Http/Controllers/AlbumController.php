<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Album;

class AlbumController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $usuario = Auth::user();
        $albumes = $usuario->albums;
        return view('album.mostrar', ['albumes' => $albumes]);
    }

    public function getCrear()
    {
        return 'Mostrando Formulario de Creación de Álbum';
    }
}