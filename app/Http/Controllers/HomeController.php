<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// para poder usar la BBDD de libros.
use App\Models\Libros;

class HomeController extends Controller

// página de inicio.
{
    public function __invoke()
    {
        return view('home');
    }

    /**Muestra a la pagina de inicio. */

    public function index()
    {
        return view('home');
    }

    /** Muestra la vista link y se pasa los datos de los array con las url. */
    public function link()
    {
        // Array con los link de páginas recomendaciones donde leer

        $libro = 'HUEVO';
        $linksLeer = [
            'http://www.quelibroleo.com/' => 'Quelibroleo.com es una web de intercambio de gustos literarios con una extensa base de datos en la que la opinión de cada lector es importante.',
            'http://www.ebrolis.com/' => 'Ebrolis es un servicio gratuito que selecciona para ti, según tus intereses, los mejores ebooks gratis o a precio muy reducido.',
            'http://librotea.com/' => 'Librotea es un recomendador de libros de El País en el cual profesionales del mundo del libro recomiendan nuevos títulos para leer',
            'http://www.rocalibros.com/buscador-emocional/' => 'La editorial Roca Libros dispone de un buscador emocional que permite buscar entre sus libros los que más se ajustan a tus gustos como lector.',
            'http://www.tuquelees.com/almas-gemelas' => 'tuquelees.com es una comunidad de lectores de acceso libre.'
        ];

        // array con los link de las páginas de compras

        $linksCompra = [
            'https://www.todostuslibros.com/' => 'La web de las librerías independientes con locales de proximidad',
            'https://www.amazon.es/ref=nav_logo' => 'La web donde encontraras de todo',
            'https://www.agapea.com/' => 'Es una librería Online malagueña en la venta de libros de todas las temáticas y libros técnicos y temarios de oposiciones.',
            'https://www.casadellibro.com/' => 'Libros, sólo libros, todos los libros, en cualquier formato.',
            'https://www.fnac.es/' => 'Tienda especializada en la venta de artículos electrónicos, ordenadores, artículos fotográficos, libros, música y vídeo.',
            'https://www.elcorteingles.es/' => 'Es un grupo de distribución mundial con sede en España, compuesto por empresas de distintos formatos, siendo el principal el de grandes almacenes, seguido por el de la venta en internet'
        ];

        // se retorna a la página de link pero se llama también a los 2 array.
        return view('link', compact('linksLeer', 'linksCompra', 'libro'));
    }

    /** Muesta el stock general, todos los usuarios puede visionarlo pero ninguno puede editar este stock */
    public function stock()
    {
        /**La consulta mostrará algunos de los datos y la paginacion cada 5 filas */
        $libros = Libros::select('Nombre', 'rutaImagen', 'Editorial', 'Tipo', 'Autor', 'Dueño')->get();
        // retorna a la página de stock y se puede usar la BBDD de libros.
        return view('stock', compact('libros'));
    }

    /**Funcion para sacar el resultado de diferentes web */
    public function resultado(Request $request)
    {

        /**Una vez que se recupera el valor del input se le quitar los espacios en blanco
         * que puede haber al principo y al final, y luego se sustituye los espacios en blanco por 
         * el caracter +
         * Para ello se usa los métodos trim() y str_replace()
         */

        $aBuscar = trim($request->input('buscar'));
        $abuscarLink = str_replace(" ", "+", $aBuscar);
        $loBuscado = trim($request->input('buscar'));

        //Link con el listado de los nombres de las web

        $web = [
            'Super arcade' => "https://superarcade.es/busqueda?controller=search&s=$abuscarLink",
            'Arigato' => "https://arigatosevilla.net/busqueda?controller=search&orderby=position&orderway=desc&search_query=$abuscarLink&submit_search=",
            'Señor Miyagi' => "https://www.miyagi.es/es/busqueda?controller=search&s=$abuscarLink",
            'Librephonia' => "https://www.librephonia.com/module/ambjolisearch/jolisearch?s=$abuscarLink"

        ];
        // se pasa a la vista resultado y en esa vista se pasa el array y lo buscado.
        return view('resultado', ['loBuscado' => $loBuscado, 'abuscarLink' => $abuscarLink, 'web' => $web]);
    }
}
