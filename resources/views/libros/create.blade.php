@extends('layouts/template')

@section('title', 'Nuevo libro')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="ontainer-nuevoLibro">
                <div class="nuevoLibro-izquierda">
                    <h2 class="display-4">Nuevo registro</h2>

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

                    <!-- El método post se va a la funcion update de la LibrosController-->
                    <form action="{{ url('libros/store') }}" method="post" enctype="multipart/form-data">

                        <!-- se crea un token, crea un input token no visible. -->
                        @csrf

                        <!--Campo Nombre-->
                        <div class="labelNombreLibronuevoLibro"><label for="nombre" id="nombre">Nombre:</label></div>
                        <div class="inputNombreLibronuevoLibro"><input type="text" name="nombre" id="nombre"
                                placeholder="Introduzca un nombre" value="{{ old('nombre') }}"></div>
                        <!--Campo ISBN-->
                        <div class="labelISBNnuevoLibro"><label name="ISBN" for="ISBN" id="ISBN">ISBN:</label>
                        </div>
                        <div class="inputISBNnuevoLibro"><input type="text" name="ISBN" for="ISBN" id="ISBN"
                                placeholder="Introduzca ISBN" value="{{ old('ISBN') }}">
                        </div>
                        <!--Campo Editorial-->
                        <div class="labelEditorialnuevoLibro"> <label for="Editorial" id="Editorial">Editorial:</label>
                        </div>
                        <div class="inputEditorialnuevoLibro"><input type="text" name="Editorial" id="Editorial"
                                placeholder="Introduzca Editorial" value="{{ old('Editorial') }}"></div>
                        <!--Campo Autor-->
                        <div class="labelAutornuevoLibro"> <label for="Autor" id="Autor">Autor:</label></div>
                        <div class="inputAutornuevoLibro"><input type="text" name="Autor" id="Autor"
                                placeholder="Introduzca Autor" value="{{ old('Autor') }}"></div>
                        <!--Campo Genero-->
                        <div class="labelGeneronuevoLibro"> <label for="Genero" id="Genero">Genero:</label></div>
                        <div class="inputGeneronuevoLibro">
                            <select name="Genero" id="Genero">
                                <option selected value="fantasía">Fantasía</option>
                                <option value="poetica">Poética</option>
                                <option value="dramatica">Drama</option>
                                <option value="didactico">Didáctico</option>
                                <option value="romantica">Romántica</option>
                                <option value="epica">Épica</option>
                                <option value="historica">Histórica</option>
                                <option value="cienciaF">Ciencia ficción</option>
                                <option value="distopica">Distópica</option>
                            </select>
                        </div>
                        <!--Campo Comentario-->
                        <div class="labelComentarionuevoLibro"> <label for="Comentario" id="Comentario">Comentario:</label>
                        </div>
                        <div class="inputComentarionuevoLibro">
                            <textarea type="text" name="Comentario" id="Comentario"></textarea>
                        </div>
                        <!--Campo Portada-->
                        <div class="labelPortadanuevoLibro"> <label for="Portada" id="Portada">Portada:</label></div>
                        <div class="inputPortadanuevoLibro"><input type="file" name="Portada" id="Portada">
                        </div>
                        <!-- El atributo min="0" impide que el usuario ponga números negativos-->
                        <!--Campo Páginas total-->
                        <div class="labelPagTotalnuevoLibro"> <label for="PagTotal" id="PagTotal">Total páginas:</label>
                        </div>
                        <div class="inputPagTotalnuevoLibro"><input type="number" name="PagTotal" id="PagTotal"
                                min="0" value="{{ old('PagTotal') }}"></div>
                        <!--Campo Páginas leidas-->
                        <div class="labelPagLeidasnuevoLibro"> <label for="PagLeidas" id="PagLeidas">Páginas leidas:</label>
                        </div>
                        <div class="inputPagLeidasnuevoLibro"><input type="number" name="PagLeidas" id="PagLeidas"
                                min="0" value="{{ old('PagLeidas', 0) }}"></div>

                        <div class="nuevoLibroinputSubmitNuevoLibro"> <input type="submit" value="Registrar"></div>

                    </form>
                    <!-- para agregar la animación del lapiz (loader) y poder centralo con bootstrap en horizontal -->
                    <div class="loader col-12 mx-auto"></div>
                </div>

                <div class="nuevoLibro-derecha">
                    <div class="texto-nuevoLibro">
                        <p>Crea un nuevo registro.</p>
                    </div>
                    <div class="imagen-nuevoLibro">
                        <img src="{{ asset('/libros/libros-alta.png') }}"
                            alt="Un pergamino y en la parte inferior una pila de libros">
                    </div>
                </div>
            </div>

        </main>

        <!-- En el caso contrario que se redirija a la página de inicio -->
    @else
        <!--  {{ redirect('/') }} -->
        <?php
        header('Location: http://localhost/stocklibros/public/');
        exit();
        ?>
    @endif
@endsection
