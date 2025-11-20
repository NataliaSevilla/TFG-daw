@extends('layouts/template')

@section('title', 'Crear Usuario')

@section('main')

    @extends('layouts/header')

    <main>
        <div class="ontainer-iniciarSesion">
            <div class="iniciarSesion-izquierda">
                <h2 class="display-6">Iniciar sesión</h2>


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

                <form action="{{ url('/iniciarSesion') }}" method="post">
                    @csrf

                    <!-- email -->
                    <div class="labelEmailiniciarSesion"><label for="email" id="email">Email:</label>
                    </div>
                    <div class="inputEmailiniciarSesion"><input type="email" name="email" id="email"
                            placeholder="Introduzca email"></div>

                   
                    <!-- password -->
                    <div class="labelPassiniciarSesion"> <label for="password" id="password">Contraseña:</label></div>
                    <div class="inputPassiniciarSesion"><input type="password" name="password" id="password"
                            placeholder="Introduzca contraseña"></div>
                            
                     <!-- Boton iniciar sesión -->
                    <div class="boton-iniciarSesion">
                        <input type="submit" id="iniciarSesion" value="Iniciar Sesión">
                    </div>
                     <!-- Link para recordar datos -->
                    <div class="boton-recordarUsuario">
                    <a href=" {{ url('/emailRecordar') }}">No recuerdo</a>
                       <!-- <a href="{{ url('/usuarios/editar')}}">No recuerdo</a> -->
                    </div>


                </form>
            </div>
            <div class="iniciarSesion-derecha">
                <div class="texto-iniciarSesion">
                    <p>Acceso a tu cuenta. Recuerda ingresar tu nombre de usuario y contraseña. Si no lo recuerdas, selecciona la opción “no recuerdo”.</p>
                </div>
                <div class="imagen-iniciarSesion">
                    <img src="{{ asset('imagenes/imagenesLaterales/iniciar.png') }}"
                        alt="Mano con una pluma escribiendo los datos para inciar sesion.">
                </div>
            </div>
        </div>
    </main>

@endsection
