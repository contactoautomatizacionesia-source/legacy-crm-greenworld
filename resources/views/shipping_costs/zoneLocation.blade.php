@extends('template')

@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Zonas de Envío</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="mb-3 px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <div class="mb-3">
            <h3 class="lead">Operaciones <small class="text-muted">de creación y edición de las por zona de envío</small>.</h3>
         </div>
         <form class="needs-validation" novalidate action="/shippingzonelocations{{ $operation==='edit' ? '/'.$zonel['id']:'' }}" method="POST">
            @csrf
            @if ($operation==='edit')
            @method('PUT')
            @endif
            <div class="form-row">
               <div class="form-group col-md-2">
                  <label for="id">Id</label>
                  <input name="id" type="text" value="{{ $zonel['id'] ?? '' }}" class="form-control form-control-sm" id="id" placeholder="N:{{ $new_id }}" readonly>
               </div>
               <div class="form-group col-md-6">
                  <label for="name">Nombre</label>
                  <div class="input-group">
                     <input name="name" type="text" value="{{ $zonel['name'] ?? '' }}" size="45" class="form-control form-control-sm" id="name" placeholder="Super Shipping" required>
                     <div class="invalid-feedback">Introduzca el código.</div>
                  </div>
               </div>
               <div class="form-group col-md-4">
                  <label for="zone_method_id">Método</label>
                  <div class="input-group">
                     <select name="zone_method_id" class="form-select" id="zone_method_id" value data-placeholder="postcode" required>
                        <option></option>
                        @foreach ($zone_method as $row)
                        <option value="{{ $row['id'] }}" {{ isset($zonel['zone_method_id']) ? ($zonel['zone_method_id']==$row['id'] ? 'selected':''):'' }}>{{ $row['title'] }}</option>
                        @endforeach
                     </select>
                     <div class="invalid-feedback">Seleccione el tipo.</div>
                  </div>
               </div>
               <div class="form-group col-md-12">
                  <label for="zone_id">Región(es)</label>
                  <div class="input-group">
                     <select name="zone_id[]" multiple="multiple" value="{{ isset($zonel['zone_id']) }}" class="form-select" id="zone_id" value data-placeholder="Irlanda" required>
                        @foreach ($zones as $key => $row)
                        @if($operation == "edit")
                        <option value="{{ $row['id'] }}" {{ in_array($row['id'], json_decode($zonel['zone_id'], true)) ? 'selected':'' }}>{{ $row['name'] }}</option>
                        @else
                        <option value="{{ $row['id'] }}" {{ isset($zonel['zone_id']) ? ($zonel['zone_id']==$row['id'] ? 'selected':''):'' }}>{{ $row['name'] }}</option>
                        @endif
                        @endforeach
                     </select>
                     <div class="invalid-feedback">Seleccione la zona.</div>
                  </div>
               </div>
               <div class="form-group col-md-12">
                  <label for="exceptions">Excepciones</label>
                  <div class="input-group">
                     <select name="exceptions[]" multiple="multiple" value="{{ isset($zonel['exceptions']) }}" class="form-select" id="exceptions" value data-placeholder="Irlanda">
                        @foreach ($zones as $key => $row)
                        @if($operation == "edit")
                        <option value="{{ $row['id'] }}" {{in_array($row['id'], json_decode($zonel['exceptions'], true)) ? 'selected':''}}>{{ $row['name'] }}</option>
                        @else
                        <option value="{{ $row['id'] }}" {{isset($zonel['exceptions']) ? ($zonel['exceptions']==$row['id'] ? 'selected':''):''}}>{{ $row['name'] }}</option>
                        @endif
                        @endforeach
                     </select>
                  </div>
               </div>
            </div>
            <button type="submit" class="btn btn-outline-success btn-sm btn-size">Guardar <i class='fas fa-save'></i></button>
            @if($operation == "edit")
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm btn-size">Cancelar <i class="fa fa-arrow-circle-left"></i></a>
            @endif
         </form>
      </div>
   </div>

   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <div class="mb-3">
            <h3 class="lead">Listado <small class="text-muted">de localizaciones por zona de envío</small>.</h3>
         </div>
         <div class="mb-3 bg-light rounded-md">
            <form id="formFilter" action="/shippingzonelocations" method="get">
               <div class="mb-3 input-group-sm row p-1">
                  <div class="col-md-1 text-center d-flex align-items-center"><span>Filtro: </span></div>
                  <div class="col-md-3"><input type="text" name="filter_name" id="filter_name" value="{{ $filter_name }}" class="form-control form-control-sm border-0" placeholder="Nombre"></div>
                  <div class="col-md-1">
                     <button type="submit" class="btn btn-sm btn-outline-success px-1" data-toggle="tooltip" data-placement="top" title="Filtrar"><i class="fas fa-filter"></i></i></button>
                     <a href="/shippingzonelocations" class="btn btn-sm btn-secondary px-1" data-toggle="tooltip" data-placement="top" title="Reiniciar"><i class="fa fa-rotate-left"></i></a>
                  </div>
               </div>
            </form>
         </div>
         <table class="table table-sm">
            <thead class="bg-success text-white">
               <tr>
                  <th scope="col" class="col-1">ID</th>
                  <th scope="col" class="col-2">Nombre</th>
                  <th scope="col" class="col-3">Región</th>
                  <th scope="col" class="col-3">Excepciones</th>
                  <th scope="col" class="col-2">Método</th>
                  <th scope="col" class="col-1">Operación</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($zonesl as $key => $row)
               <tr>
                  <th scope="row">{{ $row->id }}</th>
                  <td>{{ $row->name }}</td>
                  <td class="text-sm">{!! $row->zones_html !!}</td>
                  <td>{{ $row->exceptions_html }}</td>
                  <td>
                     <div class="row m-0">
                        <div class="col-md-6 p-0">
                           <form id="formEdit" class="p-0" action="/shippingzonelocations/{{ $row->id }}/edit" method="GET">
                              <button type="submit" class="btn btn-sm text-success" data-toggle="tooltip" data-placement="left" title="Editar"><i class='fas fa-edit'></i></button>
                           </form>
                        </div>
                        <div class="col-md-6 p-0">
                           <form id="formDestroy" class="p-0" action="/shippingzonelocations/{{ $row->id }}" method="POST">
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
         {{ $zonesl->links() }}
      </div>
   </div>

</div>

<script type="text/javascript">
   $('#zone_id').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 200
   });

   $('#exceptions').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 200
   });

   $('#zone_method_id').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });
</script>
@endsection