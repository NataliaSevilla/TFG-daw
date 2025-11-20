@extends('layouts/template')

@section('title', 'Crear Usuario')

@section('main')

    @extends('layouts/header')

    <main>
        <div class="ontainer-altaUsuario">
            <div class="altaUsuario-izquierda">
                <h2 class="h2 display-6">Alta usuario</h2>

                <!-- si al usar y validar el formulario hay errores.-->
                @if ($errors->any())

                    <!-- usamos de bootstrap un estilo de alert que se puede cerrar
                                        y creamos una lista para mostar los errores.-->

                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul>
                            <!-- saca todo los errores que haya-->
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                @endif

                <!-- controlar errores si al crear un usuario tiene el mismo email que otro.-->
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif


                <form action="{{ url('usuario') }}" method="post">

                    <!--Esta directiva se utilizar para insertar un campo de token CSRF (Cross-Site Request Forgery) en tu formulario y el token CSRF es una medida de seguridad para proteger contra este tipo de ataques.
                                            -->
                    @csrf

                    <div class="labelNombre">
                        <label for="nombre" id="nombre">Nombre:</label>
                    </div>
                    <div class="inputNombre">
                        <!-- {{ old('campo') }} Si no esta correcto matiene el valor dado para no tener
                                        que escribir todo de nuevo.-->
                        <input type="text" name="nombre" id="nombre" placeholder="Introduzca un nombre"
                            value="{{ old('nombre') }}">
                    </div>
                    <div class="labelEmail">
                        <label for="email" id="email">Email:</label>
                    </div>
                    <div class="inputEmail">
                        <input type="email" name="email" for="email" id="email" placeholder="Introduzca email"
                            value="{{ old('email') }}">
                    </div>
                    <div class="labelPass">
                        <label for="password" id="password">Contraseña:</label>
                    </div>
                    <div class="inputPass">
                        <input type="password" name="password" id="password1" placeholder="Introduzca contraseña"
                            value="{{ old('password') }}">
                        <!-- <span class="show-password" onclick="togglePassword()">👁️</span> -->
                    </div>
                    <div class="labelPass2">
                        <label for="password_confirmation" id="password_confirmation">Repite contraseña:</label>
                    </div>
                    <div class="inputPass2">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            placeholder="Introduzca contraseña" value="{{ old('password') }}">
                        <!-- <span class="show-password" onclick="togglePassword()">👁️</span> -->
                    </div>

                    <div class="inputSubmitUsuarioAlta">
                        <input type="submit" value="Registrar">
                    </div>
                </form>
            </div>
            <div class="altaUsuario-derecha">
                <div class="texto-altaUsuario">
                    <p>Su contraseña:
                        <br>
                        <br> De 4 a 10 caracteres.
                        <br> Al menos una letra mayúscula.
                        <br> Al menos una letra minúscula.
                        <br> Un número.
                        <br> Un caracter especial: @$!%*#?&.
                    </p>

                </div>
                <div class="imagen-altaUsuario">
                    <img src="{{ asset('imagenes/imagenesLaterales/libros-alta.png') }}"
                        alt="Pergamino con una pluma para escribir un alta">
                </div>
            </div>
        </div>

    </main>


@endsection
