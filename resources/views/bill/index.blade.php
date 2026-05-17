@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Facturas</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <div class="d-flex mb-3">
            <h3 class=" lead">Listado de Facturas</h3>
         </div>
         <table id="tableBills" class="table table-striped text-muted">
            <thead class="bg-mundoVerdeGreen">
               <tr class="text-white">
                  <th class="py-2"></th>
                  <th scope="col" class="col-1 py-2">Fecha</th>
                  <th scope="col" class="col-1 py-2">Pagado</th>
                  <th scope="col" class="col-1 py-2"><span class="text-white">#Pedido</span></th>
                  <th scope="col" class="col-2 py-2">Correo</th>
                  <th scope="col" class="col-1 py-2"><span class="text-white">Sub total</span></th>
                  <th scope="col" class="col-1 py-2"><span class="text-white">Iva</span></th>
                  <th scope="col" class="col-1 py-2"><span class="text-white">Total</span></th>
                  <th scope="col" class="col-2 py-2">Método Pago</th>
                  <th class="text-center bg-gray-200 text-muted">Facturar</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>
</div>
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h3 class="modal-title lead" id="invoiceModalLabel">
               <strong>Agregar factura</strong>
            </h3>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <form action="{{route('bills.create')}}" method="GET">
            <div class="modal-body">
               <div class="form-group">
                  <label for="invoice_date">Fecha</label>
                  <input name="invoice_date" type="invoice_date" class="form-control" id="invoice_date" readonly>
               </div>
               <div class="form-group">
                  <label for="invoice_number">Numero</label>
                  <input name="invoice_number" type="invoice_number" class="form-control" id="invoice_number">
               </div>
               <input type="hidden" class="form-control" name="payment_method" id="payment_method">
               <input type="hidden" class="form-control" name="order_id" id="order_id">
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-sm btn-outline-secondary btn-size" data-dismiss="modal">
                  Cerrar <i class="fa fa-close"></i>
               </button>
               <button type="submit" class="btn btn-sm btn-success btn-size">
                  Generar factura <i class="fa fa-cog"></i>
               </button>
            </div>
         </form>
      </div>
   </div>
 </div>
 <div class="modal fade" id="invoicesModal" tabindex="-1" aria-labelledby="invoicesModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h3 class="modal-title lead" id="invoicesModalLabel">
               <strong>Facturas</strong>
            </h3>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body pt-0">
            <div class="row bg-mundoVerdeGreen text-white pt-2">
               <div class="col"><label for="invoice_date">Número</label></div>
               <div class="col text-center"><label for="invoice_date">Descargar</label></div>
               <div class="col text-center"><label for="invoice_date">Eliminar</label></div>
            </div>
            <hr>
            <div class="w-100" id="invoices_modal"></div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary btn-size" data-dismiss="modal">
               Cerrar <i class="fa fa-close"></i>
            </button>
         </div>
      </div>
   </div>
 </div>
 @include('loading-modal')
