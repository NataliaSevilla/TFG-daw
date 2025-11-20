<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- normalize.css -->
    <link rel="stylesheet" href="{{ asset('css/normalize.css') }}" type="text/css">
    <!-- JS para mostrar contraseña de la página alta de usuario.-->
    <script src="{{ asset('js/showPassword.js') }}"></script>
    <!-- usamos bootraps para CCS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- css con tailwind -->
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <!-- Estilos para header y footer-->
    <link rel="stylesheet" href="{{ asset('css/header-footer.css') }}" type="text/css">
    <!-- estiilos para la página principal -->
    <link rel="stylesheet" href="{{ asset('css/mainPrincipal.css') }}">
    <!-- estilos para la página de alta de un usuario -->
    <link rel="stylesheet" href="{{ asset('css/alta-usuario.css') }}">
    <!-- estilos para la página de link -->
    <link rel="stylesheet" href="{{ asset('css/pagLinks.css') }}">
    <!-- estilos para la página de stock General -->
    <link rel="stylesheet" href="{{ asset('css/pagStockG.css') }}">
    <!-- Estilos para la página cuando se inicia sesion. -->
    <link rel="stylesheet" href="{{ asset('css/iniciar-sesion.css') }}">
    <!-- Estilos para la página para recuperar datos -->
    <link rel="stylesheet" href="{{ asset('css/recordarUsuario.css') }}">
    <!-- Estilos para la página después de recuperar los datos de usuario -->
    <link rel="stylesheet" href="{{ asset('css/usuarioRecordado.css') }}">
    <!-- Estilos para el stock de usario -->
    <link rel="stylesheet" href="{{ asset('css/stockDeUsuario.css') }}">
    <!-- Estilos para editar un libro -->
    <link rel="stylesheet" href="{{ asset('css/editarLibros.css') }}">
    <!-- Estilos para un nuevo libro -->
    <link rel="stylesheet" href="{{ asset('css/nuevoLibro.css') }}">
    <!-- Estilos para mostrar la info de un libro al darle "Ver" en la tabla de stock de usuario -->
    <link rel="stylesheet" href="{{ asset('css/verInfoLibro.css') }}">
    <!-- Estilos para mostrar la info de un libro al darle "Ver" en la tabla de stock de usuario -->
    <link rel="stylesheet" href="{{ asset('css/buscarLibro.css') }}">
    <!-- Estilo de la página que muestra el resultado de la búsqueda -->
    <link rel="stylesheet" href="{{ asset('css/resultadoBusqueda.css') }}">
    <!-- Estilo de la página que muestra editar password de usuario-->
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
    <!-- Estilo para elegir próxima lectura -->
    <link rel="stylesheet" href="{{ asset('css/proximaLectura.css')}}">
<!-- Estilo para el resultado de la proxima lectura en la página nuevaLectura -->
<link rel="stylesheet" href="{{ asset('css/nuevaLectura.css')}}">
<!-- Estilo para la página de galería -->
<link rel="stylesheet" href="{{ asset('css/galeria.css')}}">

    <!-- Para usar dataTable -->
    <link href="https://cdn.datatables.net/v/dt/jq-3.7.0/dt-2.0.1/r-3.0.0/datatables.min.css" rel="stylesheet">




    <title>@yield('title')</title>
</head>

<body>



    @yield('main')


    <!-- usamos bootraps para JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    @extends('layouts/footer')
