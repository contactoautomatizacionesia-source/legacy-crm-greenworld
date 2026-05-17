@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h1 class="lead">Selección</h1>
      <a href="{{ route('selections.index') }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>

   <div class="px-3 pt-3 pb-2 bg-white shadow-md rounded-md mx-6 my-3">
      <form id="formSelection" action="/selections{{ $operation==='edit' ? '/'.$selections->id:'' }}" method="POST" enctype="multipart/form-data" class="mb-9 needs-validation" novalidate>
         @csrf

         @if ($operation==='edit')
            @method('PUT')
            <input type="hidden" name="id" id="id" value="{{$selections->id ?? ''}}">    
         @endif

         <div class="form-group d-flex mb-3">
            <h4 class="text-lg">Crear nueva selección:</h4>
            <button id="guardar" type="button" class="btn btn-sm btn-size btn-outline-success ml-auto" data-toggle="tooltip" data-placement="top" title="Guardar">
               Guardar <i class="fa fa-save"></i>
            </button>
         </div>
         
         <hr class="mb-3">

         <div class="form-group row">
            <label for="title" class="col-sm-3 col-form-label text-right">Título: </label>
            <div class="col-sm-9">
               <input type="text" name="title" id="title" value="{{$selections->title ?? ''}}" class="form-control" required>
               <div class="valid-feedback">Se ve bien!</div>
               <div class="invalid-feedback">Por favor proporcione el título.</div>   
            </div>
         </div>
         <div class="form-group row">
            <label for="description" class="col-sm-3 col-form-label text-right">Descripción: </label>
            <div class="col-sm-9 p-2" style="max-height: 600px!important; height: 450px!important;">
               @if ($operation==='edit')
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $selections->id }}&model=Selection&column=description&height=410" title="Jodit"></iframe>
               @else
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?height=410" title="Jodit"></iframe>
               @endif
               <textarea class="form-control hidden" name="description" id="description" rows="2" required>{{ $selections->description ?? '' }}</textarea>
               <div class="valid-feedback">Se ve bien!</div>
               <div class="invalid-feedback">Por favor proporcione la descripción.</div>
               <small id="emailHelp" class="form-text text-muted">Longitud máxima 145 caracteres</small>
            </div>
         </div>
         <div class="form-group row">
            <label for="url" class="col-sm-3 col-form-label text-right">URL: </label>
            <div class="col-sm-9">
               <input type="text" name="url" id="url" value="{{$selections->url ?? ''}}" class="form-control" required>
               <div class="valid-feedback">Se ve bien!</div>
               <div class="invalid-feedback">Por favor proporcione la url.</div>   
            </div>
         </div>
         <div class="form-group row">
            <label for="url_text" class="col-sm-3 col-form-label text-right">Texto para enlace: </label>
            <div class="col-sm-7">
               <input type="text" name="url_text" id="url_text" value="{{$selections->url_text ?? ''}}" class="form-control" required>
               <div class="valid-feedback">Se ve bien!</div>
               <div class="invalid-feedback">Por favor proporcione el texto para enlace.</div>   
            </div>
         </div>
         <div class="form-group row">
            <label for="products" class="col-sm-3 col-form-label text-right">Productos: </label>
            <div class="col-sm-9">
               <select name="products[]" id="products" class="products form-control border border-gray-100 box-border" multiple required>
                  @foreach ($products as $product)
                     @if (isset($selections))
                        @php
                           $products_ids = $selections->products!==null ? json_decode($selections->products, true) : [];
                        @endphp
                        @if (in_array(strval($product->id), $products_ids))
                           <option selected value="{{$product->id}}">{{$product->name}}</option>
                        @else
                           <option value="{{$product->id}}">{{$product->name}}</option>
                        @endif
                     @else
                        <option value="{{$product->id}}">{{$product->name}}</option>
                     @endif
                  @endforeach
               </select>
               <div class="valid-feedback">Se ve bien!</div>
               <div class="invalid-feedback">Por favor seleccione los productos.</div>   
            </div>
         </div>
         <div class="form-group row">
            <label for="products" class="col-sm-3 col-form-label text-right">Imagenes: </label>
            <div class="col-sm-9">
               <div class="row">
                  <div class="col-sm-4">
                     <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input form-control" id="image1" name="image1" required>
                        <label class="custom-file-label" for="image1">Seleccione archivo...</label>
                        <div class="invalid-feedback">Cargue la imagen</div>
                     </div>
                     <div class="col-12 d-flex justify-content-center">
                        <img id="img1" src="{{ env('APP_URL') }}/{{ $images->image1->image ?? '' }}" class="img-thumbnail" style="height: 100px; width: 100px;">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <div class="custom-file mb-3 w-100">
                        <input type="file" class="custom-file-input form-control" id="image2" name="image2" required>
                        <label class="custom-file-label" for="image2">Seleccione archivo...</label>
                        <div class="invalid-feedback">Cargue la imagen</div>
                     </div>
                     <div class="col-12 d-flex justify-content-center">
                        <img id="img2" src="{{ env('APP_URL') }}/{{ $images->image2->image ?? '' }}" class="img-thumbnail" style="height: 100px; width: 100px;">
                     </div>
                  </div>
                  <div class="col-sm-4">
                     <div class="custom-file mb-3">
                        <input type="file" class="custom-file-input form-control" id="image3" name="image3" required>
                        <label class="custom-file-label" for="image3">Seleccione archivo...</label>
                        <div class="invalid-feedback">Cargue la imagen</div>
                     </div>
                     <div class="col-12 d-flex justify-content-center">
                        <img id="img3" src="{{ env('APP_URL') }}/{{ $images->image3->image ?? '' }}" class="img-thumbnail" style="height: 100px; width: 100px;">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </form>
   </div>
</div>
<script>
   $(document).ready(function() {
      $('.products').select2();
   });

   $('#guardar').on('click', function() {
      var description = $('#iframe_editor').contents().find('.editor').val();
      $('#description').html(description);

      $("#formSelection").trigger("submit");
   });

   $('#image1').on('change', function(){
      readURL(this, '1');
   });

   $('#image2').on('change', function(){
      readURL(this, '2');
   });

   $('#image3').on('change', function(){
      readURL(this, '3');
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
</script>
@endsection