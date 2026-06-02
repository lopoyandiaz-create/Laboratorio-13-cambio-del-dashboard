@extends('layouts.app')

@section('content')
<div class="container">
    <p><a href="/foto/crear?album_id={{$album->id}}" class="btn btn-primary">Crear Foto</a></p>
    <h4>Fotos del álbum: {{$album->nombre}}</h4>
    @if(sizeof($fotos)>0)
        <div class="row">
            @foreach($fotos as $foto)
                <div class="col-sm-6 col-md-4 col-12 pt-1">
                    <div class="card">
                        <h5 class="card-header">{{$foto->nombre}}</h5>
                        <div class="card-body">
                            <img src="{{$foto->ruta}}" class="img-fluid">
                            <p class="card-text mt-2">Descripción foto {{$foto->id}}</p>
                            <a href="/foto/editar?foto_id={{$foto->id}}" class="btn btn-success">Editar</a>
                            <a href="/foto/eliminar?foto_id={{$foto->id}}" class="btn btn-danger">Eliminar</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-danger">
            <p>Al parecer no tiene fotos en este álbum.</p>
        </div>
    @endif
</div>
@endsection