@extends('layouts/template')

@section('title', 'Link de Interés')

@section('main')

    @extends('layouts/header')

    <main>
        <div class="pagLink">
            <div class="pagLink-iz">
                <h3 class="tituloListado text-center">Recomendaciones de lecturas según tus gustos</h3>

                <!-- Se recuperar los array donde viene la información de los links
                y se recorren con un bucle foreach y se crea el listado. -->

                <ul class="listado">
                    @foreach ($linksLeer as $clave => $valor)
                        <li>-> <a href="{{ $clave }}" target="_blank">{{ $clave }}</a>: {{ $valor }}</li>
                    @endforeach
                </ul>
                <h3 class="tituloListado text-center">Recomendaciones donde comprar</h3>
                <ul class="listado">
                    @foreach ($linksCompra as $clave2 => $valor2)
                        <li>-> <a href="{{ $clave2 }}">{{ $clave2 }}</a>: {{ $valor2 }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="pagLink-dch">
                <div class="texto-pagLink">
                    <p>
                        "Ofrecer una recomendación de lectura conlleva su propia complejidad. No es una tarea sencilla, ya
                        que los gustos literarios varían enormemente entre individuos. Lo que para ti puede ser un libro
                        fascinante, para otro podría resultar completamente insípido, relegado a la lista de obras
                        abandonadas. Es común escuchar que 'para gustos, los colores', pero podríamos extender esta máxima a
                        los libros y los autores, demostrando la diversidad de preferencias en el vasto mundo de la
                        literatura."
                        <form action="{{ url('home/resultado') }}" method="post">
                            @csrf

                            <label for="buscar" id="buscar">Buscar</label>
                            <input type="text" name="buscar" id="buscar">
                            <input type="submit" value="Buscar">
                        </form>
                    </p>
                </div>
                <div class="imagen-pagLink">
                    <img src="{{ asset('imagenes/imagenesLaterales/libros8.pngS') }}"
                        alt="Pergamino con una pluma para escribir un alta">
                </div>
            </div>
        </div>
    </main>


@endsection
