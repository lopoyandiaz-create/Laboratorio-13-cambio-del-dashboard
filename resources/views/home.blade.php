@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if (Session::has('correcto'))
                <div class="alert alert-success">
                    <strong>Realizado!</strong> Proceso Correcto.<br><br>
                    {{ Session::get('correcto') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">{{ __('Panel') }}</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('Bienvenido ')}}{{ Auth::user()->name }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection