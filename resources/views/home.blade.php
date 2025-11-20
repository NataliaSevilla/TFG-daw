@extends('layouts/template')

@section('title', 'StockLibros')


@section('main')

    @extends('layouts/header')

    <main>

        <?php
        //phpinfo();
        ?>
        <div class="mainPrincipal">
            <div class="lateral-izq">
                <div class="nada"></div>
                <div class="imagen-lateral-I">
                    <img src="{{ asset('libros/libros11.png') }}" alt="Dos columnas de libros apilados">
                </div>
            </div>
            <div class="central">
                <div class="main-texto">
                    <h1 class="text-center text-dark titulo-libros">LIBROS STOCK</h1>                    
                    <p>¿Te ahogas en un mar de libros?. ¿Pierdes la cuenta de los que tienes? ¿No sabes qué libros ya has leído o cuáles están disponibles en tu familia?                      
                        <strong>¡Deja de acumular y empieza a organizar!</strong></p>
                      <p> En esta web podrás: </p>                     
                      <ul>
                        <li>Registrar tu colección completa de libros.</li>
                        <li>Ver las colecciones de otros miembros de tu familia o amigos.</li>
                        <li>Saber qué libros comprar o pedir prestado.</li>
                        <li>Evitar comprar duplicados.</li>
                        <li>Marcar libros como leídos o pendientes.</li>
                        <li>Organizar por título, autor, género y más.</li>
                        <li>Compartir tu biblioteca con otros usuarios.</li>
                      </ul>             
                </div>
                <div class="main-imagen">
                    <img src="{{ asset('/imagen-principal/imagen.png') }}"
                        alt="Chica morena que sostiene un libro entre las mamos que esta leyendo">
                </div>
            </div>
            <div class="lateral-derch">
                <div class="texto-lateral-D">
                    <h3> ¡Toma el control de tu biblioteca y disfruta de tus libros al máximo!</h3>
                  
                </div>
                <div class="imagen-lateral-D">
                    <img src="{{ asset('/libros/libros1.png') }}" alt="Libros apilados con una linda flor en la cima">
                </div>
            </div>
        </div>
    </main>

@endsection
