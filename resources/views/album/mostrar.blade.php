@extends('layouts.app')

@section('content')
<div class="container">
    <p><a href="/album/crear" class="btn btn-primary"> Crear Álbum</a></p>
    @if(sizeof($albumes)>0)
        <div class="row">
            @foreach($albumes as $album)
                <div class="col-sm-6 col-md-4 col-12 pt-1">
                    <div class="card">
                        <h5 class="card-header">{{$album->nombre}}</h5>
                        <div class="card-body">
                            <p class="card-text">{{$album->descripcion}}</p>
                            <a href="/album/fotos?album_id={{$album->id}}" class="btn btn-info">Ver Fotos</a>
                            <a href="/album/actualizar?album_id={{$album->id}}" class="btn btn-success">Editar</a>
                            <a href="/album/eliminar?album_id={{$album->id}}" onclick="return confirm('¿Está seguro que desea eliminar? Recuerde que se eliminarán todas las fotos de este álbum')" class="btn btn-danger">Eliminar</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-danger">
            <p>Al parecer no tiene álbumes. Cree uno!</p>
        </div>
    @endif
</div>
@endsection