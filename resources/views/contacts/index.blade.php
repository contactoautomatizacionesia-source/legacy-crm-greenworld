@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Contactos</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         @if(session('message'))
            <div id="alert-message" class="alert alert-success alert-dismissible fade show" role="alert">
               {{ session('message') }}
            </div>
         @endif
         <div class="d-flex">
            <h3 class="lead">
               Sincronización de contactos con la plataforma Brevo.
               <small clas s="text-muted">tardara en verificar los contactos de ambas plataformas.</small>.
            </h3>
            <button onclick="contacts_brevo()" class="btn btn-success ml-auto">
               Procesar <i class="fa fa-gears"></i>
            </button>
         </div>
      </div>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8 mb-3">
      <div class="bg-white rounded shadow p-3">
         @if(session('message'))
            <div id="alert-message" class="alert alert-success alert-dismissible fade show" role="alert">
               {{ session('message') }}
            </div>
         @endif
         <div class="d-flex">
            <h3 class="lead">
               Sincronización de contactos con el historico de Jardineria el Valles.
               <small clas s="text-muted">tardara en verificar los contactos.</small>.
            </h3>
            <button onclick="sincronizar_historicals()" class="btn btn-success ml-auto">
               Procesar <i class="fa fa-gears"></i>
            </button>
         </div>
      </div>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class=" lead">Listado de contactos.</h3>
            <div class="ml-auto row w-75">
               <div class="col-sm-3 text-left">
                  <label for="url_exportacion_contacts" class="col-form-label">Url exportación excel:</label>
               </div>
               <div class="col-sm-7">
                  <input value="{{route('exportacion.contacts')}}" id="url_exportacion_contacts" type="text" class="form-control-plaintext text-muted border border-light" readonly>
               </div>
               <div class="col-sm-2">
                  <button onclick="window.open('{{route('exportacion.contacts')}}')" class="btn btn-sm btn-outline-success w-100">
                     Abrir <i class="fa fa-arrow-right"></i>
                  </button>
               </div>
            </div>
         </div>
         <table id="tableContacts" class="table table-striped">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th scope="col" class="py-2">País</th>
                  <th scope="col" class="col-1 py-2">Tipo</th>
                  <th scope="col" class="col-2 py-2">Email</th>
                  <th scope="col" class="col-3 py-2">Nombre</th>
                  <th scope="col" class="col-4 py-2">Categoria</th>
                  <th scope="col" class="col-2 py-2">Cliente</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>
</div>
<div class="modal fade" id="product-modal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-success py-2">
            <h5 class="modal-title text-white" id="productModalLabel">CRM mundoenverde.com</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body"></div>
      </div>
   </div>
</div>
@include('loading-modal')
@include('dialog-modal')
<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
   var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));

   var table = $('#tableContacts').DataTable({
      ajax: { 
         type: 'GET',
         url: "{{route('contact.index')}}",
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
      },
      order: [
         [1, 'desc']
      ],
      columns: [
         { 
            data: 'country' 
         },         
         { 
            data: 'type_contacts_name' 
         },
         { 
            data: 'email' 
         },
         { 
            data: 'firts_name',
            render: function(data, type, row){
               var first_name = data==null ? '':data;
               var last_name = row.last_name==null ? '':row.last_name;
               return `${first_name} ${last_name}`;
            }
         },
         { 
            data: 'categorie_name', 
         },
         { 
            data: 'type_contact', 
            render: function(data, type, row) {
               var created_at = new Date(row.created_at).toLocaleDateString();
               var updated_at = row.updated_at!=null ? new Date(row.updated_at).toLocaleDateString():'';
               var html = '';
               if (data===1 || data===6) {
                  if (row.confirmed===1)
                     html += '<span class="text-primary text-xl py-0 px-1"><i class="fa fa-check"></i></span>';
                     else html += '<span class="text-danger text-xl py-0 px-1"><i class="fa fa-times"></i></span>';
               }
               html += `
                  <small class="text-muted">Solicitado:${created_at}</small>
                  <small class="text-muted">Confirmado:${updated_at}</small>
               `;
               return html;
            }
         },
         { 
            className: 'text-center d-flex justify-content-center bg-gray-200',
            render: function(data, type, row){
               var html= '';
               if(row.type_contact===6){
                  html+= '<button onclick="product_show('+row.id+')" type="button" class="btn text-primary text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Producto">';
                     html+= '<i class="fa fa-eye"></i>';
                  html+= '</button>';
                  html+= '<button onclick="send_mail('+row.id+')" type="button" class="btn text-secondary text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Enviar">';
                     html+= '<i class="fa fa-send"></i>';
                  html+= '</button>';
               }
               html+= '<a href="/contact/'+row.id+'/edit" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
                  html+= '<i class="fa fa-edit"></i>';
               html+= '</a>';
               html+= '<form id="formDestroy" action="/contact/'+row.id+'" method="POST">';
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
   function send_mail(id) {
      $.ajax({
         type: 'POST',
         url: '/send_notification_stock',
         data: { id: id, _token: '{{csrf_token()}}' },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            var data = JSON.parse(response);
            $('#dialog-modal .modal-body p').empty();
            $('#dialog-modal .modal-body p').text(data.message);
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
   function product_show(id) {
      $.ajax({
         type: 'GET',
         url: '/contact/product/show',
         data: { id: id },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(html) {
            $('#product-modal .modal-body').empty();
            $('#product-modal .modal-body').html(html);
            $('#product-modal').modal('show');
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error al enviar el correo.');
         }
      });
   }
   setTimeout(function() {
      var alerta = document.getElementById('alert-message');
      if (alerta != null) {
         alerta.classList.remove('show');
         setTimeout(function() {
            alerta.remove();
         }, 150);
      }
   }, 3000);
   function contacts_brevo() {
      $.ajax({
         type: 'GET',
         url: "{{route('contacts.brevo')}}",
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#dialog-modal .modal-body p').empty();
            $('#dialog-modal .modal-body p').text(response.message);
            $('#dialog-modal').modal('show');
            table.ajax.reload();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error.');
         }
      });
   }
   function sincronizar_historicals() {
      $.ajax({
         type: 'GET',
         url: "{{route('sincronizar.historicals')}}",
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#dialog-modal .modal-body p').empty();
            $('#dialog-modal .modal-body p').text(response.message);
            $('#dialog-modal').modal('show');
            table.ajax.reload();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status, error) {
            alert('Error.');
         }
      });
   }
</script>
@endsection