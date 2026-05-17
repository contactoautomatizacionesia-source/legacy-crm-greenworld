@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Plantillas</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>

   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class=" lead">Listado <small class="text-muted">de plantillas</small>.</h3>
            <a href="/templates/create" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">
               Nueva <i class="fa fa-plus-square"></i>
            </a>
         </div>
         <table id="tableTemplates" class="table">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th class="py-2">#</th>
                  <th scope="col" class="col-1 py-2">Tipo</th>
                  <th scope="col" class="col-2 py-2">Nombre</th>
                  <th scope="col" class="col-3 py-2">Ruta</th>
                  <th scope="col" class="col-5 py-2">Archivo</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>

   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class=" lead">Archivos</h3>
         </div>
         <table id="tableFiles" class="table">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th class="py-1 text-left">#</th>
                  <th scope="col" class="col-12 py-1">Archivo</th>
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

var table = $('#tableTemplates').DataTable({
   ajax: { 
      type: 'GET',
      url: '/templates/json/templates',
      beforeSend: function() {
         loadingModal.show();
      },
      complete: function() {
         loadingModal.hide();
      },
   },
   pageLength: 5,
   lengthMenu: [5,10,25],
   columns: [
      { 
         className: 'text-left',
         data: 'id',
         render: function(data, type, row){
            var html = '<i class="fas fa-arrows-alt-v"></i>';
            return html;
         }
      },
      { data: 'type' },
      { data: 'name' },
      { data: 'route' },
      { data: 'file' },
      { 
         className: 'text-center d-flex justify-content-center bg-gray-200',
         render: function(data, type, row){
            var html= '';

            html+= '<a href="/'+row.route+'/'+row.name+'/'+row.name+'" target="_blank" class="btn text-primary text-xl py-0 px-1" title="Ver" data-toggle="tooltip" data-placement="top">';
               html+= '<i class="fa fa-eye"></i>';
            html+= '</a>';

            html+= '<form id="formDestroy" action="/templates/'+row.id+'" method="POST">';
               html+= '@csrf';
               html+= '@method("DELETE")';
               html+= '<button type="submit" onclick="validar()" class="btn text-danger text-xl" data-toggle="tooltip" data-placement="top" title="Eliminar">';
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

var table = $('#tableFiles').DataTable({
   ajax: { 
      type: 'GET',
      url: '/templates/json/files',
      beforeSend: function() {
         loadingModal.show();
      },
      complete: function() {
         loadingModal.hide();
      },
   },
   pageLength: 5,
   lengthMenu: [5,10,25],
   columns: [
      { 
         className: 'text-left',
         data: 'number' 
      },
      { data: 'name' },
      { 
         className: 'text-center d-flex justify-content-center bg-gray-200',
         render: function(data, type, row){
            var html= '';

            html+= '<a href="/template_download/'+row.name+'" class="btn text-dark text-xl py-0" data-toggle="tooltip" data-placement="top" title="Descargar">';
               html+= '<i class="fa fa-download"></i>';
            html+= '</a>';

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