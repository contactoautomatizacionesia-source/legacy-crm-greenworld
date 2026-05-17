@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Grupos Logisticos</h1>
      <a href="{{ route('logistics_group.index') }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class="lead">Listado <small class="text-muted">de Grupos Logisticos</small>.</h3>
            <button onclick="create()" class="btn btn-outline-success btn-sm btn-size ml-auto">
               <i class="fa fa-plus"></i>
               Crear Grupo
            </button>
         </div>
         <table id="tableLogisticsGroup" class="table table-striped">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th class="py-2"></th>
                  <th scope="col" class="col-10 py-2">Nombre</th>
                  <th scope="col" class="col-2 py-2">Creado</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>
</div>
<div class="modal fade" id="create-modal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-success py-2">
            <h5 class="modal-title text-white" id="createModalLabel">{{ $app_name }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body text-muted"></div>
         <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-size" data-dismiss="modal">
               Cerrar <i class="fa fa-window-close"></i>
            </button>
            <button type="button" class="btn btn-success btn-size" id="btnSave">
               Guardar <i class="fa fa-save"></i>
            </button>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-success py-2">
            <h5 class="modal-title text-white" id="editModalLabel">{{ $app_name }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body text-muted"></div>
         <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-size" data-dismiss="modal">
               Cerrar <i class="fa fa-window-close"></i>
            </button>
            <button type="button" class="btn btn-success btn-size" id="btnUpdate">
               Guardar <i class="fa fa-save"></i>
            </button>
         </div>
      </div>
   </div>
</div>
@include('loading-modal')
@include('dialog-modal')
<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
   var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));

   var table = $('#tableLogisticsGroup').DataTable({
      ajax: { 
         type: 'GET',
         url: 'logistics_group_json',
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
         },{ 
            data: 'name' 
         },{ 
            data: 'created_at',
            render: function(data, type, row){
               var f = new Date(data);
               var day = f.getDate();
               var month = f.getMonth() + 1;
               var year = f.getFullYear();
               return `${day}-0${month}-${year}`;
            }
         },{ 
            className: 'text-center d-flex justify-content-center bg-gray-200',
            render: function(data, type, row){
               var html= '';

               if (row.id === 1) {
                  html+= '<span class="badge badge-success">Solo lectura</span>';
               } else {
                  html+= '<button onclick="edit('+row.id+')" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
                     html+= '<i class="fa fa-edit"></i>';
                  html+= '</button >';
                  html+= '<form id="formDestroy" action="/logistics_group/'+row.id+'" method="POST">';
                     html+= '@csrf';
                     html+= '@method("DELETE")';
                     html+= '<button onclick="destroy('+row.id+')" type="button" class="btn text-danger text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Eliminar">';
                        html+= '<i class="fa fa-trash"></i>';
                     html+= '</button>';
                  html+= '</form>';
               }

               return html;
            }
         }
      ],
   });
   function validar(){
      if (confirm("¿Desea eliminar?") === false) event.preventDefault();
   }
   function create() {
      $.ajax({
         type: 'GET',
         url: "{{route('logistics_group.create')}}",
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(html) {
            $('#create-modal .modal-body').empty();
            $('#create-modal .modal-body').html(html);
            $('#create-modal').modal('show');
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   }
   $('#btnSave').on('click', function() {
      $.ajax({
         type: 'POST',
         url: "{{route('logistics_group.store')}}",
         data: $('#formCreate').serialize(),
         dataType: 'json',
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#create-modal').modal('hide');
            $('#dialog-modal .modal-body').empty();
            $('#dialog-modal .modal-body').html(response.message);
            $('#dialog-modal').modal('show');
            table.ajax.reload();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   });
   function edit(id) {
      $.ajax({
         type: 'GET',
         url: "/logistics_group/"+id+"/edit",
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(html) {
            $('#edit-modal .modal-body').empty();
            $('#edit-modal .modal-body').html(html);
            $('#edit-modal').modal('show');
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   }
   $('#btnUpdate').on('click', function() {
      const id = $('input[name="id"]').val();
      $.ajax({
         type: 'PUT',
         url: "/logistics_group/"+id,
         data: $('#formEdit').serialize(),
         dataType: 'json',
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#edit-modal').modal('hide');
            $('#dialog-modal .modal-body').empty();
            $('#dialog-modal .modal-body').html(response.message);
            $('#dialog-modal').modal('show');
            table.ajax.reload();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   });
   function destroy(id) {
      $.ajax({
         type: 'DELETE',
         url: "/logistics_group/"+id,
         data: $('#formDestroy').serialize(),
         dataType: 'json',
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#dialog-modal .modal-body').empty();
            $('#dialog-modal .modal-body').html(response.message);
            $('#dialog-modal').modal('show');
            table.ajax.reload();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   }
</script>
@endsection