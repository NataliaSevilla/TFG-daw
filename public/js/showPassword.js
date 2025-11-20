
   
 // Cuando el DOM esté completamente cargado, cargará la función.
document.addEventListener('DOMContentLoaded', function() {

function togglePassword() {
    // se obtinee los elemento por la id y class para el input y el span
    var passwordInput = document.getElementById('password');
    var showPasswordIcon = document.querySelector('.show-password');

     // Verifica el tipo actual del input de contraseña
    if (passwordInput.type === 'password') {
        // si es tipo "password" se cambia a tipo text y se muestra el contenido
        passwordInput.type = 'text';
        showPasswordIcon.textContent = '👁️';
        console.log('hola');
    } else {
        // si no, sera tipo password y no se muestra el contenido.
        passwordInput.type = 'password';
        showPasswordIcon.textContent = '👁️';
    }
}
});


