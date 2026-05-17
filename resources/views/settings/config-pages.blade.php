<form method="POST" action="/settings/{{ $options->id }}">
   @csrf
   @method('PUT')
   <input type="hidden" name="options" value="config-pages">

   <div class="mb-3 d-flex border-bottom pb-3">
      <h3 class="lead"><strong>Configuración de Tipos de Pago</strong></h3>
      <button type="submit" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">Guardar <i class="fa fa-save"></i></button>
   </div>
   <div class="mb-3">
      <div class="container">
         @foreach ($type_payments as $item)
         @php
            $options = json_decode($item->options);
         @endphp
            <div class="row border-bottom py-1 bg-gray-100">
               <div class="col-1 align-middle">ID</div>
               <div class="col-5 align-middle">Nombre</div>
               <div class="col-2 align-middle text-center">Code</div>
               <div class="col-2 align-middle text-center">Comisión</div>
               <div class="col-2 align-middle text-center">Activo</div>
            </div>
            <div class="row border-bottom py-1 text-muted">
               <div class="col-1 px-0">
                  <input value="{{$item->id}}" type="number" name="id[]" class="form-control form-control-sm border-0" id="id" placeholder="id" readonly>
               </div>
               <div class="col-5">
                  <input value="{{$item->name}}" type="text" name="name[]" class="form-control form-control-sm border-0 bg-gray-50 mb-3" id="name" placeholder="name">
               </div>
               <div class="col-2 text-center">
                  <input value="{{$item->invoice_code}}" id="invoice_code" name="invoice_code[]" type="text"class="form-control form-control-sm text-center" placeholder="PP" size="2" maxlength="2">
               </div>
               <div class="col-2 text-center">
                  <input value="{{$item->commission}}" id="commission" name="commission[]" type="number" step=".01" class="form-control form-control-sm text-center" placeholder="commission">
               </div>
               <div class="col-2 text-center">
                  <div class="form-check">
                     <input type="checkbox" name="active{{$item->id}}" {{($item->active===1) ? 'checked':''}} class="form-control form-control-sm bg-gray-200" id="active">
                  </div>
               </div>
               <div class="col-12 text-center">

                  @if ($item->id === 1) {{-- Tarjeta crédito o debito --}}
                     <div class="form-group row">
                        <div class="col-sm-4">
                           <div class="custom-control custom-switch">
                              <input {{ isset($options->card_test) ? ($options->card_test === 1 ?'checked':'') :'' }} type="checkbox" name="card_test" class="custom-control-input" id="card_test">
                              <label for="card_test" class="custom-control-label">Modo prueba</label>
                           </div>
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="card_url_test" class="col-sm-3 col-form-label text-right">Url pruebas</label>
                        <div class="col-sm-9">
                           <input value="{{ $options->card_url_test ?? '' }}" id="card_code_fuc" name="card_url_test" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="card_url_prod" class="col-sm-3 col-form-label text-right">Url producción</label>
                        <div class="col-sm-9">
                           <input value="{{ $options->card_url_prod ?? '' }}" id="card_url_prod" name="card_url_prod" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="card_code_fuc" class="col-sm-3 col-form-label text-right">Código FUC</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->card_code_fuc ?? '' }}" id="card_code_fuc" name="card_code_fuc" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="card_terminal_number" class="col-sm-3 col-form-label text-right">Número de terminal</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->card_terminal_number ?? '' }}" id="card_terminal_number" name="card_terminal_number" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="card_secret_key" class="col-sm-3 col-form-label text-right">Clave secreta</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->card_secret_key ?? '' }}" id="card_secret_key" name="card_secret_key" type="password" class="form-control">
                        </div>
                     </div>
                  @endif

                  @if ($item->id === 2) {{-- Paypal --}}
                     <div class="form-group row">
                        <div class="col-sm-4">
                           <div class="custom-control custom-switch">
                              <input {{ isset($options->paypal_test) ? ($options->paypal_test === 1 ?'checked':'') :'' }} id="paypal_test" name="paypal_test" type="checkbox" class="custom-control-input">
                              <label for="paypal_test" class="custom-control-label">Modo prueba</label>
                           </div>
                        </div>
                        <div class="col-sm-4">
                           <div class="custom-control custom-switch">
                              <input {{ isset($options->paypal_deadlines) ? ($options->paypal_deadlines === 1 ?'checked':'') :'' }} id="paypal_deadlines" name="paypal_deadlines" type="checkbox" class="custom-control-input">
                              <label for="paypal_deadlines" class="custom-control-label">Widget pago a plazos</label>
                           </div>
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="paypal_id_user" class="col-sm-3 col-form-label text-right">ID de usuario</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->paypal_id_user ?? '' }}" id="paypal_id_user" name="paypal_id_user" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="paypal_key" class="col-sm-3 col-form-label text-right">Clave</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->paypal_key ?? '' }}" id="paypal_key" name="paypal_key" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="paypal_comission" class="col-sm-3 col-form-label text-right">Comisión (%)</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->paypal_comission ?? '' }}" id="paypal_comission" name="paypal_comission" type="number" step=".01" class="form-control">
                        </div>
                     </div>
                  @endif

                  @if ($item->id === 3) {{-- Transferencia bancaria --}}
                     <div class="form-group row">
                        <div class="col-sm-3"></div>
                        <div class="col-sm-4"><label>Nombre entidad bancaria</label></div>
                        <div class="col-sm-5"><label>Número de cuenta</label></div>
                     </div>
                     <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right">Nacionales 1</label>
                        <div class="col-sm-4"><input value="{{ $options->national_bank_1 ?? '' }}" id="national_bank_1" name="national_bank_1" type="text" class="form-control"></div>
                        <div class="col-sm-5"><input value="{{ $options->national_account_1 ?? '' }}" id="national_account_1" name="national_account_1" type="text" class="form-control"></div>
                     </div>
                     <div class="form-group row">
                        <label class="col-sm-3 col-form-label text-right">Nacionales 2</label>
                        <div class="col-sm-4"><input value="{{ $options->national_bank_2 ?? '' }}" id="national_bank_2" name="national_bank_2" type="text" class="form-control"></div>
                        <div class="col-sm-5"><input value="{{ $options->national_account_2 ?? '' }}" id="national_account_2" name="national_account_2" type="text" class="form-control"></div>
                     </div>
                     <div class="form-group row">
                        <label for="inputPassword" class="col-sm-3 col-form-label text-right">Iternacionales</label>
                        <div class="col-sm-4"><input value="{{ $options->international_bank ?? '' }}" id="international_bank" name="international_bank" type="text" class="form-control"></div>
                        <div class="col-sm-5"><input value="{{ $options->international_account ?? '' }}" id="international_account" name="international_account" type="text" class="form-control"></div>
                     </div>
                  @endif

                  @if ($item->id === 4) {{-- Contrareembolso --}}
                     <div class="form-group row">
                        <label for="cashondelivery_comission_minimun" class="col-sm-3 col-form-label text-right">Comisión mínima (EUR)</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->cashondelivery_comission_minimun ?? '' }}" id="cashondelivery_comission_minimun" name="cashondelivery_comission_minimun" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="cashondelivery_comission_maximun" class="col-sm-3 col-form-label text-right">Importe máximo (EUR)</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->cashondelivery_comission_maximun ?? '' }}" id="cashondelivery_comission_maximun" name="cashondelivery_comission_maximun" type="text" class="form-control">
                        </div>
                     </div>
                  @endif

                  @if ($item->id === 5) {{-- Bizum --}}
                     <div class="form-group row">
                        <div class="col-sm-4">
                           <div class="custom-control custom-switch">
                              <input {{ isset($options->bizum_test) ? ($options->bizum_test === 1 ?'checked':'') :'' }} type="checkbox" name="bizum_test" class="custom-control-input" id="bizum_test">
                              <label for="bizum_test" class="custom-control-label">Modo prueba</label>
                           </div>
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="bizum_code_fuc" class="col-sm-3 col-form-label text-right">Código FUC</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->bizum_code_fuc ?? '' }}" id="bizum_code_fuc" name="bizum_code_fuc" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="bizum_terminal_number" class="col-sm-3 col-form-label text-right">Número de terminal</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->bizum_terminal_number ?? '' }}" id="bizum_terminal_number" name="bizum_terminal_number" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="bizum_secret_key" class="col-sm-3 col-form-label text-right">Clave secreta</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->bizum_secret_key ?? '' }}" id="bizum_secret_key" name="bizum_secret_key" type="password" class="form-control">
                        </div>
                     </div>
                  @endif

                  @if ($item->id === 6) {{-- Google pay --}}
                     <div class="form-group row">
                        <div class="col-sm-4">
                           <div class="custom-control custom-switch">
                              <input {{ isset($options->google_pay_test) ? ($options->google_pay_test === 1 ?'checked':'') :'' }} type="checkbox" name="google_pay_test" class="custom-control-input" id="google_pay_test">
                              <label for="google_pay_test" class="custom-control-label">Modo prueba</label>
                           </div>
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="google_pay_code_fuc" class="col-sm-3 col-form-label text-right">Código FUC</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->google_pay_code_fuc ?? '' }}" id="google_pay_code_fuc" name="google_pay_code_fuc" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="google_pay_terminal_number" class="col-sm-3 col-form-label text-right">Número de terminal</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->google_pay_terminal_number ?? '' }}" id="google_pay_terminal_number" name="google_pay_terminal_number" type="text" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="google_pay_secret_key" class="col-sm-3 col-form-label text-right">Clave secreta</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->google_pay_secret_key ?? '' }}" id="google_pay_secret_key" name="google_pay_secret_key" type="password" class="form-control">
                        </div>
                     </div>
                     <div class="form-group row">
                        <label for="google_pay_trade_code" class="col-sm-3 col-form-label text-right">Código comercio google</label>
                        <div class="col-sm-4">
                           <input value="{{ $options->google_pay_trade_code ?? '' }}" id="google_pay_trade_code" name="google_pay_trade_code" type="text" class="form-control">
                        </div>
                     </div>
                  @endif

               </div>
            </div>
         @endforeach
       </div>      
   </div>
</form>
