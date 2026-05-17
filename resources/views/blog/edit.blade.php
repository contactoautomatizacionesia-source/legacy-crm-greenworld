@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Entradas del Blog</h1>
      <a href="{{route('blog.index')}}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form id="form_edit_blog" action="{{ route('blog.update', $blog) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
         @csrf
         @method('PUT')

         <div class="bg-white rounded shadow mx-auto p-3">
            <div class="d-flex mb-3">
               <h4 class="text-lg font-normal text-gray-900">Editar Entrada</h4>
               <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size ml-auto">Guardar</button>
            </div>
            <hr class="mb-3">
            <div class="input-group mb-3">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="name">Nombre</label>
               <div class="w-full">
                  <input type="text" name="name" id="name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{old('name', $blog->name)}}" required>
               </div>
            </div>
            <div class="input-group mb-3">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="slug">Slug</label>
               <div class="w-full">
                  <input type="text" name="slug" id="slug" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{old('slug', $blog->slug)}}" required> 
               </div>
            </div>
            <div class="input-group mb-3">
               <label for="blog_categories" class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[203px]">Categorias</label>
               <select name="blog_categories[]" id="blog_categories" class="border border-gray-300 w-full py-1 px-3" multiple="multiple" required>
                  <option value="default">Seleccione una opción</option>
                     @foreach ($blog_categories as $key => $blog_cat)
                        <option value="{{$blog_cat->id}}"
                           @if ($blog->categories_id != null)
                              @if (is_array($blog->categories_id))
                                 @foreach ($blog->categories_id as $blog_cat_id)
                                    {{$blog_cat_id == $blog_cat->id ? 'selected' : ''}}
                                 @endforeach
                              @else
                                 @foreach (json_decode($blog->categories_id) as $blog_cat_id)
                                    {{$blog_cat_id == $blog_cat->id ? 'selected' : ''}}
                                 @endforeach
                              @endif
                           @endif>
                           {{$blog_cat->name}}
                        </option>
                     @endforeach
               </select>
            </div>
            <div class="form-group">
               <label for="name">Descripción corta</label>
               <div class="w-full">
                  <textarea type="text" name="short_description" id="short_description" class="form-control" maxlength="175" rows="3">{{ old('name', $blog->short_description) }}</textarea>
                  <small id="emailHelp" class="form-text text-muted">Longitud máxima 180 caracteres</small>
               </div>
            </div>
            <div class="input-group">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="description">Descripcion</label>
               <div class="w-full" style="max-height: 600px!important; height: 550px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $blog->id }}&model=Blog&column=description" title="Jodit"></iframe>
                  <textarea name="description" id="description" class="form-control hidden">{{ old('description', $blog->description) }}</textarea>
               </div>
            </div>
            <div class="input-group mb-3 mt-10">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="image">Imagen</label>
               <div class="w-full">
                  <div class="flex items-center gap-8">
                     <div class="flex items-center w-full">
                        <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200" for="image">Seleccionar archivo</label>
                        <div class="h-35px w-full px-4 box-border border border-gray-200 border-r-0">
                           <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image" value="{{asset("/blogs")}}/{{$blog->image}}">
                        </div>
                        <button type="button" data-id="{{ $blog->id }}" class="eliminar-datos clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                     </div>
                  </div>
                  <div id="vistaPrevia" class="mt-4 mb-4" @if ($blog->image) style="background-image: url('{{asset("/blogs")}}/{{$blog->image}}')" @else style="display: none;" @endif>
                     <div class="closeIcon eliminar-datos" data-id="{{ $blog->id }}">
                        X
                     </div>
                  </div>
               </div>
            </div>
            <div class="input-group mb-3">
               <div class="bodyContainer__productData--table-inputs-input flex items-center mb-4 pr-4 max-w-xl w-full">
                  <div>
                     <label for="publish" class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[192px]">Publicado</label>
                  </div>
                  <div>
                     <label class="switch">
                        <input type="checkbox" name="publish" id="publish" {{ $blog->publish == 1  ? 'checked' : '' }}>
                        <span class="slider round"></span>
                     </label>
                     <script>
                        let publishProduct = document.querySelector("#publish").checked;
                        if (publishProduct == true) {
                           publishProduct = 1;
                        } else {
                           publishProduct = 0;
                        }
                        document.querySelector("#publish").value = publishProduct;
                        document.querySelector("#publish").addEventListener("change", ()=>{
                           let publishProduct = document.querySelector("#publish").checked;
                           if (publishProduct == true) {
                              publishProduct = 1;
                           } else {
                              publishProduct = 0;
                           }
                           document.querySelector("#publish").value = publishProduct;
                        })
                     </script>
                  </div>
               </div>
            </div>
         </div>
      </form>
   </div>
</div>
<style>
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
</style>
<script>
   $(document).ready(function() {
      $('#blog_categories').select2();
   });

   $(document).on('click', '.eliminar-datos', function () {
      var fila_id = $(this).data('id');
      if (confirm("¿Estás seguro de que deseas eliminar la imagen?")) {
         $.ajax({
            type: "DELETE",
            url: "{{ route('eliminar_blogimage', '') }}/" + fila_id,
            data: {
               "_token": "{{ csrf_token() }}"
            },
            success: function (data) {
               window.location.reload();
            },
            error: function (data) {
               console.log('Error:', data);
            }
         });
      }
   });

   document.addEventListener("DOMContentLoaded", ()=>{
      document.querySelector(".closeIcon").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })

      document.querySelector(".clearImages").addEventListener("click", ()=>{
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

      document.querySelector(".closeIcon").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.getElementById('vistaPrevia').style.display = "none";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

      })

      document.querySelector(".clearImages").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.getElementById('vistaPrevia').style.display = "none";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

      })

      lector.readAsDataURL(archivo);
   });

   $('#guardar').on('click', function() {
      debugger;

      var description = $('#iframe_editor').contents().find('.editor').val();
      $('#description').html(description);

      $("#form_edit_blog").trigger("submit");
   });
</script>
@endsection