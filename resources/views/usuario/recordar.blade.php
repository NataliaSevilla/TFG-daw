@extends('layouts/template')

@section('title', 'Crear Usuario')

@section('main')

    @extends('layouts/header')

    <main>
        <div class="ontainer-usuarioRecordado">
            <div class="usuarioRecordado-izquierda">
                <h2 class="display-6">Recordar usuario y contraseña</h2>

                <div class="informacionUsuario">
                 @foreach($usuario as $user)
                 <div class="labelEmailUsuarioRecordado"><label for="email" id="email">Email:</label></div>
                 <div class="inputEmailUsuarioRecordado">
                    <label for="email" id="email">Tu email es: {{ $user->email }} </label>
                </div>
                 <div class="labelNombreUsuarioRecordado"><label for="nombre" id="nombre">Nombre:</label></div>
                 <div class="inputNombreUsuarioRecordado">
                    <label for="nombre" id="nombre">Tu usuario es: {{ $user->Nombre }} </label>
                </div>
                 <div class="labelPassUsuarioRecordado"><label for="pass" id="pass">Password:</label></div>
                 <div class="inputPassUsuarioRecordado">
                    <label for="pass" id="pass">Tu password es: {{ $user->Password }} </label>
                </div>
                 <div class="usuarioRecordado-Link">
                 @endforeach
                        <a href="{{ url('/login')}}">Volver</a>
                    </div>
                </div>
            </div>
            <div class="usuarioRecordado-derecha">
                <div class="texto-usuarioRecordado">
                    <p>Te recordamos tus datos para poder loguearte</p>
                </div>
                <div class="imagen-usuarioRecordado">
                    <img src="{{ asset('imagenes/imagenesLaterales/olvidarConColor.png') }}" alt="Persona cuya cabeza es un signo de interrogación.">
                </div>
            </div>
        </div>

    </main>

@endsection
