@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Configuración del Blog</h1>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form id="formConfigBlog" action="{{ route('config.update') }}" method="POST" enctype="multipart/form-data">
         @csrf

         <div class="bg-white rounded shadow mx-auto p-3">
            <div class="d-flex mb-3">
               <h4 class="lead text-muted">Configurar</h4>
               <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size ml-auto">Guardar</button>
            </div>
            <hr class="mb-3">
            <div class="input-group mb-3">
               <label for="image">Imagen</label>
               <div class="w-full mb-3">
                  <div class="custom-control custom-switch">
                     <input {{ isset($blog_config->show_image) ? ($blog_config->show_image === 1 ? 'checked' : '') : '' }} type="checkbox" class="custom-control-input" id="show_image" name="show_image">
                     <label class="custom-control-label" for="show_image">Mostrar imagen</label>
                  </div>
               </div>
               <div class="w-full">

                  <div class="custom-file mb-3">
                     <input type="file" id="image" name="image" class="custom-file-input" id="validatedCustomFile">
                     <label class="custom-file-label" for="validatedCustomFile">Seleccione archivo</label>
                     <div class="invalid-feedback">Cargue una imagen</div>
                   </div>
               </div>
               <div class="w-full">
                  <img id="img" src="{{ env('APP_URL') }}/{{ $blog_config->image->image ?? '' }}" class="img-thumbnail w-100">
               </div>
            </div>
            <div class="input-group mb-3">
               <label for="title">Titulo</label>
               <div class="w-full">
                  <input type="text" name="title" id="title" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{ $blog_config->title ?? '' }}">
               </div>
            </div>
            <div class="input-group px-0">
               <label for="description">Descripcion</label>
               <div class="w-full px-0" style="max-height: 600px!important; height: 300px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id=1&model=BlogConfig&column=description&height=270" title="Jodit"></iframe>
                  <textarea name="description" id="description" class="form-control hidden">{{ $blog_config->description ?? '' }}</textarea>
               </div>
            </div>
            <div class="form-group">
               <label for="slogan">Boletin de noticias</label>
               <div class="w-full">
                  <textarea type="text" name="slogan" id="slogan" class="form-control" rows="5">{{ $blog_config->slogan ?? '' }}</textarea>
               </div>
            </div>
         </div>
      </form>
   </div>
</div>
<script>
   $('#image').on('change', function(){
      readURL(this, '');
   });

   function readURL(input, num) {
      if (input.files && input.files[0]) { //Revisamos que el input tenga contenido
         var reader = new FileReader(); //Leemos el contenido
         reader.onload = function(e) { //Al cargar el contenido lo pasamos como atributo de la imagen de arriba
            $('#img'+num).attr('src', e.target.result);
         }
         reader.readAsDataURL(input.files[0]);
      }
   }

   $('#guardar').on('click', function() {
      var description = $('#iframe_editor').contents().find('.editor').val();
      $('#description').html(description);

      $("#formConfigBlog").trigger("submit");
   });
</script>
@endsection