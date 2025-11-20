{{--
  Si esta la sesión de usuario creada tomara un header u otro.
  
--}}

@if (session()->has('usuario'))
    {{--
  Header de usuario conectado

   Problema: No se porque desde la página de inicio si carga todas las imagenes y en el resto no.
  Si si en la ruta voy para atras (../ruta) si carga, de ahí mientras deje las 2 imaganes en una página
  va a cargar una u otra.

  Tuve que quitar los alt, porque si no carga la pagina me ponia el texto.
  
--}}
    <header>
        <div class="container_header">
            <div class="izquierda_header">
                <div class="logo_header">
                    <img src="imagenes/logoEimagen/logoSinFondo.png" alt="">
                    <img src="../imagenes/logoEimagen/logoSinFondo.png" alt="">
                </div>
                <div class="link-inicio">
                        <!-- link para ir al home. -->
                    <a href="{{ url('/') }}">
                        <img src="imagenes/simbolos/inicio1.png" alt="">
                        <img src="../imagenes/simbolos/inicio1.png" alt="">
                    </a>
                    <a href="{{ url('/') }}">Inicio</a>
                </div>
                <div class="link-links">
                        <!-- link ir a ver link de interés. -->
                    <a href="{{ url('home/link') }}">
                        <img src="imagenes/simbolos/links1.png" alt="">
                        <img src="../imagenes/simbolos/links1.png" alt="">
                    </a>
                    <a href="{{ url('home/link') }}">Links</a>
                </div>
                <div class="link-MostrarStock">
                        <!-- link para ver el stock de todos los usuarios. -->
                    <a href="{{ url('home/stock') }}">
                        <img src="imagenes/simbolos/mostrar_stock1.png" alt="">
                        <img src="../imagenes/simbolos/mostrar_stock1.png" alt="">
                    </a>
                    <a href="{{ url('home/stock') }}">Mostrar Stock</a>
                </div>
            </div>
            <div class="derecha_header_SC">
                <div class="usuario">
                        <!-- Muestra el nombre del usuario conectado -->
                    <img src="imagenes/usuario/usuario.png" alt="">
                    <img src="../imagenes/usuario/usuario.png" alt="">
                    <p>{{ session('usuario') }}</p>


                </div>
                <div class="cerrar-sesion">
                        <!-- link para cerrar sesión. -->
                    <a href="{{ url('logout') }}">
                        <img src="imagenes/usuario/cerrar_sesion1.png" alt="">
                        <img src="../imagenes/usuario/cerrar_sesion1.png" alt="">
                    </a>
                    <a href="{{ url('logout') }}">
                        Cerrar sesión</a>

                </div>
                <div class="stock-usuario">
                        <!-- link stock del usuario que inicio sesión. -->
                    <a href="{{ url('stockUser')}}">
                        <img src="imagenes/simbolos/mostrar_stock1.png" alt="">
                        <img src="../imagenes/simbolos/mostrar_stock1.png" alt="">
                    </a>
                    <a href="{{ url('stockUser')}}">Mostra Stock</a>
                </div>


            </div>
        </div>
    </header>
@else
    {{--
  Header de usuario NO conectado

  Problema: No se porque desde la página de inicio si carga todas las imagenes y en el resto no.
  Si si en la ruta voy para atras (../ruta) si carga, de ahí mientras deje las 2 imaganes en una página
  va a cargar una u otra.

  Tuve que quitar los alt, porque si no carga la pagina me ponia el texto.
--}}
    <header>

        <div class="container_header">
            <div class="izquierda_header">
                <div class="logo_header">
                    <img src="../imagenes/logoEimagen/logoSinFondo.png" alt="">
                    <img src="imagenes/logoEimagen/logoSinFondo.png" alt="">
                </div>
                <div class="link-inicio">
                        <!-- link para ir al home. -->
                    <a href="{{ url('/') }}">
                        <img src="imagenes/simbolos/inicio1.png" alt="">
                        <img src="../imagenes/simbolos/inicio1.png" alt="">
                    </a>
                    <a href="{{ url('/') }}">Inicio</a>
                </div>
                <div class="link-links">
                        <!-- link para ir a links de interés. -->
                    <a href="{{ url('home/link') }}">
                        <img src="imagenes/simbolos/links1.png" alt="">
                        <img src="../imagenes/simbolos/links1.png" alt="">
                    </a>
                    <a href="{{ url('home/link') }}">Links</a>
                </div>
                <div class="link-MostrarStock">
                        <!-- link para mostrar stock de todos los usuarios. -->
                    <a href="{{ url('home/stock') }}">
                        <img src="imagenes/simbolos/mostrar_stock1.png" alt="">
                        <img src="../imagenes/simbolos/mostrar_stock1.png" alt="">
                    </a>
                    <a href="{{ url('home/stock') }}">Mostrar Stock</a>
                </div>
            </div>
            <div class="derecha_header_NC">
                <div class="iniciar-sesion">
                        <!-- link para iniciar sesion de un usuario. -->
                    <a href="{{ url('/login') }}">
                        <img src="imagenes/usuario/iniciar_sesion1.png" alt="">
                        <img src="../imagenes/usuario/iniciar_sesion1.png" alt="">
                    </a>
                    <a href="{{ url('/login') }}">Iniciar sesión</a>
                </div>
                <div class="registrarse">
                    <!-- link para crear un usuario nuevo. -->
                    <a href="{{ url('formularioAlta') }}">
                        <img src="imagenes/usuario/Registrarse1.png" alt="">
                        <img src="../imagenes/usuario/Registrarse1.png" alt="">
                    </a>
                    <a href="{{ url('formularioAlta') }}">Registrarse</a>
                </div>
            </div>
        </div>
    </header>
@endif