<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
   var invoiceModal = new bootstrap.Modal(document.getElementById('invoiceModal'));
   var invoicesModal = new bootstrap.Modal(document.getElementById('invoicesModal'));

   var table = $('#tableBills').DataTable({
      ajax: { 
         type: 'GET',
         url: '/bills/json',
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
            render: function(data, type, row)
            {
               const image = (row.code === undefined || row.code === null) ? 'avatar.jpg' : row.code.toString()+'.svg';
               var html = '<img class="w-6" src="images/'+ image.toLowerCase() +'" alt="">';
               return html;
            }
         },
         { 
            className: 'text-center',
            data: 'created_at', 
            render: function(data, type, row) 
            {
               var fecha = new Date(data);
               return fecha.toLocaleDateString('en-US');
            }
         },
         { 
            data: 'date_paid', 
            render: function(data, type, row) 
            {
               var html = "";

               if (data === undefined || data === null) 
               {
                  var fecha_pago = new Date(row.created_at);
                  html = fecha_pago.toLocaleDateString('en-US');
               }
               else 
               {
                  var fecha_pago = new Date(data);
                  html = fecha_pago.toLocaleDateString('en-US');
               }

               return html;
            }
         },
         { 
            className: 'text-center text-success',
            data: 'id',
            render: function(data, type, row)
            {
               return '<strong>'+data+'</strong>';
            }
         },
         { data: 'shipping_email' },
         { 
            className: 'text-right',
            data: 'total_siva', 
            render: function(data, type, row)
            {
               var html = '';
               let EUREuro = new Intl.NumberFormat('de-DE', {
                  style: 'currency',
                  currency: 'EUR',
               });

               if (data === undefined || data === null) html = '0.0'; else html = data;

               return '<strong>'+EUREuro.format(html)+'</strong>';
            }
         },
         { 
            className: 'text-right',
            data: 'total_tax', 
            render: function(data, type, row)
            {
               var html = '';
               let EUREuro = new Intl.NumberFormat('de-DE', {
                  style: 'currency',
                  currency: 'EUR',
               });

               if (data === undefined || data === null) html = '0.0'; else html = data;

               return '<strong>'+EUREuro.format(html)+'</strong>';
            }
         },
         { 
            className: 'text-right',
            data: 'total',
            render: function(data, type, row)
            {
               let EUREuro = new Intl.NumberFormat('de-DE', {
                  style: 'currency',
                  currency: 'EUR',
               });

               return '<strong>'+EUREuro.format(data.toString())+'</strong>';
            }
         },
         { data: 'payment_method_title' },
         { 
            className: 'text-center d-flex justify-content-center bg-gray-200',
            data: 'id',
            render: function(data, type, row){
               var html= '';

               html+= '<button onclick="invoice(\''+row.payment_method+'\', '+row.id+')" class="btn btn-sm btn-success p-0 w-100 me-1" title="Generar" data-toggle="tooltip" data-placement="top">';
                  html+= '<i class="fa fa-plus"></i>';
               html+= '</button>';

               if (row.invoices!==undefined && row.invoices!=='[]' && row.invoices!==null)
               {
                  html+= '<button onclick="invoices(\'' + data + '\')" class="btn btn-sm btn-light p-0 w-100" title="Listar" data-toggle="tooltip" data-placement="top">';
                     html+= '<i class="fa fa-address-card"></i>';
                  html+= '</button>';
               }

               return html;
            }
         },
      ],
   });

   function invoice(payment_method, order_id)
   {
      const date = new Date();

      $.ajax({
         type: 'POST',
         url: "{{route('bills.number')}}",
         data: { 
            _token: '{{ csrf_token() }}',
            'payment_method': payment_method,
            'order_id': order_id
         },
         dataType: 'JSON',
         beforeSend: function() 
         {
            loadingModal.show();
         },
         success: function(response) 
         {
            $('#invoice_number').val(response.invoice_number);
            $('#payment_method').val(payment_method);
            $('#order_id').val(order_id);
         },
         complete: function() 
         {
            loadingModal.hide();
         },
         error: function(xhr, status) 
         {
            console.log(xhr + ' ' + status);
         }
      });

      $('#invoice_date').val(date.toLocaleDateString('en-US'));

      invoiceModal.show();
   }

   function invoices(order_id)
   {
      $.ajax({
         type: 'POST',
         url: "{{route('bills.invoices')}}",
         data: { 
            _token: '{{ csrf_token() }}',
            'order_id': order_id
         },
         dataType: 'JSON',
         beforeSend: function() 
         {
            loadingModal.show();
         },
         success: function(response) 
         {
            var inv_html = '';

            response.forEach((item) => {
               inv_html += '<div class="row py-2" id="INV-' + item.id + '">';
                  inv_html += '<div class="col">';
                     inv_html += '<label for="invoice_date">' + item.number + '</label>';
                  inv_html += '</div>';
                  inv_html += '<div class="col text-center">';
                     inv_html += '<a href="/bills/download/' + item.file + '" target="_blank" class="btn text-dark text-xl py-0" data-toggle="tooltip" data-placement="top" title="Descargar">';
                        inv_html += '<i class="fa fa-download"></i>';
                     inv_html += '</a>';
                  inv_html += '</div>';
                  inv_html += '<div class="col text-center">';
                     inv_html+= '<button onclick="validar(' + item.id + ')" type="button" class="btn btn-sm btn-outline-danger">';
                        inv_html+= '<i class="fa fa-shopping-basket"></i>';
                     inv_html+= '</button>';
                  inv_html += '</div>';
               inv_html += '</div>';
            });

            $('#invoices_modal').empty();
            $('#invoices_modal').html(inv_html);

            invoicesModal.show();
         },
         complete: function() 
         {
            loadingModal.hide();
         },
         error: function(xhr, status) 
         {
            console.log(xhr + ' ' + status);
         }
      });
   }

   function validar(id)
   {
      if (confirm("¿Desea eliminar?") === false) 
      {
         event.preventDefault();
      }
      else 
      {
         $.ajax({
            type: 'POST',
            url: "{{route('bills.destroy')}}",
            data: { 
               _token: '{{ csrf_token() }}',
               'id': id
            },
            dataType: 'JSON',
            beforeSend: function() 
            {
               loadingModal.show();
            },
            success: function(response) 
            {
               debugger;

               if (response) $('#INV-'+id).remove();
               if (!response) {
                  $('#dialog-modal .modal-body p').text('Factura no encontrada!');
                  dialogModal.show();
               }
            },
            complete: function() 
            {
               loadingModal.hide();
            },
            error: function(xhr, status) 
            {
               console.log(xhr + ' ' + status);
            }
         });
      }
   }

</script>
@endsection