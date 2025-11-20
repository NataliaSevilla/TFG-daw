@extends('layouts/template')

@section('title', 'Resultado')

@section('main')


    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="pagresultadoB">
                <div class="pagresultadoB-iz">
                    <div class="cajaTabla">
                        <div class="tablaresultadoB">
                            <h1 class="h1 text-center mt-4 mb-3">Resultado de la búsqueda: {{ $resultado }}</h1>

                            <!-- si hay resultado de la busqueda mostrará la tabla -->
                            @if (isset($libros) && $libros->count() > 0)
                                <table id="datatable">
                                    <thead>
                                        <tr>
                                            <th class="thColor" scope="col">Portada</th>
                                            <th class="thColor" scope="col">Nombre</th>
                                            <th class="thColor" scope="col">Editorial</th>
                                            <th class="thColor" scope="col">Género</th>
                                            <th class="thColor" scope="col">Autor</th>
                                            <th class="thColor" scope="col">Dueño</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Con un bucle recorremos los datos de la tabla Libros
                                      de la BBDD y los pintamos en la tabla  -->
                                        @foreach ($libros as $libro)
                                            <tr>
                                                <td class="tdColor"><img class="img-fluid imgBBDD"
                                                        src="{{ asset('../storage/app/' . $libro->rutaImagen) }}"
                                                        alt="{{ $libro->Nombre }}"></td>
                                                <td class="tdColor">{{ $libro->Nombre }}</td>
                                                <td class="tdColor">{{ $libro->Editorial }}</td>
                                                <td class="tdColor">{{ $libro->Tipo }}</td>
                                                <td class="tdColor">{{ $libro->Autor }}</td>
                                                <td class="tdColor">{{ $libro->Dueño }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <!-- si NO hay resultado de la busqueda mostrará un Texto -->
                                <br>
                                <h5 class="h5 text-center mt-4 mb-3">No hay resultado que mostrar</h5>
                                <a class="text-center mt-4 mb-3" href="{{ url('home/link') }}">Ver donde comprar</a>

                            @endif
                            <!-- 3 saltos de líneas para que se vea la paginación...  -->
                               <br>
                               <br>
                               <br>
                        </div>
                    </div>
                    
                    <!-- Link para volver a la página de stock del usuario -->
                    <div class="linkAtras">
                        <a href="{{ url('/stockUser') }}">
                            <img src="{{ asset('imagenes/simbolos/atrasConColor.png') }}"
                                alt="Flecha hacia la izquierda, indicando atrás.">
                        </a>
                    </div>
                </div>
                <div class="pagresultadoB-dch">
                    <div class="texto-pagresultadoB">
                        <p>Se muestra el resultado de la busqueda hecha por el usuario
                            <strong>{{ session('usuario') }}</strong>.
                        </p>
                        <br>
                        <p>Puedes volver a ver tu stock si haces click en la flecha.</p>
                    </div>
                    <div class="imagen-pagresultadoB">
                        <img src="{{ asset('imagenes/imagenesLaterales/libros2.png') }}"
                            alt="Pergamino con una pluma para escribir un alta">
                    </div>
                </div>
            </div>
         <!-- Para usar Jquery, para el dataTable -->
         <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
         <!-- Script  para usar dataTable -->
         <script src="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.1/r-3.0.0/datatables.min.js"></script>
         <!-- Scrip con las configuración de la dataTable -->
         <script src="{{ url('js/datatable.js') }}"></script>


        </main>
    @else
        <!-- En el caso contrario que se redirija a la página de inicio -->
        <!--  {{ redirect('/') }} -->
        <?php
        header('Location: http://localhost/stocklibros/public/');
        exit();
        ?>
    @endif <!-- If de si el usuario esta logueado o no. -->


@endsection
