<?php

namespace App\Http\Controllers;

// Para usar la BBDD de usuarios. 
use App\Models\Usuarios;
// para usar Request y recupear datos de las vistas mediante los formularios.
use Illuminate\Http\Request;
// para usar las sesiones
use Illuminate\Support\Facades\Session;
// para controlar los errores.
use Illuminate\Database\QueryException;


class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * ir al formulario para dar de alta a un usuario.
     */
    public function create()
    {
        //retorna a la vista de crear un usuario.

        return view('usuario.create');
    }

    // método creado para hacer la prueba unitaria. y no va mientras que en el navegador si va.
    public function alta()
    {
        //retorna a la vista de crear un usuario.

        return view('usuario.create');
    }


    /**
     * Para guardar al nuevo usuario en la BBDD y retonarlo a la página de inicio.
     */
    public function store(Request $request)
    {
        /**
         * en un Try-Catch Validamos los datos pasados por el formulario de create (alta de un nuevo alumno)
         * si da error mostrará un mensaje en en la página del navegador.
         */

        try {
            // Intenta realizar la operación en la base de datos

            /**
             * validar los datos.
             * El email debe de cumplir con esa expresión regular, que indica que debe de tener el formato de un email.
             * los campos passowrd deben de ser iguales y deben de tener: 
             * como máximo 10 carácteres entre ellos 1 mayúscula 1 número y 1 caracter especial.
             */
            $request->validate([
                'nombre' => 'required|string|unique:usuarios|max:255',
                'email' => ['required', 'email', 'max:255', 'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/'],
                'password' => [
                    'required',
                    'max:10',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{3,10}$/',

                ],
                'password_confirmation' => 'required|same:password',
            ], [
                'password.regex' => 'La contraseña debe contener al menos una letra mayúscula, un número y un carácter especial.',
            ]);
            // una vez que se valida se debe de guardar la información en la BBDD

            $usuario = new Usuarios();
            $usuario->Nombre = $request->input('nombre');
            $usuario->Password = $request->input('password');
            $usuario->email = $request->input('email');

            $usuario->save();

            // creamos la sesión.

            session(['usuario' => $request->input('nombre')]);
            // se retorna a una pagina de inicio

            return view('home');
        } catch (QueryException $e) {
            // Captura la excepción de la base de datos

            $errorCode = $e->errorInfo[1];

            if ($errorCode == 1062) {
                // Este código de error (1062) corresponde a una violación de la clave única
                return back()->with('error', 'Ya existe un usuario con ese correo electrónico.');
            }
            throw $e;
        }
    }


    /**
     * cerrar sesión y nos lleva a la página de inicio
     */
    public function salir()
    {
        // Eliminar todos los datos de la sesión
        Session::flush();

        // Redirigir a la página de inicio
        return view('home');
    }

    /**
     * Display the specified resource.
     */
    public function show(Usuarios $usuarios)
    {
        //
    }



    /**
     * Nos lleva al formulario para loguear a un usuario.
     */
    public function login()
    {

        return view('/usuario/login');
    }


    /**
     * Cuando vamos a iniciar sesión y no recordamos nuestra contraseña.
     * Función que se "activa" al darle no recuerdo de la página de iniciar sesión.
     */
    public function emailRecordar()
    {

        return view('/usuario/emailRecordar');
    }

    /**
     * Función que hace que una vez que recive el email del usuario
     * si este está te lleva a la página para ver los datos del usuario y 
     * en el caso contrario te lleva a la página para crear un usuario nuevo. */

    public function recordado(Request $request)
    {

        // se recuperar el valor del dado por el usuario de email.
        $email = $request->input('email');

        // se hace una consulta para ver si el usuario con esa contraseña existe.
        $usuario = Usuarios::select('Nombre', 'Password', 'email')->where('email', $email)->get();

        /**
         *  si existe lo lleva a los página para ver sus datos y se pasa a la vista
         * los datos.
         */
        if ($usuario) {
            return view('/usuario/recordar', compact('usuario'));
        }
        // sino existe lo lleva a la página para que se registre.
        else {
            return view('/usuario/create');
        }
    }


    /**
     * Funcion que nos verifica si los datos datos por usuario son correcto para iniciar
     * sesion, en el caso de que sea correcto nos llevará a la página de inicio (ya con la sesión creada)
     * y en el caso contrario nos llevara a la sesion de recordar usuario.
     */

    public function iniciarSesion(Request $request)
    {

        // Imprimir los datos de la solicitud para comprobar que se mandan todos los datos.
        //dd($request->all());

        // recuperamos los valores dado por el usuario.
        $email = $request->input('email');
        $pass = $request->input('password');

        // se hace una consulta para ver si el usuario existe.
        $usuario = Usuarios::select('Nombre', 'Password', 'email')->where('Password', $pass)->where('email', $email)->first();


        /**
         * Sí existe los datos de usuario nos lleva a la página de inicio.
         */
        if ($usuario) {
            // creamos la sesión.
            session(['usuario' => $usuario->Nombre]);
            // se retorna a una pagina de inicio
            return view('home');
        }
        // sino existe lo lleva a la página para que recuerde sus datos.
        else {
            // return view('/usuario/recordar');
            return view('/usuario/emailRecordar');
        }
    }

    /**
     * Nos lleva al formulario para editar el usuario, se le pasa el id del usuario.
     * se modifica la contraseña ya que el nombre de usuario de la tabla usuarios y 
     * dueño de la tabla de Libros es el
     */
    public function editar(Request $request)
    {
        // Imprimir los datos de la solicitud para comprobar que se mandan todos los datos.
        // dd($request->all());


        // Se recupera el email pasado por el usuario.
        $email = $request->input('email');

        // se hace una consulta con la condición que el email tiene que ser igual.
        $usuario = Usuarios::select('id', 'Nombre', 'Password', 'email')->where('email', $email)->get();

        // si existe el usuario
        if ($usuario->isNotEmpty()) {

            // se crea una sesion con el valor del email.

            session(['email' => $request->input('email')]);

            // se retorna a una pagina de inicio

            return view('usuario/edit', ['usuario' => $usuario]);
        }
        // sino existe lo lleva a la página para que se cree un usuario o modifique sus datos.
        else {
            // return view('/usuario/recordar');
            return view('/usuario/create');
        }
    }



    /**
     * Para guardar los cambios del usuario modificado, en este caso se puede modificar la contraseña
     */
    public function update(Request $request)
    {
        // Imprimir los datos de la solicitud para comprobar que se mandan todos los datos.
        //dd($request->all());

        // Se recupera los datos pasado por el usuario.
        $password = $request->input('password');
        $email = $request->input('emailOculto');
        /** Se hace la consulta con el dato pasado oculto ya que el email es un dato que no puede estar repetido
         * mientras que el password o nombre si
         */
        $usuario = Usuarios::select('id', 'Nombre', 'Password', 'email')->where('email', $email)->first();

        // validamos el dato pasado.
        $request->validate([
            'password' => 'required|max:10'
        ]);

        // una vez que se valida se debe de guardar la información en la BBDD
        $usuario->Password = $password;

        // se guarda los cambio
        $usuario->save();

        /**
         * Después de cambiar el dato retornamos a la página de iniciar sesión.
         */

        return view('/usuario/login');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Usuarios $usuarios)
    {
        //
    }
}
