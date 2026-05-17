@extends('template')

@section('content')
<div class="mt-10 mb-3 text-sm">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h3 class=" lead">Operación <small class="text-white">de nueva plantilla</small>.</h3>
      <a href="/templates" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-3 bg-white shadow-md rounded-md">
         <form id="formTemplate" method="POST" action="/templates{{ $operation==='edit' ? '/'.$template->id:'' }}" enctype="multipart/form-data" class="needs-validation" novalidate>
            <div class="d-flex">
               <h3 class=" lead">Datos <small class="text-muted">de la plantilla</small>.</h3>
            </div>
            <div class="form-group form-group-sm row mb-3">
               <div class="col-sm-12"><hr></div>
            </div>
            <div class="form-group row mb-1">
               <label for="id" class="col-md-2 col-form-label text-right">Id</label>
               <div class="col-sm-2">
                  <input id="id" name="id" type="text" class="form-control form-control-sm" value="{{ $template->id ?? '' }}" placeholder="NEW: {{ $new_id }}" readonly>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="type" class="col-sm-2 col-form-label text-right">Tipo: </label>
               <div class=" col-sm-3">
                  <select id="type" name="type" class="form-control form-control-sm text-muted" required>
                     <option {{isset($template->type) ? $template->type==='transactional'?'selected':'' : ''}} value="transactional">Transaccional</option>
                     <option {{isset($template->type) ? $template->type==='promotion'?'selected':'' : ''}} value="promotion">Promocional</option>
                     <option {{isset($template->type) ? $template->type==='page'?'selected':'' : ''}} value="page">Página</option>
                   </select>                  
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Seleccione el tipo.</div>
               </div>
            </div>
            <div class="form-group row mb-1">
               <label for="name" class="col-sm-2 col-form-label text-right">Nombre: </label>
               <div class="col-sm-7">
                  <input id="name" name="name" type="text" class="form-control form-control-sm" value="{{ $template->name ?? '' }}" placeholder="Nombre" required>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca el nombre.</div>
               </div>
            </div>
            <div class="form-group row mb-3">
               <label for="route" class="col-sm-2 col-form-label text-right">Route: </label>
               <div class="col-sm-4">
                  <input id="route" name="route" type="text" class="form-control form-control-sm" value="emails_templates" placeholder="Route" required readonly>
                  <div class="valid-feedback">Bien!</div>
                  <div class="invalid-feedback">Introduzca la ruta de la plantilla.</div>
               </div>
            </div>
            <div class="form-group row mb-3">
               <label for="file" class="col-sm-2 col-form-label text-right">Archivo: </label>
               <div class="col-sm-6">
                  <div class="custom-file mb-3">
                     <input id="file" name="file" type="file" class="custom-file-input" required>
                     <label class="custom-file-label" for="file">Seleccione archivo...</label>
                  </div>
               </div>
            </div>
            <div class="form-group form-group-sm row mb-0">
               <div class="col-sm-12"><hr></div>
            </div>
            @csrf
            @if ($operation==='edit')
               @method('PUT')
            @endif
            <button type="sutmit" class="activar btn btn-sm btn-outline-success mr-auto btn-size">
               Guardar <i class="fa fa-save"></i>
            </button>
            @if($operation == "edit")
               <a href="/templates" class="btn btn-secondary btn-sm btn-size">
                  Cancelar <i class="fa fa-arrow-circle-left"></i>
               </a>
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
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>

   $('#body').summernote({
      placeholder: 'Cuerpo del correo',
      tabsize: 2,
      height: 250
   });

</script>
@endsection
