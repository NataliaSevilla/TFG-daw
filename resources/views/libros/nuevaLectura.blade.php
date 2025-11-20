@extends('layouts/template')

@section('title', 'Nueva lectura')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="nuevaLectura">
                <div class="nuevaLecturaIzquierda">


                    <div class="nuevaLectura_Resultado">

                        <h1 class="h1 font-weight-bold text-center">Sugerencia</h1>

                        @if ($libro)
                            <h6 class="h6 font-weight-bold text-center">Tu próxima lectura puede ser...{{ $libro->Nombre }}</h6>

                           
                            <img class="img-fluid mx-auto d-block" src="{{ asset('../storage/app/' . $libro->rutaImagen) }}"
                                alt=" {{ $libro->Nombre }}">
                            <p>Del género: {{ $libro->Tipo }}</p>
                        @else
                            <p>No se encontraron libros que cumplan con los criterios seleccionados.</p>
                        @endif
                    </div>

                    <div class="linkAtras-nuevaLectura">
                        
                        <a href="{{ url('/stockUser') }}">
                            <img class="img-fluid mx-auto d-block" src="{{ asset('imagenes/simbolos/atrasConColor.png') }}"
                                alt="Flecha hacia la izquierda, indicando volver a nuestro stcok.">
                        </a>
                        <p class="text-center">Volver a nuestro Stock:</p>
                    </div>

                </div>


                <div class="nuevaLecturaDerecha">

                    <div class="nuevaLectura_textoDerecha">
                        @if ($eleccion == 'nuevo')
                            <h2> Haz elegido:</h2>
                            <p>
                                <span>Nueva lectura:</span> Descubre nuevos mundos y personajes. Adéntrate en historias
                                emocionantes y expande
                                tus horizontes.
                            </p>
                        @else
                            <h2> Haz elegido:</h2>
                            <p>
                                <span> Releer un libro:</span> Reencuéntrate con personajes entrañables y revive momentos
                                inolvidables.
                                Reinterpreta la historia con una nueva perspectiva.
                            </p>
                        @endif
                    </div>
                    <div class="nuevaLectura_imagenDerecha">
                    </div>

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
