<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Foto;

class FotoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $album_id = request('album_id');
        $album = Album::find($album_id);
        $fotos = Foto::where('album_id', $album_id)->get();
        return view('album.fotos', ['fotos' => $fotos, 'album' => $album]);
    }
}