@extends('template')
@section('content')
<div class="row mt-6 mx-3 text-sm text-muted pr-3">
   <div class="col-sm-12 pt-3 pb-2 d-flex bg-mundoVerdeGreen shadow rounded my-3 ml-3 mr-12">
      <h1 class="lead text-white">Selecciones</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="col-sm-12 ml-3 p-3 bg-white shadow rounded mb-3">
      <div class="col-sm-12 px-0 mb-6 d-flex">
         <h3 class="lead text-success">
            Listado <small class="text-muted">de selecciones</small>
            <a class="javascript:void()"><i class="fa fa-info-circle"></i></a>.
         </h3>
         <a href="{{route('selections.create')}}" class="btn btn-outline-success btn-sm mr-1 btn-size ml-auto">
            Nueva <i class="fa fa-arrow-circle-left"></i>
         </a>
      </div>
      <table id="tableSelections" class="table display nowrap w-100">
         <thead class="bg-mundoVerdeGreen text-white">
            <tr>
               <th>ID</th>
               <th scope="col" class="col-1 text-left">Fecha</th>
               <th scope="col" class="col-1 text-left">Productos</th>
               <th scope="col" class="col-5 text-left">Título</th>
               <th scope="col" class="col-5 text-left">URL</th>
               <th class="text-center bg-gray-200 text-muted">Acción</th>
            </tr>
         </thead>
     </table>
   </div>
</div>
<div class="modal fade" id="selecctionsModal" tabindex="-1" aria-labelledby="selecctionsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header text-white lead bg-mundoVerdeGreen">
            <h5 class="modal-title" id="selecctionsModalLabel">Productos.</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true text-white">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <table id="tableProducts" class="table table-striped table-sm w-100">
               <thead class="bg-mundoVerdeGreen text-white w-100">
                  <tr>
                     <th scope="col" class="col-3">SKU</th>
                     <th scope="col" class="col-8">Nombre</th>
                     <th scope="col" class="col-1 text-center">Imagen</th>
                  </tr>
               </thead>
               <tbody></tbody>
            </table>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary btn-size" data-dismiss="modal">
               Cerrar <i class="fa fa-window-close"></i>
            </button>
         </div>
      </div>
   </div>
</div>
@include('loading-modal')
<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

   var table = $('#tableSelections').DataTable({
      ajax: {
         type: 'GET',
         url: '/selections_json',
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
               var html = data.toString().padStart(3, '0');

               return html;
            }
         },
         {
            data: 'created_at',
            render: function(data, type, row){
               var date = new Date(data);
               var strDate = date.getDay().toString().padStart(2,'0')+'/'+(date.getMonth()+1).toString().padStart(2,'0')+'/'+date.getFullYear();

               return strDate;
            }
         },
         {
            className: 'text-center',
            data: 'products',
            render: function(data, type, row){
               var array = JSON.parse(data);
               var html = '<button onclick="selections_modal('+row.id+');"><span class="badge badge-pill badge-success">'+array.length.toString()+'</span></button>';

               return html;
            }
         },
         { data: 'title' },
         { data: 'url' },
         {
            className: 'text-center d-flex justify-content-center bg-gray-200',
            render: function(data, type, row){
               var html= '';

               html+= '<a href="/selections/'+row.id+'/edit" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
                  html+= '<i class="fa fa-edit"></i>';
               html+= '</a>';

               html+= '<form id="formDestroy" action="/selections/'+row.id+'" method="POST">';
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
      order: [
         [ 1, 'desc' ]
      ]
   });

   function validar() {
      if (confirm("¿Desea eliminar?") === false) event.preventDefault();
   }

   function selections_modal(id) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

      $.ajax({
         type: 'GET',
         url: '/selections_products/'+id,
         beforeSend: function () {
            loadingModal.show();
         },
         success: function (response) {
            var data = JSON.parse(JSON.stringify(response));

            $('#tableProducts tbody').empty();
            
            data.forEach(element => {
               var html = '';
               html+= '<tr>';
                  html+= '<td scope="row">'+element.sku+'</td>';
                  html+= '<td>'+element.name+'</td>';
                  html+= '<td class="text-center" style="width: 56px; height: 56px;">';
                     html+= '<img src="'+element.images+'" style="width: 56px; height: 56px;">';
                  html+= '</td>';
               html+= '</tr>';

               $('#tableProducts tbody').append(html);
            });

            $('#selecctionsModal').modal('toggle');
         },
         complete: function () {
            loadingModal.hide();
         },
         error: function (xhr, status) {
            console.log(xhr+' '+status);
         }
      });
   }

   /**
    * Test promotions email
    */
    $("#btn-test").on("click", function(event)
   {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      var test_email = $('#test_email').val();
   });

</script>
@endsection