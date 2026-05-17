@extends('template')
@section('content')
<div class="mt-10 mb-3 text-sm">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h3 class=" lead">Operaciónes <small class="text-white">con Download.</small>.</h3>
      <a href="{{route('downloads.index')}}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <form method="POST" action="{{$operation==='edit' ? route('downloads.update', $download):route('downloads.store')}}" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf
            @if ($operation==='edit')
               @method('PUT')
               <input value="{{ $download->file ?? '' }}" name="old" type="text" class="form-control">
            @endif
            <div class="d-flex mb-3">
               <h3 class=" lead">Datos <small class="text-muted">del download</small>.</h3>
               <button type="sutmit" class="activar btn btn-sm btn-outline-success ml-auto btn-size">
                  Guardar <i class="fa fa-save"></i>
               </button>
               @if($operation == "edit")
                  <a href="/templates" class="btn btn-secondary btn-sm btn-size">
                     Cancelar <i class="fa fa-arrow-circle-left"></i>
                  </a>
               @endif
            </div>
            <div class="form-group form-group-sm row mb-3">
               <div class="col-sm-12"><hr></div>
            </div>
            <div class="form-group row mb-1">
               <label for="id" class="col-md-2 col-form-label text-right">Id</label>
               <div class="col-sm-2">
                  <input id="id" name="id" type="text" class="form-control form-control-sm" value="{{ $download->id ?? '' }}" placeholder="NEW: {{ $new_id ?? '' }}" readonly>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="name" class="col-sm-2 col-form-label text-right">Nombre: </label>
               <div class="col-sm-7">
                  <input id="name" name="name" type="text" class="form-control form-control-sm" value="{{ $download->name ?? '' }}" placeholder="Nombre" required>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca el nombre.</div>
               </div>
            </div>
            <div class="form-group row mb-3">
               <label for="route" class="col-sm-2 col-form-label text-right">Url: </label>
               <div class="col-sm-10">
                  <input id="route" name="route" type="text" class="form-control form-control-sm" value="{{ $download->route ?? '' }}" placeholder="{{url('app/public/downloads/')}}" required readonly>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca la ruta del documento.</div>
               </div>
            </div>
            <div class="form-group row mb-3">
               <label for="file" class="col-sm-2 col-form-label text-right">Archivo: </label>
               <div class="col-sm-6">
                  <div class="custom-file">
                     <input id="file" name="file" type="file" class="custom-file-input" required>
                     <label class="custom-file-label" for="file">Seleccione archivo...</label>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>
<script>
   $('#file').on('change', function(event) {
      if (this.files.length > 0) {
         var url_base = $('#route').attr('placeholder');
         var file_name = this.files[0].name;
         var url = url_base + '/' + file_name;
         $('#route').val(url);
      }
   });
</script>
@endsection