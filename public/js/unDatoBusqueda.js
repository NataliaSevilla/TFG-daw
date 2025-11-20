const formulario = document.getElementById("buscador");
const camposTexto = formulario.querySelectorAll("input[type='text']");
const selects = formulario.querySelectorAll("select");

// Función para habilitar/deshabilitar campos
function habilitarDeshabilitarCampos(campoSeleccionado) {
    camposTexto.forEach((campo) => {
      if (campo !== campoSeleccionado) {
        campo.disabled = true;
      } else {
        campo.disabled = false;
      }
    });
    selects.forEach((select) => {
      if (select !== campoSeleccionado) {
        select.disabled = true;
      } else {
        select.disabled = false;
      }
    });
  }
  
  // Función para obtener el valor del campo seleccionado
  function obtenerValorSeleccionado(campo) {
    if (campo.type === "text") {
      return campo.value;
    } else if (campo.type === "select-one") {
      return campo.options[campo.selectedIndex].value;
    } else {
      return undefined;
    }
  }
  
  // Agregar eventos a los campos
  camposTexto.forEach((campo) => {
    campo.addEventListener("focus", () => {
      habilitarDeshabilitarCampos(campo);
    });
  });
  selects.forEach((select) => {
    select.addEventListener("change", () => {
      habilitarDeshabilitarCampos(select);
    });
  });
  
  // Enviar solo el valor seleccionado al servidor
  formulario.addEventListener("submit", (e) => {
   // e.preventDefault();
  
    // Obtener el campo seleccionado
    const campoSeleccionado = e.target.querySelector(":not([disabled])");
  
    // Obtener el valor del campo seleccionado
    const valorSeleccionado = obtenerValorSeleccionado(campoSeleccionado);
  
    // Enviar el valor seleccionado al servidor (Aquí usarías tu método preferido para enviar datos al servidor, como AJAX o Fetch API)
  
    // Mostrar un mensaje de confirmación
    //alert(`Se ha enviado el valor: ${valorSeleccionado}`);
});