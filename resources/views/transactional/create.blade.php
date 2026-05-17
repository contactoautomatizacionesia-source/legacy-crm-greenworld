@extends('template')
@section('content')
<div class="mt-10 mb-3 text-sm">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h3 class=" lead">Operación <small class="text-white">de creación y edición de correo transaccional o configuración de automático</small>.</h3>
      <a href="/transactional" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <form id="formNotify" method="POST" action="/transactional{{ $operation==='edit' ? '/'.$notify['id']:'' }}" class="needs-validation" novalidate>
            <div class="d-flex mb-3">
               <h3 class="lead">Datos <small class="text-muted">del correo o automático</small>.</h3>
               @if ($operation === 'edit')
                  <div class="ml-auto px-0 w-50">
                     <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                           <span class="input-group-text lead">TEST: </span>
                        </div>
                        @if ($notify->code == "PE" || $notify->code == "CP")
                           <input id="test_order" type="text" class="form-control form-control-sm" placeholder="Número de pedido">    
                        @endif
                        <input id="test_email" type="email" class="form-control form-control-sm" placeholder="Correo destinatario">
                        <div class="input-group-append">
                           <button id="btnTestMail" type="button" class="btn py-0 btn-success">
                              <i class="fa fa-mail-forward"></i>
                           </button>
                        </div>
                     </div>
                  </div>
               @endif
            </div>
            <div class="form-group form-group-sm row mb-3"><div class=" col-sm-12"><hr></div></div>
            <div class="form-group row mb-1">
               <label for="id" class="col-md-2 text-right">Id</label>
               <div class="col-sm-2">
                  <input id="id" name="id" type="text" class="form-control form-control-sm" value="{{ $notify['id'] ?? '' }}" placeholder="NEW: {{ $new_id }}" readonly>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="code" class=" col-sm-2 col-form-label text-right">Código: </label>
               <div class="col-sm-2">
                  <input id="code" name="code" type="text" class="form-control form-control-sm" value="{{ $notify->code ?? '' }}" {{ isset($notify->code) ? 'readonly':'' }} maxlength="2" placeholder="Código" required>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca el código.</div>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="name" class=" col-sm-2 col-form-label text-right">Nombre: </label>
               <div class="col-sm-7">
                  <input id="name" name="name" type="text" class="form-control form-control-sm" value="{{ $notify->name ?? '' }}" maxlength="100" placeholder="Nombre" required>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca el nombre.</div>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="template" class="col-sm-2 col-form-label text-right">Plantilla: </label>
               <div class=" col-sm-3">
                  <select id="template" name="template" class="form-control form-control-sm text-muted">
                     <option selected>Seleccione plantilla</option>
                     @foreach ($templates as $template)
                        <option {{ isset($notify->template) ? ($template->id === intval($notify->template) ? 'selected' : '') : ''}} value="{{$template->id}}">{{$template->name}}</option>
                     @endforeach
                  </select>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Seleccione la plantilla.</div>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="coupons" class="col-sm-2 col-form-label text-right">Cupon: </label>
               <div class="col-sm-7">
                  <select name="coupons[]" id="coupons" class="coupons form-control border rounded border-gray-300 box-border" multiple>
                     @foreach ($coupons as $coupon)
                        @if (isset($notify))
                           @if (in_array(strval($coupon->id), $notify_coupons))
                              <option selected value="{{ $coupon->id }}">{{$coupon->code}}</option>
                           @else
                              <option value="{{ $coupon->id }}">{{$coupon->code}}</option> 
                           @endif
                        @else
                           <option value="{{ $coupon->id }}">{{$coupon->code}}</option> 
                        @endif
                     @endforeach
                  </select>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="from" class=" col-sm-2 col-form-label text-right">De (from): </label>
               <div class=" col-sm-7">
                  <input id="from" name="from" type="text" class="form-control form-control-sm" value="{{ $notify->from ?? '' }}" placeholder="De" required>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca quien envia.</div>
               </div>
            </div>
            <div class="form-group row mb-3">
               <label for="name" class=" col-sm-2 col-form-label text-right">Cuerpo: </label>
               <div class="col-sm-10 px-2" style="max-height: 600px!important; height: 550px!important;">
                  @if ($operation==='edit')
                     <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $notify->id }}&model=NotifysType&column=body" title="Jodit"></iframe>
                  @else
                     <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit" title="Jodit"></iframe>
                  @endif
                  <textarea name="body" id="body" class="form-control hidden" cols="30" rows="20" required>{{ $notify->body ?? '' }}</textarea>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca el cuerpo o mensaje.</div>
               </div>
            </div>
            @csrf
            @if ($operation==='edit')
               @method('PUT')
            @endif
            <button id="guardar" type="button" class="activar btn btn-sm btn-outline-success mr-auto btn-size">Guardar <i class="fa fa-save"></i></button>
            @if($operation == "edit")
               <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm btn-size">Cancelar <i class="fa fa-arrow-circle-left"></i></a>
            @endif
         </form>
      </div>
   </div>
