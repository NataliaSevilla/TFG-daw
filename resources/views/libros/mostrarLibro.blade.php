@extends('layouts/template')

@section('title', 'Info Libro')

@section('main')

    @extends('layouts/header')

    <main>
        <!-- Si esta el usuario registro puede ver la parte de stock de usuario. -->
        @if (session()->has('usuario'))
            <main>

                <div class="ontainer-verinfo">
                    <div class="verinfo-izquierda">
                        <!-- se recorre el bucle para ir poniendo los datos, aunque solo haya un
                                        solo item para recorrer -->
                        @foreach ($libro as $valor)
                            <h2 class="display-6">Título: {{ $valor->Nombre }}</h2>

                            <form action="" method="get">
                                @csrf
                                <!-- El autributo readonly, impide que el usuario lo modifique solo es lectura.-->
                                <!--Campo Editorial-->
                                <div class="labelEditorialVI"> <label for="Editorial" id="Editorial">Editorial:</label></div>
                                <div class="inputEditorialVI"><input type="text" name="Editorial" id="Editorial" readonly
                                        placeholder="{{ $valor->Editorial }}"></div>
                                <!--Campo Genero-->
                                <div class="labelGeneroVI"> <label for="Genero" id="Genero">Genero:</label></div>
                                <div class="inputGeneroVI"><input type="text" name="Genero" id="Genero" readonly
                                        placeholder="{{ $valor->Tipo }}"></div>
                                <!--Campo ISBN-->
                                <div class="labelISBNvi"><label for="ISBN" id="ISBN">ISBN:</label></div>
                                <div class="inputISBNvi"><input type="text" name="ISBN" id="ISBN" readonly
                                        placeholder="{{ $valor->isbn }}"></div>

                                <!--Campo páginas total-->
                                <div class="labelPtotalVI"> <label for="Ptotal" id="Ptotal">Páginas:</label></div>
                                <div class="inputPtotalVI"><input type="text" name="Ptotal" id="Ptotal" readonly
                                        placeholder="{{ $valor->pag_total }}">
                                </div>
                                <!--Campo páginas leídas-->
                                <div class="labelPLeidasVI"> <label for="PLeidas" id="PLeidas">Páginas leidas:</label>
                                </div>
                                <div class="inputPLeidasVI"><input type="text" name="PLeidas" id="PLeidas" readonly
                                        placeholder="{{ $valor->pag_actual }}"></div>

                                <!--Campo comentario-->
                                <div class="labelComentarioVI"> <label for="Comentario" id="Comentario">Comentario:</label>
                                </div>
                                <div class="texteareaComentarioVI">
                                    <textarea name="Comentario" id="Comentario" cols="35" rows="10" readonly>
                                     {{ $valor->Comentario }} 
                                </textarea>
                                </div>
                                <div class="linkAtras">
                                    <a href="{{ url('/stockUser') }}">
                                        <img src="{{ asset('imagenes/simbolos/atrasConColor.png') }}"
                                            alt="Flecha hacia la izquierda, indicando atrás.">
                                    </a>
                                </div>

                            </form>
                    </div>
                    <div class="verinfo-derecha">
                        <div class="imagen-verinfo">
                            <img class="img-fluid imgBBDD" src="{{ asset('../storage/app/' . $valor->rutaImagen) }}"
                                alt=" {{ $valor->Nombre }}">
                        </div>
                        <div class="texto-verinfo">
                            <p><span>Autor:</span> {{ $valor->Autor }} </p>
                        </div>
                    </div>
                </div>
        @endforeach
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
