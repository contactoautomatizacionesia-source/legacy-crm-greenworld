@extends('template')

@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Clases de Envío</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md mb-3">
         <div class="mb-3">
            <h3 class="lead">Operaciones <small>de creación y edición de clases de envío</small>.</h3>
         </div>
         <form class="needs-validation" novalidate action="/shippingclass{{ $operation==='edit' ? '/'.$class['id']:'' }}" method="POST">
            @csrf
            @if ($operation==='edit')
            @method('PUT')
            @endif
            <div class="form-row">
               <div class="form-group col-md-1">
                  <label for="id">Id</label>
                  <input name="id" type="text" value="{{ $class['id'] ?? '' }}" class="form-control form-control-sm" id="id" placeholder="NEW: {{ $new_id }}">
               </div>
               <div class="form-group col-md-3">
                  <label for="class">Clase</label>
                  <div class="input-group">
                     <input name="class" type="text" value="{{ $class['class'] ?? '' }}" size="45" class="form-control form-control-sm" id="class" placeholder="mistral, paquete_med" required>
                     <div class="invalid-feedback">Introduzca el nombre de la clase.</div>
                  </div>
               </div>
               <div class="form-group col-md-3">
                  <label for="slug">Slug</label>
                  <div class="input-group">
                     <input name="slug" value="{{ $class['slug'] ?? '' }}" type="text" size="45" class="form-control form-control-sm" id="slug" placeholder="mistral, paquete_med" required>
                     <div class="invalid-feedback">Introduzca el slug de la clase.</div>
                  </div>
               </div>
               <div class="form-group col-md-5">
                  <label for="description">Descripción</label>
                  <div class="input-group">
                     <input name="description" value="{{ $class['description'] ?? '' }}" size="100" type="text" class="form-control form-control-sm" id="description" placeholder="planta-artificial-andudecor, mistral, planta-viva" required>
                     <div class="invalid-feedback">Introduzca la descripción de la clase.</div>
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
            <h3 class="lead">Listado <small class="text-muted">de las clases de envío</small>.</h3>
         </div>
         <div class="mb-3 bg-light rounded-md">
            <form id="formFilter" action="/shippingclass" method="get">
               <div class="mb-3 input-group-sm row p-1">
                  <div class="col-md-1 text-center d-flex align-items-center"><span>Filtro: </span></div>
                  <div class="col-md-3"><input type="text" name="filter_class" id="filter_class" value="{{ $filter_class }}" class="form-control form-control-sm border-0" placeholder="Clase"></div>
                  <div class="col-md-3"><input type="text" name="filter_slug" id="filter_slug" value="{{ $filter_slug }}" class="form-control form-control-sm border-0" placeholder="Slug"></div>
                  <div class="col-md-4"><input type="text" name="filter_description" id="filter_description" value="{{ $filter_description }}" class="form-control form-control-sm border-0" placeholder="Descripción"></div>
                  <div class="col-md-1">
                     <button type="submit" class="btn btn-sm btn-outline-success px-1" data-toggle="tooltip" data-placement="top" title="Filtrar"><i class="fas fa-filter"></i></i></button>
                     <a href="/shippingclass" class="btn btn-sm btn-secondary px-1" data-toggle="tooltip" data-placement="top" title="Reiniciar"><i class="fa fa-rotate-left"></i></a>
                  </div>
               </div>
            </form>
         </div>
         <table class="table table-sm">
            <thead class=" bg-success text-white">
               <tr>
                  <th scope="col" class="col-1">ID</th>
                  <th scope="col" class="col-3">Clase</th>
                  <th scope="col" class="col-3">Slug</th>
                  <th scope="col">Descripción</th>
                  <th scope="col" class="col-1">Operación</th>
               </tr>
            </thead>
            <tbody>
               @foreach ($classes as $row)
               <tr>
                  <th scope="row">{{ $row['id'] }}</th>
                  <td>{{ $row['class'] }}</td>
                  <td>{{ $row['slug'] }}</td>
                  <td>{{ $row['description'] }}</td>
                  <td>
                     <div class="row m-0">
                        <div class="col-md-6 p-0">
                           <form id="formEdit" class="p-0" action="/shippingclass/{{ $row['id'] }}/edit" method="GET">
                              <button type="submit" class="btn btn-sm text-success" data-toggle="tooltip" data-placement="left" title="Editar"><i class='fas fa-edit'></i></button>
                           </form>
                        </div>
                        <div class="col-md-6 p-0">
                           <form id="formDestroy" class="p-0" action="/shippingclass/{{ $row['id'] }}" method="POST">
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
      </div>
   </div>

</div>

<script type="text/javascript">
   // $('#formDestroy').on('submit', function (e){
   //    debugger;

   //    $.confirm({
   //       title: 'CRM Mundoenverde',
   //       content: 'Desea eliminar el registro?',
   //       type: 'green',
   //       buttons: {   
   //          cancel: function(){
   //             e.preventDefault();
   //          },
   //          ok: {
   //             text: "ok!",
   //             btnClass: 'btn-primary',
   //             keys: ['enter'],
   //             action: function(){
   //                debugger;
   //                //$('#formDestroy'+id).submit();
   //             }
   //          }
   //       }
   //    });
   // });
</script>
@endsection