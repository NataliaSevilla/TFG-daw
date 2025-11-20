<?php

namespace App\Http\Controllers;
// para usar la BBDD de libros y usuarios.
use App\Models\Libros;
use App\Models\Usuarios;
use App\Http\Requests\EditarLibroRequest;

use Illuminate\Validation\Rule;
// para usar Request y recupear datos de las vistas mediante los formularios.
use Illuminate\Http\Request;
// para usar las sesiones
use Illuminate\Support\Facades\Session;
// para controlar los errores.
use Illuminate\Database\QueryException;



class LibrosController extends Controller
{
    /**
     * Para mostrar el listado de libros del usuario que este conectado.
     */
    public function stockUser()
    {

        // Recuperamos el valor de la sesión y la metemos en una variable.
        $dueño = session('usuario');

        /**Se hace la consulta para mostrar los datos de los libros con la condición de 
         * que sólo saque los del usuario conectado (Dueño)
         * SimplePaginte() muestra dos "botones" para indicar "Next" o "Previous"
         * paginate() muestra los "botones" con el número de páginas, opto por esta.
         */

        $libros = Libros::where('Dueño', $dueño)->paginate(5);
        /**Retornar a la pàgina de stock y "mandar" los datos de la BBDD de libros */

        return view('/libros/stockUser', ['libros' => $libros]);
    }

    /**
     * Para ir al formulario para agregar un nuevo libro.
     */
    public function create()
    {
        return view('libros.create');
    }

