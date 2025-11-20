@extends('layouts/template')

@section('title', 'Stock')

@section('main')

    @extends('layouts/header')

    <main>
        <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
        @if (session()->has('usuario'))


            <div class="pagStockDeUser">
                <div class="pagStock-izDeUser">
                    <div class="cajaTablaDeUser">
                        <div class="tablaStockDeUser">
                            <h2 class="tituloStockUser display-5">Stock de Libros: {{ session('usuario') }}</h2>
                            <table class="tablaDeUser">
                                <thead>
                                    <tr>
                                        <th class="thColor" scope="col">Ver</th>
                                        <th class="thColor" scope="col">Portada</th>
                                        <th class="thColor" scope="col">Nombre</th>
                                        <th class="thColor" scope="col">Editorial</th>
                                        <th class="thColor" scope="col">Género</th>
                                        <th class="thColor" scope="col">Autor</th>
                                        <th class="thColor" scope="col">Editar</th>
                                        <th class="thColor" scope="col">Borrar</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <!-- bucle para ir mostrando los libros -->
                                    @foreach ($libros as $libro)
                                        <tr class="espacio">
                                            <td class="tdColor">
                                                <a href="{{ url('/mostrarLibro/' . $libro->id) }}" title="Ver">
                                                    <img class="verInfo img-fluid"
                                                        src="{{ asset('imagenes/simbolos/verMasConColor.png') }}"
                                                        alt="Ver mas información del libro">
                                                </a>
                                            </td>
                                            <td class="tdColor"><img class="img-fluid imgBBDD"
                                                    src="{{ asset('../storage/app/' . $libro->rutaImagen) }}"
                                                    alt="{{ $libro->Nombre }}"></td>
                                            <td class="tdColor">{{ $libro->Nombre }}</td>
                                            <td class="tdColor">{{ $libro->Editorial }}</td>
                                            <td class="tdColor">{{ $libro->Tipo }}</td>
                                            <td class="tdColor">{{ $libro->Autor }}</td>                                           
                                            <td class="tdColor">
                                                <!-- para ir editar un registro -->
                                                <a href="{{ url('/libros/' . $libro->id . '/edit') }}" title="Editar">
                                                    <img class="editarLibro img-fluid"
                                                        src="{{ asset('imagenes/simbolos/editarConColor.png') }}"
                                                        alt="Editar la información del libro">
                                                </a>
                                            </td>
                                            <td class="tdColor TDubicarTabla">
                                                <!-- Para eliminar un item se crea un formulario dentro de una celda. -->
                                                <form style="text-align: left;" class="formEliminarLibro"
                                                    action="{{ url('libros/' . $libro->id) }}" method="POST">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button type="submit">
                                                        <img class="img-fluid"
                                                            src="{{ asset('imagenes/simbolos/borrarConColor.png') }}"
                                                            alt="Papelera" title="Borrar elemento">
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <!-- fin del bucle -->

                                </tbody>
                            </table>
                            <div class="paginacion">
                                <!-- Paginación -->
                                {{ $libros->links() }}
                            </div>

                            <!--Link para nuevo y buscar usando bootstrap se le da estilo para que la
                                             imagen este en el centro horizontalmente.-->
                            <div class="botones">
                                <div class="boton1 col-12 text-center">
                                    <a class="d-flex justify-content-center" href="{{ url('/buscarLibros') }}"
                                        title="Buscar">
                                        <img class="buscarLibro" src="{{ asset('imagenes/simbolos/buscarConColor.png') }}"
                                            alt="Buscar libros que cumplan una condición">
                                    </a>
                                </div>
                                <div class="boton2 col-12 text-center">
                                    <a class="d-flex justify-content-center" href="{{ url('libros/create') }}"
                                        title="Nuevo">
                                        <img class="nuevoLibro img-fluid"
                                            src="{{ asset('imagenes/simbolos/nuevoLibro.png') }}"
                                            alt="Agregar un nuevo libro"></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="pagStock-dchDeUser">
                    <div class="texto-pagStockDeUser">
                        <p>Se muestra listado de libros del usuario: <span
                                class="titularDelLibro">{{ session('usuario') }}</span>..</p>
                        <p>Donde puedes agregar nuevos libros, eliminarlos, ver su información y realizar búsquedas dentro
                            de tu biblioteca personal. Además, puedes realizar modificaciones y registrar nuevos libros.
                        </p>
                        <p>Quieres elegir una lectura nueva para ello haz clik:
                            <br> <a href="{{ url('/proximaLectura') }}" class="boton-centrado">Nueva lectura</a>
                        </p>
                        <p>Quieres ver una galería de las portadas de tus libros, para ello haz click
                            <br><a href="{{ url('/galeria')}}" class="boton-centrado">Ir a galería</a>
                        </p>
                    </div>
                    <div class="imagen-pagStockDeUser">
                        <img src="{{ asset('imagenes/imagenesLaterales/libro9.png') }}" alt="Pila de libros abiertos">
                    </div>
                </div>

            </div> <!--fin del div con class pagStock-->

            <!-- En el caso contrario que se redirija a la página de inicio -->
        @else
            <!--  {{ redirect('/') }} -->
            <?php
            header('Location: http://localhost/stocklibros/public/');
            exit();
            ?>
        @endif


    @endsection
