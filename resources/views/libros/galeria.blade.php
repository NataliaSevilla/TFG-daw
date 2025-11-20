@extends('layouts/template')

@section('title', 'Galeria')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>

            <body>
                <div class="galeria">
                    <h1 class="h1 font-weight-bold text-center">Galeria de:
                        <span class="font-weight-bolder">{{ session('usuario') }}
                        </span>
                    </h1>

                    <div class="container mt-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="gallery">

                                    @foreach ($libros as $libro)
                                        <div class="gallery-item">
                                           
                                            @if ($libro->rutaImagen == 'ruta_por_defecto.jpg')
                                           <img class="img-fluid imgBBDD"
                                           src="{{ asset('/libros/noPortada.jpg') }}"
                                           alt="{{ $libro->Nombre }}">
                                            @else
                                                <img class="img-fluid imgBBDD" 
                                                src="{{ asset('../storage/app/' . $libro->rutaImagen) }}"
                                                alt="{{ $libro->Nombre }}">
                                            @endif
                                               
                                            <p>Nombre: {{ $libro->Nombre }}</p>
                                            <a href="{{ url('/mostrarLibro/' . $libro->id) }}">Ver info</a>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </body>

        </main>
    @else
        <!--  {{ redirect('/') }} -->
        <?php
        header('Location: http://localhost/stocklibros/public/');
        exit();
        ?>
    @endif


@endsection
