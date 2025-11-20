@extends('layouts/template')

@section('title', 'Buscar')

@section('main')

    @extends('layouts/header')

    <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
    @if (session()->has('usuario'))
        <main>
            <div class="ontainer-buscarLibro">
                <div class="buscarLibro-izquierda">
                    <h2 class="display-6">Buscar</h2>

                    <form action="{{ url('/resultadoBusqueda') }}" method="post" id="buscador">
                        @csrf

                        <!--Campo Nombre-->
                        <div class="labelNombreLibroB">
                            <label for="nombre" id="nombre">Nombre:</label>
                        </div>
                        <div class="inputNombreLibroB">
                            <input type="text" name="nombre" id="nombre" placeholder="Introduzca un nombre"
                                oninput="habilitarCampos(this)">
                        </div>
                        <!--Campo Editorial-->
                        <div class="labelEditorialB"> <label for="Editorial" id="Editorial">Editorial:</label></div>
                        <div class="inputEditorialB"><input type="text" name="Editorial" id="Editorial"
                                placeholder="Introduzca Editorial" oninput="habilitarCampos(this)"></div>
                        <!--Campo Autor-->
                        <div class="labelAutorB"> <label for="Autor" id="Autor">Autor:</label></div>
                        <div class="inputAutorB"><input type="text" name="Autor" id="Autor"
                                placeholder="Introduzca Autor" oninput="habilitarCampos(this)"></div>
                        <!--Campo Genero-->
                        <div class="labelGeneroB"> <label for="Genero" id="Genero">Genero:</label></div>
                        <div class="inputGeneroB">
                            <select class="selectGenero" name="Genero" id="Genero" oninput="habilitarCampos(this)">
                                <option value="" selected>Selecciona género</option>
                                <option value="fantasía">Fantasía</option>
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
                        <!--Campo  leido-->
                        <div class="labelLeidoB"> <label for="leido" id="leido">Leido</label></div>
                        <div class="inputLeidoB">
                            <select class="selectLeido" name="leido" id="leido" oninput="habilitarCampos(this)">
                                <option value="" selected>Selecciona</option>
                                <option value="si">Si</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="inputSubmitbuscarLibro"> <input type="submit" value="Buscar"></div>
                       
                        <div class="linkAtrasBuscar">
                            <a href="{{ url('/stockUser') }}">
                                <img src="{{ asset('imagenes/simbolos/atrasConColor2.png') }}"
                                    alt="Flecha hacia la izquierda, indicando atrás.">
                            </a>
                        </div>
                        
                    </form>
                    <!-- Link para volver a la página de stock del usuario -->

                </div>
                <div class="buscarLibro-derecha">
                    <div class="imagen-buscarLibro">
                        <img src="{{ asset('imagenes/imagenesLaterales/libros13.png') }}"
                            alt="Una pila de libros con una lupa">
                    </div>
                    <div class="texto-buscarLibro">
                        <p>Filtra por uno o mas de un campo para hacer una busqueda.</p>
                    </div>
                </div>
            </div>

            <!-- Script para invalidar los input o select que no serán pasado al servidor
                    Solo se puede pasar uno.
                NO SE APLICA EL SCRIPT.  -->
            <script src="{{ url('js/unDatoBusqueda2.js') }}"></script>

        </main>
        <!-- En el caso contrario que se redirija a la página de inicio -->
    @else
        <?php
        header('Location: http://localhost/stocklibros/public/');
        exit();
        ?>
    @endif
@endsection