</div>
<style>
   .ck-content .image {
      max-width: 80%;
      margin: 20px auto;
   }
</style>
<script>
   $(document).ready(function() {
      $('.coupons').select2();
   });
</script>
<script>
   $('document').ready(function(){
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      $('#guardar').on('click', function() {
         let body = $('#iframe_editor').contents().find('.editor').val();
         $('#body').html(body);

         $("#formNotify").trigger("submit");
      });
      $('#btnTestMail').on('click', function() {
         var order = $('#test_order').val();
         var email = $('#test_email').val();
         var code = $('#code').val().toString().trim();
         var url = undefined;
         var data = undefined;

         if (email == undefined || email == "") {
            $('#dialog-modal .modal-body p').text('Debe introducir el Email!');
            dialogModal.show();
            return false;
         }
         if (code == 'CP' || code == 'PE') {
            if (order == undefined || order == "") {
               $('#dialog-modal .modal-body p').text('Debe introducir la orden!');
               dialogModal.show();
               return false;
            }
         }
         switch (code) {
            case 'RC':  //Send restore password.
               url = '{{ route('contact.restore_password') }}';
               data = { _token: '{{ csrf_token() }}', email: email };
               break;
            case 'NW':  //Send subcriber newletter.
               url = '{{ route('contact.send_subscriber') }}';
               data = { _token: '{{ csrf_token() }}', email: email };
               break;
            case 'BN':  //Last send subcriber newletter.
               url = '{{ route('contact.register_verify') }}';
               data = { _token: '{{ csrf_token() }}', email: email };
               break;
            case 'SR':  //Send email user register.
               url = '{{ route('contact.send_user_register') }}';
               data = { _token: '{{ csrf_token() }}', email: email };
               break;
            case 'BV':  //Last send email user register.
               url = '{{ route('contact.last_send_user_register') }}';
               data = { _token: '{{ csrf_token() }}', email: email };
               break;
            case 'PE':  //Send notify order.
               url = '{{ route('order.send_notify_order') }}';
               data = { _token: '{{ csrf_token() }}', email: email, order: order };
               break;
            case 'CP':  //Send notify confirm order.
               url = '{{ route('order.send_notify_confirm_order') }}';
               data = { _token: '{{ csrf_token() }}', email: email, order: order };
               break;
            case 'NS':  //Send notification stock.
               url = '{{ route('contact.send_notification_stock') }}';
               data = { 
                  _token: '{{ csrf_token() }}', 
                  email: email, 
                  sku: '153620M',
                  variation_id: '',
               };
               break;
         }
         $.ajax({
            url: url,
            method: 'POST',
            data: data,
            beforeSend: function() {
               loadingModal.show();
            },
            success: function(response) {
               $('#dialog-modal .modal-body p').text('Email enviado revise su buzon de!');
               dialogModal.show();
            },
            complete: function() {
               loadingModal.hide();
            },
            error: function(xhr) {
               console.log(xhr.responseText);
            }
         });
      });
   });
</script>
@endsection
