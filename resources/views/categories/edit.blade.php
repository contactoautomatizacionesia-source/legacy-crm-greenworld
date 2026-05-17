@extends('template')
@section('content')
<div class="mt-10 mb-3 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
      <h3 class=" lead">Operación <small class="text-white">de edición de catégorias</small>.</h3>
      <a href="{{ route('categorias.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <form id="formCategories" action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data" text="{{$category->id}}">
      @csrf
      @method('PUT')

      <div class="bg-white rounded p-3 mx-6 shadow mb-3">
         <div class="mb-3 d-flex border-b border-gray-200 pb-3">
            <h3 class=" lead">Datos <small class="text-muted">de la categoría</small>.</h3>
            <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size ml-auto">Guardar</button>
         </div>
         <div class="form-group row mb-2">
            <label for="name_category" class=" col-md-3 text-right">Nombre</label>
            <div class="col-md-9">
               <input type="text" name="name_category" id="name_category" class="form-control" value="{{old('name_category', $category->name)}}">
            </div>
         </div>
         <div class="form-group row mb-2">
            <label for="description_category" class="col-md-3 text-right">Descripción</label>
            <div class="col-md-9">
               <input class="form-control" type="text" name="description_category" id="description_category" value="{{old('description_category', $category->description)}}">
            </div>
         </div>
         <div class="form-group row">
            <label for="body_category" class="col-md-3 text-right">Cuerpo</label>
            <div class="col-md-9" style="max-height: 600px!important; height: 550px!important;">
               <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $category->id }}&model=Categories&column=body" title="Jodit"></iframe>
               <textarea name="body_category" id="body_category" rows="6" class="form-control hidden">{{old('body_category', $category->body)}}</textarea>
            </div>
         </div>
      </div>
      <div class="bg-white rounded p-3 mx-6 shadow-md mb-3">
         <div class="mb-3 border-b border-gray-200">
            <h3 class=" lead">Ajustes <small>de la categoría</small>.</h3>
         </div>
         <div class="form-group mb-2 row">
            <label for="slug_category" class="text-right col-md-3">Slug</label>
            <div class="col-md-9">
               <input type="text" name="slug_category" id="slug_category" class="form-control" value="{{old('slug_category', $category->slug)}}">
            </div>
         </div>
         <div class="form-group mb-2 row">
            <label for="publish" class="text-right col-md-3">Publicado</label>
            <div class="col-md-9">
               <div class="w-full">
                  <label class="switch">
                        <input type="checkbox" name="publish_category" id="publish_category" {{ $category->publish == 'true'  ? 'checked' : '' }}>
                        <span class="slider round"></span>
                  </label>
               </div>
            </div>
         </div>
         <div class="form-group mb-2 row">
            <label for="product_orders" class=" text-right col-md-3">Orden de los productos en la categoría</label>
            <div class="col-md-9">
               <select name="product_orders" id="product_orders" class="form-control">
                  <option value="default">Por defecto</option>
                  <option value="relevance">Relevancia</option>
                  <option value="new_first">Más nuevos primero</option>
                  <option value="cheaper_first">Precio: Más baratos primero</option>
                  <option value="more_expensive_first">Precio: Más caros primero</option>
                  <option value="end_discount">Fecha: Finalización de dto.</option>
               </select>
            </div>
         </div>
         <div class=" form-group mb-2 row">
            <label for=" hidden_filters" class=" text-right col-md-3">Filtros ocultos para esta categoría</label>
            <div class="col-md-9">
               <select name="hidden_filters" id="hidden_filters" class=" form-control">
                  <option value="default">Selecciona una opción</option>
                  <option value="crane">Grua</option>
                  <option value="m2">M2</option>
                  <option value="coat">Saco</option>
                  <option value="dimensions">Dimensiones</option>
                  <option value="color">Color</option>
                  <option value="weight">Peso</option>
                  <option value="container">Envase</option>
                  <option value="diameter">Diametro 50.8mm</option>
                  <option value="liters">Litros</option>
               </select>
            </div>
         </div>
         <div class="form-group mb-2 row">
            <label for="parent_category" class="text-right col-md-3">Categoría padre</label>
            <div class="col-md-9">
               <select name="parent_category" id="parent_category" class="form-control">
                  <option value="">Selecciona una categoria</option>
                  @foreach ($all_categories as $item)
                  <option {{$item->id === $category->parent_id ? "selected" : ""}} value="{{$item->id}}">{{$item->name}}</option>
                  @endforeach
               </select>
            </div>
         </div>
         <div class=" form-group mb-2 row">
            <label for="hidden_filters" class=" text-right col-md-3">Imagen</label>
            <div class="col-md-9 input-group-append">
               <div class="custom-file mr-1">
                  <input class="custom-file-input" type="file" name="image" id="image" value="{{asset("/categories")}}/{{$category->image}}">
                  <label for="image" class="custom-file-label">Seleccionar archivo</label>
               </div>
               <button type="button" data-id="{{ $category->id }}" class="eliminar-datos clearImages btn btn-sm btn-danger"><i class="far fa-trash-alt"></i></button>
            </div>
         </div>
         <div class=" form-group mb-2 row d-flex items-center">
            <div class="col-md-3"></div>
            <div id="vistaPrevia" class="col-md-3 px-3 ml-3 img-thumbnail" @if ($category->image) style="background-image: url('{{asset("/categories")}}/{{$category->image}}')" @else style="display: none;" @endif>
               <div class="closeIcon eliminar-datos" data-id="{{ $category->id }}">X</div>
            </div>
         </div>
         <div class=" form-group mb-2 row">
            <label for="rating" class="col-md-3 text-right">Calificación</label>
            <div class="col-md-9">
               <select name="rating" id="rating" class="form-control">
                  <option value="default">-----------</option>
               </select>
            </div>
         </div>
      </div>
      <div class="bg-white rounded p-3 mx-6 shadow-md mb-3">
         <div class="form-group mb-2 row">
            <label for="keywords" class="col-md-3 text-right">Key words</label>
            <div class="col-md-9">
               <textarea name="keywords" id="keywords" rows="6" class="form-control">{{$category->keywords}}</textarea>
            </div>
         </div>
      </div>
   </form>
