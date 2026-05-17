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
      <form id="form_create_blog" action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
         @csrf

         <div class="bg-white rounded shadow p-3">
            <div class="d-flex mb-3">
               <h4 class="lead text-bold">Crear Entrada</h4>
               <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size ml-auto">Guardar</button>
            </div>
            <hr class="mb-3">
            <div class="form-group">
               <label for="name">Nombre</label>
               <div class="w-full">
                  <input type="text" name="name" id="name" class="form-control" required>
               </div>
            </div>
            <div class="form-group">
               <label for="slug">Slug</label>
               <div class="w-full">
                  <input type="text" name="slug" id="slug" class="form-control" required>
               </div>
            </div>
            <div class="form-group">
               <label for="blog_categories">Categorias</label>
               <div class="w-full">
                  <select name="blog_categories[]" id="blog_categories" class="form-control w-100 border border-gray-100" multiple="multiple" required>
                     <option value="default">Seleccione una opción</option>
                     @foreach ($blog_categories as $key => $blog_cat)
                        <option value="{{$blog_cat->id}}">
                           {{$blog_cat->name}}
                        </option>
                     @endforeach
                  </select>
               </div>
            </div>
            <div class="form-group">
               <label for="name">Descripción corta</label>
               <div class="w-full">
                  <textarea type="text" name="short_description" id="short_description" class="form-control" rows="3" required></textarea>
                  <small id="emailHelp" class="form-text text-muted">Longitud máxima 180 caracteres</small>
               </div>
            </div>
            <div class="form-group">
               <label for="description">Descripcion</label>
               <div class="w-full" style="max-height: 600px!important; height: 550px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit" title="Jodit"></iframe>
                  <textarea name="description" id="description" cols="30" rows="16" class="form-control" hidden></textarea>
               </div>
            </div>
            <div class="form-group">
               <label for="hidden_filters" class="text-sm w-150px">Imagen</label>
               <div class="w-full">
                  <div class="flex items-center mb-8 gap-8">
                     <div class="flex items-center w-full">
                        <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200" for="image">Seleccionar archivo</label>
                        <div class="h-35px w-full px-4 box-border border border-gray-200 border-r-0">
                           <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image">
                        </div>
                        <button type="button" class="clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                     </div>
                  </div>
                  <div id="vistaPrevia" class="mt-4 mb-4" style="display: none;">
                     <div class="closeIcon">X</div>
                  </div>
               </div>
            </div>
            <div class="form-group">
               <label for="publish">Publicado</label>
               <div class="w-full">
                  <label class="switch">
                     <input type="checkbox" name="publish" id="publish">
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
   $('#guardar').on('click', function() {
      let description = $('#iframe_editor').contents().find('.editor').val();
      $('#description').html(description);

      $("#form_create_blog").trigger("submit");
   });

   function updateDeltaView (quill) {
      document.body.querySelector('#delta-view').innerHTML = JSON.stringify(quill.getContents())
   }

   $(document).ready(function() {
      $('#blog_categories').select2();
   });

   document.addEventListener("DOMContentLoaded", ()=>{
      document.querySelector(".closeIcon").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.getElementById('vistaPrevia').style.display = "none";
         document.getElementById('image').value = "";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })

      document.querySelector(".clearImages").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.getElementById('vistaPrevia').style.display = "none";
         document.getElementById('image').value = "";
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
         document.getElementById('image').value = "";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })

      document.querySelector(".clearImages").addEventListener("click", ()=>{
         document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
         document.getElementById('vistaPrevia').style.display = "none";
         document.getElementById('image').value = "";
         document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";
      })

      lector.readAsDataURL(archivo);
   });
</script>
@endsection