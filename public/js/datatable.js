$(document).ready(function() {
  $('#datatable').DataTable({
    paging: true,
    lengthMenu: [[5, 10, 25, -1], [5, 10, 25, "Todos"]],
    searching: true,
    ordering: true,
    info: true,
    language: {
      search: "Buscar:",
      info: "_TOTAL_ resultados del _START_ al _END_",
    },
    pagingType: "full_numbers", // Muestra los números de página
  });
});