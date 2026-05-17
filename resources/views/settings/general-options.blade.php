<form method="POST" action="/settings/{{ $options->id }}">
   @csrf
   @method('PUT')
   <input type="hidden" name="options" value="general-options">
   
   <div class="mb-3 d-flex border-bottom pb-3">
      <h3 class="lead"><strong>Opciones Generales</strong></h3>
      <button type="submit" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">Guardar <i class="fa fa-save"></i></button>
   </div>

   <div class="px-3 pt-3 pb-1 rounded shadow-md mb-3">
      <div class="form-group row">
         <label for="invoice_number" class="col-sm-4 text-right">Número Correlativo de facturación:</label>
         <div class="col-sm-2">
            <input value="{{$options->invoice_number}}" id="invoice_number" name="invoice_number" type="text" class="form-control form-control-sm text-center" placeholder="000001" size="6" maxlength="6">
         </div>
      </div>
   </div>

   <div class="px-3 pt-3 pb-1 rounded shadow-md mb-3">
      <div class="form-group row">
         <label for="type_management_stock" class="col-sm-4 text-right">Tipo de gestión del stock:</label>
         <div class="col-sm-8">
            <select name="type_management_stock" id="type_management_stock" class="border border-gray-300 w-full py-1 px-3">
               <option>Seleccione</option>
               <option value="2" {{ $options->type_management_stock == '2' ? 'selected' : '' }}>No usar gestión de stock</option>
               <option value="3" {{ $options->type_management_stock == '3' ? 'selected' : '' }}>No vender si no hay stock (Propio o del proveedor)</option>
               <option value="4" {{ $options->type_management_stock == '4' ? 'selected' : '' }}>No vender si no hay stock (Propio)</option>
               <option value="5" {{ $options->type_management_stock == '5' ? 'selected' : '' }}>El pedido se puede atrasar</option>
            </select>
         </div>
      </div>
   </div>

   <div class="px-3 pt-3 pb-1 rounded shadow-md">
      <div class="form-group row">
         <label name="active" class="form-check-label col-sm-4 text-right" for="active">Activo:</label>
         <div class="col-sm-8 form-check">
            <input type="checkbox" name="active" {{ $options->active ? 'checked':'' }} class="form-check-input" id="active">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="company_name">Nombre de Empresa:</label>
         <div class="col-sm-8">
            <input type="text" name="company_name" value="{{ $options->company_name }}" class="form-control form-control-sm" id="company_name">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="email">Correo Electrónico:</label>
         <div class="col-sm-8">
            <input type="email" name="email" value="{{ $options->email }}" class="form-control form-control-sm" id="email" aria-describedby="emailHelp">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="telephone">Teléfono:</label>
         <div class="col-sm-8">
            <input type="text" name="telephone" value="{{ $options->telephone }}" class="form-control form-control-sm" id="telephone">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="telephone">whatsapp:</label>
         <div class="col-sm-8">
            <input type="text" name="whatsapp" value="{{ $options->whatsapp }}" class="form-control form-control-sm" id="whatsapp">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="country">País:</label>
         <div class="col-sm-8">
            <select name="country" onchange="provinces_html(this, 'province_id')" class="form-select form-control form-control-sm" id="country" value data-placeholder="País" required>
               <option></option>
               @foreach ($countries->original as $row)
                  <option value="{{ $row->code }}" {{ isset($options->country) ? ($options->country == $row->code ? 'selected':''):'' }}>{{ $row->name }}</option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="province">Provincia:</label>
         <div class="col-sm-8">
            <select name="province" onchange="cities_html(this, 'province_id')" class="form-select form-control form-control-sm" id="province" value data-placeholder="Provincia" required>
               <option></option>
               @foreach ($provinces as $row)
                  <option value="{{ $row->id }}" {{ isset($options->province) ? ($options->province == $row->id ? 'selected':''):'' }}>{{ $row->name }}</option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="city">Ciudad:</label>
         <div class="col-sm-8">
            <select name="city" class="form-select form-control form-control-sm" id="city" value data-placeholder="Ciudad" required>
               <option></option>
               @foreach ($cities as $row)
                  <option value="{{ $row->id }}" {{ isset($options->city) ? ($options->city == $row->id ? 'selected':''):'' }}>{{ $row->name }}</option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="address">Dirección:</label>
         <div class="col-sm-8">
            <input type="text" name="address" value="{{ $options->address }}" class="form-control form-control-sm" id="address">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="postal_code">Código Postal:</label>
         <div class="col-sm-8">
            <input type="text" name="postal_code" value="{{ $options->postal_code }}" class="form-control form-control-sm" id="postal_code">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="banking_entity">Entidad Bancaria:</label>
         <div class="col-sm-8">
            <input type="text" name="banking_entity" value="{{ $options->banking_entity }}" class="form-control form-control-sm" id="banking_entity">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="account_number">Cuenta de Banco:</label>
         <div class="col-sm-8">
            <input type="text" name="account_number" value="{{ $options->account_number }}" class="form-control form-control-sm" id="account_number">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="facebook">Facebook:</label>
         <div class="col-sm-8">
            <input type="text" name="facebook" value="{{ $options->facebook }}" class="form-control form-control-sm" id="facebook">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="x">X:</label>
         <div class="col-sm-8">
            <input type="text" name="x" value="{{ $options->x }}" class="form-control form-control-sm" id="x">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="instagram">Instagram:</label>
         <div class="col-sm-8">
            <input type="text" name="instagram" value="{{ $options->instagram }}" value="{{ $options->company_name }}" class="form-control form-control-sm" id="instagram">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="linkedin">Linkedin:</label>
         <div class="col-sm-8">
            <input type="text" name="linkedin" value="{{ $options->linkedin }}" class="form-control form-control-sm" id="linkedin">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-4 text-right" for="youtube">Youtube:</label>
         <div class="col-sm-8">
            <input type="text" name="youtube" value="{{ $options->youtube }}" class="form-control form-control-sm" id="youtube">
         </div>
      </div>
   </div>
</form>

<script>

   $('#country').select2({
      theme: "bootstrap-5",
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: $( this ).data( 'placeholder' ),
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   $('#province').select2({
      theme: "bootstrap-5",
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: $( this ).data( 'placeholder' ),
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   $('#city').select2({
      theme: "bootstrap-5",
      width: $( this ).data( 'width' ) ? $( this ).data( 'width' ) : $( this ).hasClass( 'w-100' ) ? '100%' : 'style',
      placeholder: $( this ).data( 'placeholder' ),
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   function provinces_html(tag, tag_result) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         type: 'GET',
         url: '/api/get_provinces_html/' + tag.value,
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(html) {
            $('#' + tag_result).empty();
            $('#' + tag_result).append('<option></option>');
            $('#' + tag_result).append(html);
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status) {
            console.log(xhr + ' ' + status);
         }
      });
   }

   function cities_html(tag, tag_result) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         type: 'GET',
         url: '/api/get_cities_html/' + tag.value,
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(html) {
            $('#' + tag_result).empty();
            $('#' + tag_result).append('<option></option>');
            $('#' + tag_result).append(html);
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status) {
            console.log(xhr + ' ' + status);
         }
      });
   }

</script>
   