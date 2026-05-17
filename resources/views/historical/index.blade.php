@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Histórico de Ordenes Jadinería el Valles</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class=" lead">Listado de Ordenes.</h3>
         </div>
         <table id="tableOrders" class="table table-striped">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th scope="col" class="col-1 py-2">Orden</th>
                  <th scope="col" class="col-1 py-2">País</th>
                  <th scope="col" class="col-1 py-2">Fecha</th>
                  <th scope="col" class="col-3 py-2">Nombre</th>
                  <th scope="col" class="col-2 py-2">Teléfono</th>
                  <th scope="col" class="col-1 py-2">Sku</th>
                  <th scope="col" class="col-3 py-2">Producto</th>
                  {{-- <th scope="col" class="py-2">Accción</th> --}}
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

   var table = $('#tableOrders').DataTable({
      ajax: { 
         type: 'GET',
         url: "{{route('historicals.index')}}",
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
            data: 'order_number' 
         },
         { 
            data: 'delivery_country_code', 
         },
         { 
            data: 'order_date', 
            render: function(data, type, row) {
               const fecha = data.trim().split('/'); 
               const dia = fecha[0];
               const mes = fecha[1];
               const anio = fecha[2];
               return `${dia}/${mes}/${anio}`;
            }
         },
         { 
            data: 'billing_name',
            render: function(data, type, row) {
               return data === null ? '':data;
            } 
         },
         { 
            data: 'billing_phone',
         },
         { 
            data: 'product_sku',
         },
         { 
            data: 'product_name', 
            render: function(data, type, row) {
               return data === null ? '':data;
            } 
         },
         // { 
         //    className: 'text-center d-flex justify-content-center bg-gray-200',
         //    render: function(data, type, row) {
         //       var html= '';
         //       html+= '<button onclick="product_show('+row.order_number+')" type="button" class="btn text-success text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Order">';
         //          html+= '<i class="fa fa-eye"></i>';
         //       html+= '</button>';
         //       return html;
         //    }
         // }
      ],
   });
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
</script>
@endsection