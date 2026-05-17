@extends('template')
@section('content')
<div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mt-12">
   <form id="formCategoryBlog" action="{{ route('blog_category.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="px-6 py-4 pr-0 mb-8 flex items-center w-full">
         <div class="flex items-center justify-between w-full">
            <a href="{{ route('blog_category.index') }}">
               <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
            </a>
            <button id="guardar" type="button" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>
         </div>
      </div>
      <div class="bg-white rounded-md mx-auto">
         <div class="px-6 py-4 border-b border-gray-200">
            <h4 class="text-lg font-normal text-gray-900">Crear Blog</h4>
         </div>
         <div class="p-6 px-0 grid grid-cols-1 fieldsContainer">
            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="name">Nombre</label>
               <div class="w-full">
                  <input type="text" name="name" id="name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md">
               </div>
            </div>
            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="slug">Slug</label>
               <div class="w-full">
                  <input type="text" name="slug" id="slug" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md">
               </div>
            </div>
            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="description">Descripcion</label>
               <div class="w-full" style="max-height: 600px!important; height: 550px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit" title="Jodit"></iframe>
                  <textarea name="description" id="description" cols="30" rows="16" class="form-control" hidden></textarea>
               </div>
            </div>
            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
               <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="image">Imagen</label>
               <div class="w-full">
                  <div class="flex items-center mb-8 gap-8">
                     <label for="hidden_filters" class="text-sm w-150px">
                        Imagen
                     </label>
                     <div class="flex items-center w-full">
                        <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200" for="image">Seleccionar archivo</label>
                        <div class="h-35px w-full px-4 box-border border border-gray-200 border-r-0">
                           <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image">
                        </div>
                        <button type="button" class="clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                     </div>
                  </div>
                  <div id="vistaPrevia" class="mt-4 mb-4" style="display: none;">
                     <div class="closeIcon">
                        X
                     </div>
                  </div>
               </div>
            </div>
            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
               <div class="bodyContainer__productData--table-inputs-input flex items-center mb-4 pr-4 max-w-xl w-full">
                  <div>
                     <label for="publish" class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[192px]">Publicado</label>
                  </div>
                  <div>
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
         </div>
      </div>
   </form>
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

      $("#formCategoryBlog").trigger("submit");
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