</div>
<script>
   $(document).on('click', '.eliminar-datos', function() {
      var fila_id = $(this).data('id');
      if (confirm("¿Estás seguro de que deseas eliminar la imagen?")) {
         $.ajax({
            type: "DELETE",
            url: "{{ route('eliminar_catimage', '') }}/" + fila_id,
            data: {
               "_token": "{{ csrf_token() }}"
            },
            success: function(data) {
               window.location.reload();
            },
            error: function(data) {
               console.log('Error:', data);
            }
         });
      }
   });
</script>
<script>
   let publishTag = document.querySelector("#publish_category").checked;
   document.querySelector("#publish_category").value = publishTag;
   document.querySelector("#publish_category").addEventListener("change", () => {
      let publishTag = document.querySelector("#publish_category").checked;
      document.querySelector("#publish_category").value = publishTag;
   })

   document.addEventListener("DOMContentLoaded", () => {
      document.querySelector(".closeIcon").addEventListener("click", () => {
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })
      document.querySelector(".clearImages").addEventListener("click", () => {
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })
   })

   document.getElementById('image').addEventListener('change', function(event) {
      var archivo = event.target.files[0];
      var lector = new FileReader();

      lector.onload = function(e) {
         document.getElementById('vistaPrevia').style.backgroundImage = "url('" + e.target.result + "')";
         document.getElementById('vistaPrevia').style.display = "block";
         document.querySelector(".labelImage ").innerHTML = archivo.name;
      }
      document.querySelector(".closeIcon").addEventListener("click", () => {
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })
      document.querySelector(".clearImages").addEventListener("click", () => {
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })

      lector.readAsDataURL(archivo);
   });
</script>
<script>
   $(document).ready(function() {
      $('#parent_category').select2();
   });

   $('#guardar').on('click', function() {
      let body_category = $('#iframe_editor').contents().find('.editor').val();
      $("#body_category").val(body_category);

      $("#formCategories").trigger("submit");
   });
</script>
<style>
   .editor-container {
      min-height: 10rem;
      height: 100%;
      flex: 1;
      display: flex;
      flex-direction: column;
   }   

   .q_body_category {
      height: 100%;
      flex: 1;
      overflow-y: auto;
      width: 100%;
   }

   #vistaPrevia {
      width: 200px;
      height: 200px;
      background-color: #f1f1f1;
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
   }

   .closeIcon {
      position: absolute;
      top: 15px;
      right: 15px;
      width: 25px;
      height: 25px;
      background-color: red;
      color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
   }

   .ck-content .image {
      max-width: 80%;
      margin: 20px auto;
   }

   .select2-container {
      width: 100% !important;
   }

   .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 33px;
   }

   .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 33px;
   }
</style>
@endsection