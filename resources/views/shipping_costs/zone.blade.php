@extends('template')

@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
      <h1 class="lead">Regiones de Envío</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 mb-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <div class="mb-3">
            <h3 class="lead">Operaciones <small class="text-muted">de creación y edición de las regiones de envío</small>.</h3>
         </div>
         <form class="needs-validation" novalidate action="/shippingzones{{ $operation==='edit' ? '/'.$zone['id']:'' }}" method="POST">
            @csrf
            @if ($operation==='edit')
            @method('PUT')
            @endif
            <div class="form-row">
               <div class="form-group col-md-1">
                  <label for="id">Id</label>
                  <input name="id" type="text" value="{{ $zone['id'] ?? '' }}" class="form-control form-control-sm" id="id" placeholder="NEW: {{ $new_id }}">
               </div>
               <div class="form-group col-md-3">
                  <label for="zone_method_id">País</label>
                  <div class="input-group">
                     <select name="country_id" onchange="provinces_html(this, 'province_id')" class="form-select" id="country_id" value data-placeholder="País" required>
                        <option></option>
                        @foreach ($countries as $row)
                        <option value="{{ $row['code'] }}" {{ isset($zone['country_id']) ? ($zone['country_id']==$row['code'] ? 'selected':''):'' }}>{{ $row['name'] }}</option>
                        @endforeach
                     </select>
                     <div class="invalid-feedback">Seleccione el país.</div>
                  </div>
               </div>
               <div class="form-group col-md-3">
                  <label for="province_id">Provincia</label>
                  <div class="input-group">
                     <select name="province_id" class="form-select" id="province_id" value data-placeholder="Provincia" required>
                        <option></option>
                        @if ($operation==='edit')
                        @foreach ($provinces as $row)
                        <option value="{{ $row['id'] }}" {{ isset($zone['province_id']) ? ($zone['province_id']==$row['id'] ? 'selected':''):'' }}>{{ $row['name'] }}</option>
                        @endforeach
                        @endif
                     </select>
                     <div class="invalid-feedback">Seleccione la provincia</div>
                  </div>
               </div>
               <div class="form-group col-md-5">
                  <label for="class">Nombre</label>
                  <div class="input-group">
                     <input name="name" type="text" value="{{ $zone['name'] ?? '' }}" size="45" class="form-control form-control-sm" id="name" placeholder="Nombre" required>
                     <div class="invalid-feedback">Introduzca el nombre de la clase</div>
                  </div>
               </div>
            </div>
            <button type="submit" class="btn btn-outline-success btn-sm btn-size">Guardar <i class='fas fa-save'></i></button>
            @if($operation == "edit")
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Cancelar <i class="fa fa-arrow-circle-left"></i></a>
            @endif
         </form>
      </div>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white shadow-md rounded-md">
         <div class="mb-3">
            <h3 class="lead">Listado <small class="text-muted">de las regiones de envío</small>.</h3>
         </div>
         <div class="mb-3 bg-light rounded-md">
            <form id="formFilter" action="/shippingzones" method="get">
               <div class="mb-3 input-group-sm row p-1">
                  <div class="col-md-1 text-center d-flex align-items-center"><span>Filtro: </span></div>
                  <div class="col-md-5">
                     <input type="text" name="filter_name" id="filter_name" value="{{ $filter_name }}" class="form-control form-control-sm border-0" placeholder="Nombre">
                  </div>
                  <div class="col-md-2">
                     <div class="input-group">
                        <select id="filter_country_id" name="filter_country_id" onchange="provinces_html(this, 'filter_province_id')" class="form-select" data-placeholder="País">
                           <option></option>
                           @foreach ($countries as $row)
                           <option value="{{$row['code']}}" {{isset($filter_country_id) ? ($filter_country_id == $row['code'] ? 'selected':''):''}}>{{ $row['name'] }}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="input-group">
                        <select id="filter_province_id" name="filter_province_id" class="form-select" data-placeholder="Provincia">
                           <option></option>
                           @foreach ($provinces as $row)
                           <option value="{{$row['id']}}" {{isset($filter_province_id) ? ($filter_province_id == $row['id'] ? 'selected':''):''}}>{{ $row['name'] }}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
                  <div class="col-md-1">
                     <button type="submit" class="btn btn-sm btn-outline-success px-1" data-toggle="tooltip" data-placement="top" title="Filtrar"><i class="fas fa-filter"></i></i></button>
                     <a href="/shippingzones" class="btn btn-sm btn-secondary px-1" data-toggle="tooltip" data-placement="top" title="Reiniciar"><i class="fa fa-rotate-left"></i></a>
                  </div>
               </div>
            </form>
         </div>
         <table class="table table-sm">
            <thead class="bg-success text-white">
               <tr>
                  <th scope="col" class="col-1">ID</th>
                  <th scope="col">Nombre</th>
                  <th scope="col" class="col-2">Zona</th>
                  <th scope="col" class="col-2">País</th>
                  <th scope="col" class="col-2">Provincia</th>
                  <th scope="col" class="col-1">Operación</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($zones as $row)
               <tr>
                  <th scope="row">{{ $row['id'] }}</th>
                  <td>{{ $row['name'] }}</td>
                  @php
                     $zone_name = "";
                     $zone = App\Models\ShippingZoneLocation::select("name")->where("zone_id", "like", '%"' . $row['id'] . '"%')->first();
                     if (isset($zone)) {
                        $zone = json_decode($zone);
                        $zone_name = $zone->name;
                     }
                  @endphp
                  <td>{{ $zone_name }}</td>
                  <td>{{ $row['country'] }}</td>
                  <td>{{ $row['province'] }}</td>
                  <td>
                     <div class="row m-0">
                        <div class="col-md-6 p-0">
                           <form id="formEdit" class="p-0" action="/shippingzones/{{ $row['id'] }}/edit" method="GET">
                              <button type="submit" class="btn btn-sm text-success" data-toggle="tooltip" data-placement="left" title="Editar"><i class='fas fa-edit'></i></button>
                           </form>
                        </div>
                        <div class="col-md-6 p-0">
                           <form id="formDestroy" class="p-0" action="/shippingzones/{{ $row['id'] }}" method="POST">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm text-danger" data-toggle="tooltip" data-placement="left" title="Borrar"><i class='fas fa-eraser'></i></button>
                           </form>
                        </div>
                     </div>
                  </td>
               </tr>
               @endforeach
            </tbody>
         </table>
         {{ $zones->links() }}
      </div>
   </div>

</div>

<script type="text/javascript">
   $('#country_id').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   $('#province_id').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   $('#filter_country_id').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 2
   });

   $('#filter_province_id').select2({
      theme: "bootstrap-5",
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

   $('#province_id').on('change', function() {
      $('#name').val($('#country_id option:selected').text() + ' - ' + $('#province_id option:selected').text());
   });
</script>
@endsection