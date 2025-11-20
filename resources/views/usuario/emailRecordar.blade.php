@extends('layouts/template')

@section('title', 'Crear Usuario')

@section('main')

    @extends('layouts/header')

    <main>
        <main>
            <div class="ontainer-recordarUsuario">
                <div class="recordarUsuario-izquierda">
                    <h2 class="display-6">Modificar contraseña</h2>

                    <!--  <form action="{{ url('recordado') }}" method="post"> -->
                    <form action="{{ url('editar') }}" method="post">
                        @csrf
                        <div class="labelEmailrecordarUsuario">
                            <label for="email" id="email">Email:</label>
                        </div>
                        <div class="inputEmailrecordarUsuario">
                            <input type="text" name="email" id="email" placeholder="Introduzca su email">
                        </div>

                        <div class="inputSubmitRecordarUsuario">
                            <input type="submit" value="Modificar">
                        </div>
                    </form>
                </div>
                <div class="recordarUsuario-derecha">
                    <div class="texto-recordarUsuario">
                        <p>Escriba su email para modificar su password, recuerde anotarlo para no olvidarlo!</p>
                    </div>
                    <div class="imagen-recordarUsuario">
                        <img src="{{ asset('imagenes/imagenesLaterales/olvidarConColor.png') }}"
                            alt="Persona cuya cabeza es un signo de interrogación.">
                    </div>
                </div>
            </div>


        </main>

    @endsection
