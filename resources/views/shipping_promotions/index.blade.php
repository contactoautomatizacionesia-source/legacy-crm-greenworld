@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 mt-3">
      <h1 class="lead">Promociones</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-3 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 sm:px-6 lg:px-8">

      <div class="px-3 pt-3 bg-white shadow rounded mb-3">
         <div class="lead">
            <h4 class="mb-1">Filtros</h4>
            <hr class="mb-3">
         </div>
         <form action="{{ route('shipping_promotions.index') }}" method="GET">
            <div class="d-flex">
               <div class="form-group row w-50">
                  <label for="name" class="col-sm-2 col-form-label text-right">Nombre</label>
                  <div class="col-sm-10">
                     <input type="text" name="name" id="name" class="form-control text-sm" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
                  </div>
               </div>
               <button class="btn btn-sm btn-outline-secondary btn-size ml-auto mr-1">Reiniciar <i class="fas fa-redo mr-1"></i></button>
               <button type="submit" class="btn btn-sm btn-success btn-size">Buscar <i class="fas fa-search mr-1"></i></i></button>
            </div>
         </form>
      </div>

      <div class="py-3 bg-white shadow rounded px-3 mb-3">
         <div class="mb-3 d-flex">
            <h3 class="lead">Listado de promociones CRM</h3>
            <a href="{{route("shipping_promotions.create")}}" class="btn btn-success btn-sm btn-size ml-auto">
               Crear <i class="fa fa-plus-square"></i>
            </a>
         </div>
         <table id="tablePromotions" class="table mb-3">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th></th>
                  <th scope="col" class="col-1 py-2">Creada</th>
                  <th scope="col" class="col-1 py-2">Programada</th>
                  <th scope="col" class="col-9 py-2">Sujeto</th>
                  <th scope="col" class="col-1 py-2 bg-light text-dark">Activada</th>
                  <th scope="col" class="py-2">Envíos</th>
                  <th scope="col" class="py-2">Lecturas</th>
                  <th scope="col" class="py-2">Clicks</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>

      {{-- <div class="pt-3 bg-white shadow-md rounded-md p-3">
         <div class="mb-3 d-flex">
            <h3 class="lead">Listado de promociones públicadas en Brevo</h3>
         </div>
         <table id="tablePromotions" class="table mb-3">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th scope="col" class="col-6 py-2">Campaña</th>
                  <th scope="col" class="col-2 py-2 text-center">Destinatarios</th>
                  <th scope="col" class="col-2 py-2 text-center">Visualizadas</th>
                  <th scope="col" class="col-2 py-2 text-center">Clics</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($data_brevo->data as $item)
               @php
                  $campaignStats = $item->statistics->campaignStats;
                  foreach ($campaignStats as $key => $value) {
                     $sent = $value->sent;
                     $uniqueClicks = $value->uniqueClicks;
                     $viewed = $value->viewed;
                  }
               @endphp
                  <tr>
                     <td>
                        <span class="h6">{{ $item->name }}</span>
                        <br>
                        <span class="text-muted">
                           #{{ $item->id }} - {!! $item->status == 'sent' ? '<i class="fa fa-circle text-success"></i> Enviada' : '<i class="fa fa-circle text-danger"></i> Pendiente' !!}
                        </span>
                     </td>
                     <td class="text-center">
                        <span class="text-success h6"><strong>{{ $sent }}</strong></span>
                        <br>
                        <span class="text-muted">{{ number_format((floatval($sent) * 100)/floatval($sent), 2) }}%</span>
                     </td>
                     <td class="text-center">
                        <span class="text-success h6"><strong>{{ $viewed }}</strong></span>
                        <br>
                        <span class="text-muted">{{ number_format((floatval($viewed) * 100)/floatval($sent), 2) }}%</span>
                     </td>
                     <td class="text-center">
                        <span class="text-success h6"><strong>{{ $uniqueClicks }}</strong></span>
                        <br>
                        <span class="text-muted">{{ number_format((floatval($uniqueClicks) * 100)/floatval($sent), 2) }}%</span>
                     </td>
                  </tr>
               @endforeach
            </tbody>
         </table>
      </div> --}}

   </div>
</div>
@include('loading-modal')
@include('dialog-modal')
<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
   var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
   var table = $('#tablePromotions').DataTable({
      ajax: { 
         type: 'GET',
         url: '/shipping_promotions/json',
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
         { 
            className: 'text-center',
            data: 'created_at', 
            render: function(data, type, row){
               var date = new Date(data);
               var strDate = date.getDate().toString().padStart(2,'0')+'/'+(date.getMonth()+1).toString().padStart(2,'0')+'/'+date.getFullYear();
               return strDate;
            }
         },
         { 
            className: 'text-center',
            data: 'scheduled_date', 
            render: function(data, type, row){
               var date = new Date(data);
               var strDate = (date.getDate()+1).toString().padStart(2,'0')+'/'+(date.getMonth()+1).toString().padStart(2,'0')+'/'+date.getFullYear();
               return strDate;
            }
         },
         { 
            className: 'text-left',
            data: 'subject' 
         },
         { 
            className: 'text-center bg-light pb-0',
            data: 'status_brevo', 
            render : function(data, type, row) {
               var html = '';
               html+= '<label class="switch">';
                  html+= '<input onclick="activate(' + row.id + ')" type="checkbox" data-id="' + row.id + '" data-status="' + data + '" class="publish_brand" name="status_brevo" id="status_brevo" ' + (data === 1  ? 'checked' : '') + '>';
                  html+= '<span class="slider round"></span>';
               html+= '</label>';
               return html;
            }
         },
         { 
            className: 'text-center',
            render: function(data, type, row){
               var html= '0';
               return html;
            }
         },
         {
            className: 'text-center',
            render: function(data, type, row){
               var html= '0';
               return html;
            }
         },
         {
            className: 'text-center',
            render: function(data, type, row){
               var html= '0';
               return html;
            }
         },
         { 
            className: 'text-center d-flex justify-content-center bg-gray-200',
            render: function(data, type, row){
               var html= '';

               html+= '<a href="/shipping_promotions/'+row.id+'/edit" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
                  html+= '<i class="fa fa-edit"></i>';
               html+= '</a>';

               html+= '<form id="formDestroy" action="/shipping_promotions/'+row.id+'" method="POST">';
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
   function activate(id) {
      $.ajax({
         type: 'GET',
         url: "activate/" + id,
         beforeSend: function () {
            loadingModal.show();
         },
         success: function (response) {
            $('#dialog-modal .modal-body p').html(response.message);
            table.ajax.reload();
            dialogModal.show();
         },
         complete: function () {
            loadingModal.hide();
         },
         error: function (xhr, status) {
            console.log(xhr+' '+status);
         }
      });
   }
</script>
@endsection