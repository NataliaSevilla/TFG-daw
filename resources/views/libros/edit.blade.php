@extends('layouts/template')

@section('title', 'Editar libro')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="ontainer-editarLibro">
                <div class="editarLibro-izquierda">
                    <h2 class="display-4">Editar registro</h2>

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
                    <form action="{{ url('libros/' . $libro->id) }}" method="post" enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <!--Campo Nombre-->
                        <div class="labelNombreLibroeditarLibro"><label for="nombre" id="nombre">Nombre:</label></div>
                        <div class="inputNombreLibroeditarLibro">
                            <input type="text" name="nombre" id="nombre" value="{{ $libro->Nombre }}">
                        </div>
                        <!--Campo ISBN-->
                        <div class="labelISBNeditarLibro"><label name="ISBN" for="ISBN" id="ISBN">ISBN:</label>
                        </div>
                    
                    
                        <div class="inputISBNeditarLibro"><label name="ISBN" for="ISBN" id="ISBN">{{ $libro->isbn }}</label>
                        </div>
                    
                        

                      <!--  
                        <div class="inputISBNeditarLibro">
                            <input type="text" for="ISBN" id="ISBN" name="ISBN" value="{{ $libro->isbn }}">
                        </div>
                    -->
                        <!--Campo Editorial-->
                        <div class="labelEditorialeditarLibro"> <label for="Editorial" id="Editorial">Editorial:</label>
                        </div>
                        <div class="inputEditorialeditarLibro">
                            <input type="text" name="Editorial" id="Editorial" value="{{ $libro->Editorial }}">
                        </div>

                        <!--Campo Autor-->
                        <div class="labelAutoreditarLibro"> <label for="Autor" id="Autor">Autor:</label></div>
                        <div class="inputAutoreditarLibro">
                            <input type="text" name="Autor" id="Autor" value="{{ $libro->Autor }}">
                        </div>
                        <!--Campo Genero-->
                        <div class="labelGeneroeditarLibro"> <label for="Genero" id="Genero">Genero:</label></div>
                        <div class="inputGeneroeditarLibro">
                            <select name="Genero" id="Genero">
                                <option value="">Selecciona género</option>
                                <option value="Fantasía">Fantasía</option>
                                <option value="Poética">Poética</option>
                                <option value="Drama">Drama</option>
                                <option value="Didáctico">Didáctico</option>
                                <option value="Romántica">Romántica</option>
                                <option value="Épica">Épica</option>
                                <option value="Histórica">Histórica</option>
                                <option value="Ciencia Ficción">Ciencia ficción</option>
                                <option value="Distópica">Distópica</option>
                                <option value="{{ $libro->Tipo}}" selected>{{ $libro->Tipo }}</option>
                            </select>
                        </div>
                        <!--Campo Comentario-->
                        <div class="labelComentarioeditarLibro"> <label for="Comentario" id="Comentario">Comentario:</label>
                        </div>
                        <div class="inputComentarioeditarLibro">
                            <textarea type="text" name="Comentario" id="Comentario" >{{ $libro->Comentario }}</textarea>
                        </div>
                        <!--Campo Portada-->
                        <div class="labelPortadaeditarLibro"> <label for="Portada" id="Portada">Portada:</label></div>
                        <div class="inputPortadaeditarLibro"><input type="file" name="Portada" id="Portada">
                        </div>

                        <!-- El atributo min="0" impide que el usuario ponga números negativos-->
                        <!--Campo Páginas total-->
                        <div class="labelPagTotaleditarLibro"> <label for="PagTotal" id="PagTotal">Total páginas:</label>
                        </div>
                        <div class="inputPagTotaleditarLibro">
                            <input type="number" name="PagTotal" id="PagTotal" value="{{ $libro->pag_total }}"
                                min="0">
                        </div>
                        <!--Campo Páginas leidas-->
                        <div class="labelPagLeidaseditarLibro"> <label for="PagLeidas" id="PagLeidas">Páginas
                                leidas:</label>
                        </div>
                        <div class="inputPagLeidaseditarLibro">
                            <input type="number" name="PagLeidas" id="PagLeidas" value="{{ $libro->pag_actual }}"
                                min="0">
                        </div>

                        <div class="inputSubmiteditarLibro"> <input type="submit" value="Editar"></div>

                    </form>
                </div>
                <div class="editarLibro-derecha">
                    <div class="imagen-editarLibro">
                        <img src="{{ asset('/imagenes/imagenesLaterales/libros8.png') }}"
                            alt="Una pila de libros y en lo alto una lámpara">
                    </div>
                    <div class="loader"></div>
                    <div class="texto-editarLibro">
                        <p>Para modificar la información de un registro.</p>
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
