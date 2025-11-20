<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LibrosController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\Auth\LoginController;
use App\Models\Libros;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/**RUTAS DE LA HOME */

// Ruta para la página de inicio.
Route::get('/', HomeController::class);

// Ruta para ir a link de interés
Route::get('/home/link', [HomeController::class, 'link']);

// Ruta para ir al stock general (de todos los usuarios)
Route::get('/home/stock', [HomeController::class, 'stock']);

// Ruta para el resultado de la busqueda
Route::post('/home/resultado', [HomeController::class, 'resultado']);


/**RUTAS DE LIBROS */


/**
 * crea todas las rutas que hacen referencia a libros para hacer el crud
 * get - /libros - index
 * get - /libros/create - create 
 * post - /libros - store 
 * get - /libros/{id} - show
 * get - /libros/{ide}/edit - edit
 * put - /libros/{id} - update
 * delete - /libros/{id} - destroy
 */
Route::resource('/libros', LibrosController::class);

// Para guardar los datos de un nuevo libro 
Route::post('/libros/store', [LibrosController::class, 'store']);

// mostrar el stock de un usuario 
Route::get('/stockUser', [LibrosController::class, 'stockUser'])->name('stockUser');

// mostrar la información de un libro de un usuario 
Route::get('/mostrarLibro/{id}', [LibrosController::class, 'mostrarLibro']);

// mostrar página de busqueda para libros de un usuario.
Route::get('/buscarLibros', [LibrosController::class, 'buscarLibros'])->name('buscar');
// mostrar página con el resultado de la busqueda. (para que funcionara la paginación tuve que pone método GET)
Route::match(['get', 'post'], '/resultadoBusqueda', [LibrosController::class, 'resultadoBusqueda']);

// para ir a la página de nueva lectura y relectura: nos lleva a una página con un mini formulario.

Route::get('/proximaLectura', [LibrosController::class, 'proximaLectura']);

// para ver la nueva lectura (despues pasar por el formulario de proxima lectura.)
Route::post('libros/nuevaLectura' , [LibrosController::class, 'nuevaLectura']);

// para ir a la vista de galeria.

Route::get('/galeria' , [LibrosController::class, 'galeria']);






/**RUTAS DE USUARIO */

/**
 * crea todas las rutas que hacen referencia a usuario para hacer el crud
 * get - /usuario - index
 * get - /usuario/create - create 
 * post - /usuario - store 
 * get - /usuario/{id} - show
 * get - /usuario/{ide}/edit - edit
 * put - /usuario/{id} - update
 * delete - /usuario/{id} - destroy
 */

 Route::resource('/usuario', UsuariosController::class);

// Ruta para el formulario de alta (provicional por si las pruebas unitarias funciona)
Route::get('formularioAlta', [UsuariosController::class, 'alta'])->name('formularioAlta');

// ruta del cuando se inicia sesion (se le da al boton submit)

Route::post('/iniciarSesion', [UsuariosController::class, 'iniciarSesion']);

// Ruta para cerrar sesión
Route::get('/logout', [UsuariosController::class, 'salir']);

// Ruta para iniciar sesión.

Route::get('/login' , [UsuariosController::class, 'login'])->name('login');

// Ruta del link para recuperar los datos de usuario (desde iniciar sesión - botón "No recuerdo").

Route::get('/emailRecordar', [UsuariosController::class, 'emailRecordar']);


// Ruta para modificar el password una vez que indica el email del usuario. (create)

Route::post('/editar' , [UsuariosController::class, 'editar']);

// Ruta para modificar el password del usuario (store)

Route::put('/update', [UsuariosController::class, 'update']);