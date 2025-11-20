@extends('layouts/template')

@section('title', 'Nueva lectura')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="proximaLectura">
                <div class="proximaLecturaIzquierda">

                    <div class="textoProximaLectura">
                        <p>¿Qué te apetece hoy? ¿Empezar una nueva aventura literaria o revisitar un viejo favorito?
                        </p>

                        <p class="texto-centrado">Elige tu próxima lectura:
                        </p>
                        <p>
                            <span>Nueva lectura:</span> Descubre nuevos mundos y personajes. Adéntrate en historias
                            emocionantes y expande
                            tus horizontes.
                        </p>
                        <p>
                            <span> Releer un libro:</span> Reencuéntrate con personajes entrañables y revive momentos
                            inolvidables.
                            Reinterpreta la historia con una nueva perspectiva.
                        </p>
                        <p class="texto-centrado"><span>¡Tu decides {{ session('usuario') }}!</span>
                        </p>
                    </div>
                    <div class="formulario-lectura">

                        <!-- Si da error al validar mostrará los errores. -->

                        @if ($errors->any())

                            <!-- de bootstrap se usa un estilo de alert que se puede cerrar
                        se quita el atributo strong y se crea una lista.-->

                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <ul>
                                    <!-- saca todo los errores que haya-->
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        @endif

                        <form action="{{ url('libros/nuevaLectura') }}" method="post" enctype="multipart/form-data">

                            <!-- se crea un token, crea un input token no visible. -->
                            @csrf

                            <label for="lectura">Que quieres hacer:</label>
                            <select name="eleccion_lectura" id="eleccion_lectura">
                                <option value="nuevo">Nueva Lectura</option>
                                <option value="releer">Releer un libro</option>
                            </select>
                            <input type="submit" value="Elegir lectura">
                        </form>

                    </div>

                    <div class="linkAtras-lectura">
                        <a href="{{ url('/stockUser') }}">
                            <img src="{{ asset('imagenes/simbolos/atrasConColor.png') }}"
                                alt="Flecha hacia la izquierda, indicando volver a nuestro stcok.">
                        </a>
                    </div>

                </div>


                <div class="proximaLecturaDerecha">

                </div>
            </div>

        </main>
    @else
        <!--  {{ redirect('/') }} -->
        <?php
        header('Location: http://localhost/stocklibros/public/');
        exit();
        ?>
    @endif


@endsection
