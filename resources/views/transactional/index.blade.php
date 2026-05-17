@extends('template')
@section('content')
<div class="mt-10 text-sm">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Correos transaccionales y automáticos</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="pt-3 bg-white shadow-md rounded-md p-3">
         <div class="mb-3 d-flex mb-3">
            <h3 class=" lead">Listado <small class="text-muted">de correos transaccionales y automáticos</small>.</h3>
            <a href="/transactional/create" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">
               Nueva <i class="fa fa-plus-square"></i>
            </a>
         </div>
         <table id="tableTransactional" class="table table-sm rounded-sm">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th>#</th>
                  <th scope="col" class="col-1">Código</th>
                  <th scope="col" class="col-5">Nombre</th>
                  <th scope="col" class="col-3">Plantilla</th>
                  <th scope="col" class="col-3">De</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>
</div>
@include('loading-modal')
<script>
var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

var table = $('#tableTransactional').DataTable({
   ajax: { 
      type: 'GET',
      url: '/transactional_json',
      beforeSend: function() {
         loadingModal.show();
      },
      complete: function() {
         loadingModal.hide();
      },
   },
   columns: [
      { 
         className: 'text-left',
         data: 'id',
         render: function(data, type, row){
            var html = '<i class="fas fa-arrows-alt-v"></i>';
            return html;
         }
      },
      { data: 'code' },
      { data: 'name' },
      { data: 'templates_name' },
      { data: 'from' },
      { 
         className: 'text-center d-flex justify-content-center bg-gray-200',
         render: function(data, type, row){
            var html= '';

            html+= '<a href="/transactional/'+row.id+'/edit" class="btn text-success text-xl" title="Editar" data-toggle="tooltip" data-placement="top">';
               html+= '<i class="fa fa-edit"></i>';
            html+= '</a>';

            html+= '<form id="formDestroy" action="/transactional/'+row.id+'" method="POST">';
               html+= '@csrf';
               html+= '@method("DELETE")';
               html+= '<button disabled type="submit" onclick="validar()" class="btn text-danger text-xl" data-toggle="tooltip" data-placement="top" title="Eliminar">';
                  html+= '<i class="fa fa-trash"></i>';
               html+= '</button>';
            html+= '</form>';

            return html;
         }
      }
   ],
   order: [
      [ 0, 'desc' ]
   ]
});

function validar() {
   if (confirm("¿Desea eliminar?") === false) event.preventDefault();
}
</script>
@endsection