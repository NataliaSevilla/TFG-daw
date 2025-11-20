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

                <p>Lo buscado es: {{ $loBuscado }}</p>
                <p>Para ver el resultado:
                <ul class="listado">
                    @foreach ($web as $clave => $valor)
                        <li>-> <a href="{{ $valor }}" target="_blank">{{ $clave }}</a></li>
                    @endforeach
                </ul>
                </p>
            </div>
            <div class="pagLink-dch">
                <div class="texto-pagLink">
                    <p>
                        "Resultado

                    </p>
                </div>
                <div class="imagen-pagLink">
                    <img src="{{ asset('imagenes/imagenesLaterales/libros8.png') }}"
                        alt="Pergamino con una pluma para escribir un alta">
                </div>
            </div>
        </div>
    </main>


@endsection
