@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
      <h1 class="lead">Crear Proveedor</h1>
      <a href="{{ route('suppliers.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form id="formSuppliers" action="{{ route('suppliers.store') }}" method="POST">
         @csrf

         <div class="bg-white rounded shadow-sm px-3 py-3 mb-3">
            <div class="form-group row">
               <label class="col-sm-2 col-form-label text-right" for="supplier_name">Nombre Público</label>
               <div class="col-sm-10">
                  <input type="text" name="supplier_name" id="supplier_name" class="form-control form-control-sm">
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label text-right" for="supplier_slug">Slug</label>
               <div class="col-sm-10">
                  <input type="text" name="supplier_slug" id="supplier_slug" class="form-control form-control-sm">
               </div>
            </div>
            <div class="form-group row invisible">
               <label class="col-sm-2 col-form-label text-right">Visible</label>
               <div class="col-sm-10">
                  <label class="switch">
                     <input type="checkbox" name="publish_supplier" id="publish_supplier">
                     <span class="slider round"></span>
                  </label>
                  <script>
                     let publishTag = document.querySelector("#publish_supplier").checked;
                     document.querySelector("#publish_supplier").value = publishTag;
                     document.querySelector("#publish_supplier").addEventListener("change", () => {
                        let publishTag = document.querySelector("#publish_supplier").checked;
                        document.querySelector("#publish_supplier").value = publishTag;
                     })
                  </script>
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label text-right" for="supplier_slug">Editor Proveedores</label>
               <div class="col-sm-10 px-0" style="max-height: 600px!important; height: 550px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit" title="Jodit"></iframe>
                  <textarea name="suppliers_editor" id="suppliers_editor" rows="3" class="form-control hidden"></textarea>
               </div>
            </div>
            <div class="d-flex">
               <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size mr-auto">Guardar</button>
            </div>
         </div>
      </form>
   </div>
</div>   
<style>
   .note-editor {
      width: 100%;
   }
</style>
<script>
   $('#guardar').on('click', function() {
      let suppliers_editor = $('#iframe_editor').contents().find('.editor').val();
      $('#suppliers_editor').html(suppliers_editor);

      $("#formSuppliers").trigger("submit");
   });
</script>
@endsection