    /**.
     * Para guardar un libro en la BBDD. 
     * Primero se crea un objeto de Libro.
     * se reciben y valida los datos por Request dado por el usuario usando el formulario.
     * Se crea la sesion y se retorna a la página de Stocklibros de usuarios.
     */
    public function store(Request $request)
    {
        // comprobamos que pasamos todos los datos, nos muestra en el navegador datos que son pasado. 
        // dd($request->all());

        // creamos un nuevo objeto
        $libro = new Libros();

        // se valida los datos pasados
        $request->validate([

            // $validator = Validator::make($request->validate,[
            // isbn es unica debe de tener 13 dígitos y es númerico
            'ISBN' => 'required|digits:13|numeric|unique:libros,isbn,',
            'nombre' => 'required|string',
            'Editorial' => 'required|string',
            'Autor' => 'required|string',
            // PagTotal debe de ser númerico igual o mayor a 1.
            'PagTotal' => 'required|integer|min:1',
            // PagLeidas debe de ser númerico y como máximo no puede ser a PagTotal
            'PagLeidas' => 'integer|max:' . $request->input('PagTotal'),
            'Comentario' => 'nullable|string',
            'Genero' => 'required|string',
            // Puede ser nulo y admite todos esos tipos de imagenes y omo maximo 2mb
            'Portada' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);


        // una vez que se valida se debe de guardar la información en la BBDD

        $libro->isbn = $request->input('ISBN');
        $libro->Nombre = $request->input('nombre');
        $libro->Editorial = $request->input('Editorial');
        $libro->Autor = $request->input('Autor');
        $libro->pag_total = $request->input('PagTotal');
        $libro->pag_actual = $request->input('PagLeidas');
        $libro->Comentario = $request->input('Comentario');
        $libro->Tipo = $request->input('Genero');


        // Recuperamos el valor de la sesión y la metemos en una variable.
        $dueño = session('usuario');
        // Añadimos el valor de la sesión al campo de Dueño de la BBDD
        $libro->Dueño = $dueño;
        // se busca la id del usuario que es el mismo valor que el campo id_usuario de la tabla libros.
        $id_usuario = Usuarios::select('id')->where('nombre',  $dueño)->value('id');
        //se agrega ese valor
        $libro->id_usuario = $id_usuario;


        // Para guardar la imagen: storage/app/ + imagenes

        if ($request->hasFile('Portada')) {
            $imagen = $request->file('Portada');
            $nombreImagen = time() . '.' . $imagen->getClientOriginalExtension();
            $imagen->storeAs('imagenes', $nombreImagen);
            $libro->rutaImagen = 'imagenes/' . $nombreImagen;
        } else {
            $libro->rutaImagen = 'ruta_por_defecto.jpg';
        }

        // se guarda los cambio
        $libro->save();

        /**
         * Después de crear un nuevo item, se vuelve a cargar los datos del formulario
         * y mostrar el stock del usuario registrado en ese momento.
         */

        // return $this->stockUser();

        // Redirigir a la ruta con nombre 'stockUser'
        return redirect()->route('stockUser');
    }

    /**
     * Para poder eliminar un registro y llevarlo a la página de stock nuevamente.
     * Se recupera la ID, se hace una busqueda en la BBDD y cuando se encuentra
     * se elimina y se vuelve a la ruta de stockuser
     */
    public function destroy($id)
    {
        // Se busca por la BBDD por la id y luego se elimina el registro.
        $libros = Libros::find($id);
        $libros->delete();

        /**
         * Después de eliminar el item, se vuelve a cargar
         * y mostrar el stock del usuario registrado en ese momento.
         */

        // así no funciona la paginación.
        //  return $this->stockUser();

        // Redirigir a la ruta con nombre 'stockUser'
        return redirect()->route('stockUser');
    }
    /**
     * Display the specified resource.
     */
    public function show(Libros $libros)
    {
        //

    }


    /**
     * Para ir al formulario para poder editar un libro.
     */
    public function edit($id)
    {
        // Se busca el libro por la id

        $libro = Libros::find($id);

        // retornamos a la vista libros.edit donde se le pasa los datos del libro.

        return view('libros/edit', ['libro' => $libro]);

        // return view('libros/edit' , compact('libro'));
    }


    /**
     * Para guardar los cambios de un libro .
     */
    public function update(Request $request, $id)
    {
        // Imprimir los datos de la solicitud para comprobar que se mandan todos los datos.
        //dd($request->all());

        // Obtener el libro a editar
        $libro = Libros::findOrFail($id);

        //Validamos los datos pasado

        $request->validate([
            // isbn es unica debe de tener 13 dígitos y es númerico
            // 'ISBN' => 'required|digits:13|numeric|unique:libros,isbn,',
            'nombre' => 'required|string',
            'Editorial' => 'required|string',
            'Autor' => 'required|string',
            // PagTotal debe de ser númerico igual o mayor a 1.
            'PagTotal' => 'required|integer|min:1',
            // PagLeidas puede ser nulo, debe de ser númerico y como máximo no puede ser a PagTotal
            'PagLeidas' => 'integer|max:' . $request->input('PagTotal'),
            'Comentario' => 'nullable|string',
            'Genero' => 'required|string',
            // Puede ser nulo y admite todos esos tipos de imagenes y omo maximo 2mb
            'Portada' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // una vez que se valida se debe de guardar la información en la BBDD

        // Verifica si el ISBN ha sido modificado
        //   if ($request->input('ISBN') !== $libro->ISBN) {
        // Si el ISBN ha sido modificado, actualiza el valor en la base de datos
        //   $libro->ISBN = $request->input('ISBN');
        //  }

        $libro->Nombre = $request->input('nombre');
        $libro->Editorial = $request->input('Editorial');
        $libro->Autor = $request->input('Autor');
        $libro->pag_total = $request->input('PagTotal');
        $libro->pag_actual = $request->input('PagLeidas');
        $libro->Comentario = $request->input('Comentario');
        $libro->Tipo = $request->input('Genero');

        // Actualizar la imagen (si se ha enviado una nueva)
        if ($request->hasFile('Portada')) {
            $imagen = $request->file('Portada');
            $nombreImagen = time() . '.' . $imagen->getClientOriginalExtension();
            $imagen->storeAs('imagenes', $nombreImagen);

            // Eliminar la imagen anterior
            if ($libro->rutaImagen && file_exists(storage_path('app/public/' . $libro->rutaImagen))) {
                unlink(storage_path('app/public/' . $libro->rutaImagen));
            }

            // Actualizar la ruta de la imagen
            $libro->rutaImagen    = 'imagenes/' . $nombreImagen;
        }



        // se guarda los cambio
        $libro->save();

        /**
         * Después de cambiar los datos del item, se vuelve a cargar
         * y mostrar el stock del usuario registrado en ese momento volviendo.
         */

        //  return $this->stockUser();

        // Redirigir a la ruta con nombre 'stockUser'
        return redirect()->route('stockUser');
    }


    /**
     * Para mostrar la información de un usuario que este conectado.
     */
    public function mostrarLibro($id)
    {
        // Se busca el libro por la id
        $libro = Libros::find($id);

        // Se hace la consulta para mostrar los libros donde la condicion que solo 
        // puede mostrar todos los de ese usuario.
        // $libros = Libros::select('*')->where('Dueño', $dueño)->SimplePaginate(10);

        // de otra manera: 
        $libro = Libros::where('id', $id)->get();

        // se muestra la vista:
        return view('/libros/mostrarLibro', ['libro' => $libro]);
    }

    /** Para la ir a la vista para el formulario para hacer busqueda de libros. */

    public function buscarLibros()
    {

        return view('libros/buscarLibros');
    }


    /**Función para ir a la página donde se mostrará el resultado de la búsqueda
     * dado los campos para hacer la busqueda.
     * 
     * Si se una o más de una opción.
     */
    public function resultadoBusqueda(Request $request)
    {
        // inicializamos libros a null.
        $libros = null;

        // Recuperamos el valor de la sesión.
        $dueño = session('usuario');

        // Verificamos si se ha seleccionado alguna opción de búsqueda
        $query = Libros::where('Dueño', $dueño);

        if ($request->isMethod('post')) {
            // Tu código de búsqueda aquí...

            if ($request->filled('nombre')) {
                $query->where('Nombre', $request->input('nombre'));
            }

            if ($request->filled('Editorial')) {
                $query->where('Editorial', $request->input('Editorial'));
            }

            if ($request->filled('Autor')) {
                $query->where('Autor', $request->input('Autor'));
            }

            if ($request->filled('Genero')) {
                $query->where('Tipo', $request->input('Genero'));
            }

            if ($request->filled('leido')) {
                switch ($request->input('leido')) {
                    case 'si':
                        $query->whereColumn('pag_total', '=', 'pag_actual');
                        break;
                    case 'no':
                        $query->whereColumn('pag_total', '>', 'pag_actual');
                        break;
                }
            }

            // Ejecutar la consulta       
            $libros = $query->paginate(10000);
            // sacamos el total del resultado de la busqueda.
            $resultado = $libros->total();
        }

        // dd($libros);

        // Nos lleva a la vista para mostrar el resultado y se le pasa libros y resultado.
        return view('libros/resultadoBusqueda', compact('libros', 'resultado'));
    }

    /**
     * Funcion que lleva a la página de proxima lectura.
     */

    public function proximaLectura()
    {

        return view('libros/proximaLectura');
    }

    /**
     * Función que nos saca la nueva lectura, ya sea de un libro ya leido o no.
     */

    public function nuevaLectura(Request $request)
    {
        // Recuperamos el valor de la sesión y la metemos en una variable.
        $dueño = session('usuario');
        // se hace una consulta para sacar todos los libros del usuario.
        $query = Libros::where('Dueño', $dueño);
        // inicializamos libro a null.
        $libro = null;
        // elección.
        $eleccion = $request->input('eleccion_lectura');
        // condicional si eligio nueva lectura o releer, donde se saca una consulta.
        if ($request->isMethod('post')) {
            if ($request->filled('eleccion_lectura')) {
                switch ($request->input('eleccion_lectura')) {
                    case 'releer':
                        $query->whereColumn('pag_total', '=', 'pag_actual');
                        break;
                    case 'nuevo':
                        $query->whereColumn('pag_total', '>', 'pag_actual');
                        break;
                }
            }

            // Se almacena en libro el resultado de la busqueda, donde solo se saca el primero (first) 
            // después de ordenar de forma aleatoria el resultado (inRandomOrder()) 

            $libro = $query->inRandomOrder()->first();
            
        }

        // nos lleva a la vista y le pasamos el resultado de la busqueda "libro".
        return view('libros/nuevaLectura', compact('libro', 'eleccion'));
    }

    public function galeria(){

        // inicializamos libros a nulo
        $libros = null;
         // Recuperamos el valor de la sesión y la metemos en una variable.
         $dueño = session('usuario');
         // se hace una consulta para sacar todos los libros del usuario.
         $query = Libros::where('Dueño', $dueño);

           // Ejecutar la consulta       
           $libros = $query->paginate(10000);
         
       // se retorna la vista y el resultado de ese query "libros"

        return view('libros/galeria', compact('libros'));
    }
}
