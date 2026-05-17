@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Páginas</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class="lead">Listado de páginas.</h3>
            <a href="{{ route('pages.create') }}" type="button" class="btn btn-success btn-sm btn-size ml-auto" data-bs-toggle="tooltip" data-bs-placement="top" 
               data-bs-custom-class="custom-tooltip" data-bs-title="Crear nueva página">
               Nueva página
            </a>
         </div>
         <table id="tablePages" class="table table-striped">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th class="py-2"></th>
                  <th scope="col" class="col-3 py-2">Título</th>
                  <th scope="col" class="col-5 py-2">Url</th>
                  <th scope="col" class="col-2 py-2">Localización</th>
                  <th scope="col" class="col-1 py-2">Publicado</th>
                  <th scope="col" class="col-1 py-2">Creado</th>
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

var table = $('#tablePages').DataTable({
   ajax: { 
      type: 'GET',
      url: '/pages/json',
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
      { data: 'title' },
      { data: 'url' },
      { data: 'location' },
      { 
         className: 'text-center',
         data: 'published' 
      },
      { 
         className: 'text-center',
         data: 'created_at',
         render: function(data, type, row){
            const created_at = new Date(data);
            const options = { year: 'numeric', month: 'numeric', day: 'numeric' };

            return created_at.toLocaleDateString('en-us', options);
         }
      },
      { 
         className: 'text-center d-flex justify-content-center bg-gray-200',
         render: function(data, type, row){
            var html= '';

            html+= '<a href="/pages/'+row.id+'/edit" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
               html+= '<i class="fa fa-edit"></i>';
            html+= '</a>';

            html+= '<form id="formDestroy" action="/pages/'+row.id+'" method="POST">';
               html+= '@csrf';
               html+= '@method("DELETE")';
               html+= '<button type="submit" onclick="validar()" class="btn text-danger text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Eliminar">';
                  html+= '<i class="fa fa-trash"></i>';
               html+= '</button>';
            html+= '</form>';

            return html;
         }
      }
   ],
});

function validar(){
   if (confirm("¿Desea eliminar?") === false) event.preventDefault();
}

</script>
@endsection