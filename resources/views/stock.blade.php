@extends('layouts/template')

@section('title', 'Stock general')

@section('main')


    @extends('layouts/header')

    <main>
        <div class="pagStockG">
            <div class="pagStockG-iz">
                <div class="cajaTabla">
                    <div class="tablaStockG">
                        <h2 class="tituloStockUser display-5">Stock de Libros</h2>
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
                                        <!-- campo de la imagen -->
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
                    </div>
                </div>
            </div>
            <div class="pagStockG-dch">
                <div class="texto-pagStockG">
                    <p>Se Muestra un listado de libros que hay con todos sus dueños.</p>
                    <p> Si no estás registrado no puedes hacer ningún tipo de modificación.</p>
                </div>
                <div class="imagen-pagStockG">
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


@endsection
