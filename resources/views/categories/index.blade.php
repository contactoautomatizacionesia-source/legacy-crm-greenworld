@extends('template')
@section('content')

<div class="mt-10 text-sm">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Categorías</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-md mb-3 pb-3 shadow-md">
         <form action="{{route('categorias.index')}}" method="get">
            <div class="px-6 py-3 border-b border-gray-200">
               <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
            </div>
            <div class="px-6 my-3 col-10 row">
               <div class="form-group col-6 row">
                  <label for="name" class="col-sm-3 text-right">Nombre</label>
                  <div class="col-sm-9">
                  <input type="text" name="name" id="name" class="form-control" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
                  </div>
               </div>
               <div class="form-group col-6 row">
                  <label for="slug" class="col-sm-3 text-right">Slug</label>
                  <div class="col-sm-9">
                  <input type="text" name="slug" id="slug" class="form-control" @if(isset($_GET['slug'])) value="{{$_GET['slug']}}" @endif>
                  </div>
               </div>
            </div>
            <div class="px-3 col-12">
               <button class="btn btn-sm btn-secondary btn-size">Reiniciar <i class="fas fa-redo mr-1"></i></button>
               <button type="submit" class="btn btn-sm btn-outline-success btn-size ml-1">Buscar <i class="fas fa-search mr-1"></i></i></button>
            </div>
         </form>
      </div>

      <div class="bg-white rounded-md p-3">
         <div class="mb-3 d-flex">
            <h3 class="lead">Listado</h3>
            <div class="row w-75 ml-auto">
               <div class="col-sm-3 text-left">
                  <label for="url_exportacion_cat" class="col-form-label">Url exportación excel:</label>
               </div>
               <div class="col-sm-7">
                  <input value="{{route('exportacion.categories')}}" id="url_exportacion_cat" type="text" class="form-control-plaintext text-muted border border-light" readonly>
               </div>
               <div class="col-sm-2">
                  <button onclick="window.open('{{route('exportacion.categories')}}')" class="btn btn-sm btn-outline-success w-100">
                     Abrir <i class="fa fa-arrow-right"></i>
                  </button>
               </div>
            </div>
            <a href="{{ route('categories.create') }}" class="btn btn-sm btn-outline-success btn-size">
               Crear Categoría <i class="fa fa-plus-square"></i>
            </a>
         </div>
         <div>
            <table class="min-w-full">
            <thead class="bg-success">
               <tr>
                  <th class="mx-w-50px py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6"></th>
                  <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Imagen</th>
                  <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Nombre</th>
                  <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Slug</th>
                  <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Núm. productos</th>
                  <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Publicado</th>
                  <th scope="col" class="relative py-2 pl-3 pr-4 sm:pr-6 text-sm font-semibold text-white text-left">Modificar</th>
               </tr>
            </thead>
            <tbody id="tableBody" class="bg-white">
               @if (Count($categories) > 0)
               @foreach ($categories as $category)
                  <?php
                     $products = App\Models\Product::get();
                     $filteredProducts = $products->filter(function ($product) use ($category) {
                        if ( $product->categories_id !== "[]" and $product->categories_id !== null ){
                           if ( is_array($product->categories_id) === false ) $categoryIds = json_decode($product->categories_id);
                              else $categoryIds = $product->categories_id;
                           if ( is_array($categoryIds) ){
                              return in_array($category->id, $categoryIds);
                           }
                        }
                     });
                  ?>
                  <tr>
                     <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer">
                        <i class="fas fa-arrows-alt-v"></i>
                     </td>
                     <td class="text-indigo-600 font-medium whitespace-nowrap px-0 py-2 text-sm text-gray-900">
                        <img src="{{$rutaImagen.$category->image}}" class="img-thumbnail imcat">
                     </td>
                     <td class="w-1/4 overflow-hidden text-ellipsis whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                        <a href="#">{{$category->name}}</a>
                     </td>
                     <td class="w-1/4 overflow-hidden text-ellipsis whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$category->slug}}</td>
                     <td data-id="{{ $category->id }}" class="category cursor-pointer text-indigo-600 font-medium whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{count($filteredProducts)}}</td>
                     <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                        <label class="switch">
                           <input class="publish_cat" data-id="{{$category->id}}" data-status="{{$category->publish}}" type="checkbox" name="publish_cat" id="publish_prod" {{ $category->publish == 'true'  ? 'checked' : '' }}>
                           <span class="slider round {{ $category->publish == 'true'  ? 'bg-success':'' }}"></span>
                        </label>
                     </td>
                     <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                        <div class="flex items-center">
                           <a href="{{ route('categories.edit', $category) }}">
                              <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                 <i class="far fa-edit"></i>
                              </div>
                           </a>
                           <div>
                              @if(count($filteredProducts) == 0)
                                 <form action="{{ route('categories.destroy', $category) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <div>
                                       <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')"><i class="far fa-trash-alt"></i></button>
                                    </div>
                                 </form>
                              @endif
                           </div>
                        </div>
                     </td>
                  </tr>
               @endforeach
               @else
                  <tr>
                     <td colspan="6" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                        <span>No existen categorías con estos criterios de búsqueda.</span>
                     </td>
                  </tr>
               @endif
            </tbody>
            </table>
            <div class="mt-10">
               {{ $categories->links() }}
            </div>
         </div>
      </div>
   </div>

   <div class="modalShowProducts">
      <div class="modalShowProducts__container">
         <div class="modalShowProducts__heading">
            <div class="modalShowProducts__heading--title">
               <h2>Productos De La Categoria: <span class="marcaName"></span> </h2>
            </div>
            <div class="modalShowProducts__heading--countProducts">
               <p>Total: <span class="counterProducts">0</span> producto(s)</p>
            </div>
            <div class="modalShowProducts__heading--close">X</div>
         </div>
         <div class="modalShowProducts__heading--products">
         <table id="productos-table">
            <thead>
               <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>SKU</th>
                  <th>Ver Producto</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
         </div>
      </div>
   </div>
</div>
<style>

   .imcat{
      width: 25%;
   }

   .modalShowProducts {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background-color: #00000023;
      opacity: 0;
      visibility: hidden;
      transition: .3s ease-in-out;
   }

   .modalShowProducts__container {
      width: 80%;
      max-height: 60vh;
      background-color: #fff;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 5px 5px 10px #0000002e;
      box-sizing: border-box;
   }

   .modalShowProducts__heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
   }

   .modalShowProducts__heading--title h2 {
      font-size: 20px;
      font-weight: 600;
   }

   .modalShowProducts__heading--close {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
      border: 1px solid #ccc;
      color: #ccc;
      border-radius: 50%;
      cursor: pointer;
   }

   .modalShowProducts__heading--products {
      max-height: calc(60vh - 120px);
      overflow-y: auto;
      padding-right: 5px;
   }

   .modalShowProducts__heading--products::-webkit-scrollbar {
      width: 8px;
      border-radius: 10px;
   }

   .modalShowProducts__heading--products::-webkit-scrollbar-track {
      background-color: #f0f0f0;
      border-radius: 10px;
   }

   .modalShowProducts__heading--products::-webkit-scrollbar-thumb {
      background-color: #a3a3a3;
      border-radius: 10px;
   }

   .modalShowProducts__heading--products table {
      width: 100%;
      border-collapse: collapse;
      border: 0;
      position: relative;
   }

   .modalShowProducts__heading--products thead {
      position: sticky;
      top: 0;
      left: 0;
   }

   .modalShowProducts__heading--products thead th {
      background-color: #3d9266;
   }

   .modalShowProducts__heading--products thead th {
      font-size: 15px;
      font-weight: 500;
      padding: 10px;
      text-align: left;
      color: #fff;
   }

   .modalShowProducts__heading--products tbody tr {
      border-top: 1px solid #d1d1d1;
   }

   .modalShowProducts__heading--products tbody td {
      padding: 15px;
      text-align: left;
      font-size: 14px;
      font-weight: 500;
   }

   .prodModalActive {
      opacity: 1;
      visibility: initial;
      transition: .3s ease-in-out;
   }

   .marcaName {
      color: #3d9266;
   }

   .notProductsMessage {
      font-size: 16px !important;
   }

   .modalShowProducts__heading--countProducts p {
      color: #3d9266;
      font-size: 15px;
      font-weight: 500;
   }

</style>
<script>

   $(document).ready(function(){
      $('.publish_cat').on('change', function() {
         var productId = $(this).data('id');
         var status = $(this).prop('checked') ? "true" : 0;
         $.ajax({
         url: '/categories/' + productId + '/status',
         method: 'POST',
         data: {
            _token: '{{ csrf_token() }}',
            published: status
         },
         success: function(response) {
            console.log(response.message);
         },
         error: function(xhr) {
            console.log(xhr.responseText);
         }
         });
      });
   });

</script>
<script>

   document.querySelector(".modalShowProducts__heading--close").addEventListener("click", () => {
      document.querySelector(".modalShowProducts").classList.remove("prodModalActive")
   })

   var categories = document.querySelectorAll('.category');
   var table = document.getElementById('productos-table');

   categories.forEach(function(categoria) 
   {
      categoria.addEventListener('click', function() {
         var id = categoria.dataset.id;
         document.querySelector(".modalShowProducts").classList.add("prodModalActive");
         document.querySelector(".marcaName").innerHTML = categoria.parentElement.children[1].children[0].innerHTML;

         fetch('/obtener_producto_categoria/' + id)
         .then(responseTag => responseTag.json())
         .then(dataTag => {
            document.querySelector(".counterProducts").innerHTML = dataTag.length;

            if ( dataTag.length > 0 ){
               var tbody = table.getElementsByTagName('tbody')[0];
               tbody.innerHTML = '';

               dataTag.forEach(function( producto ){
                  var row = document.createElement('tr');
                  var idCell = document.createElement('td');
                  idCell.textContent = producto.id;
                  var nombreCell = document.createElement('td');
                  nombreCell.textContent = producto.name;
                  var skuCell = document.createElement('td');
                  skuCell.textContent = producto.sku;
                  var seeCell = document.createElement('td');
                  seeCell.classList.add("text-indigo-600");
                  seeCell.innerHTML = `<a href="/products/${producto.id}/edit?product_id=${producto.id}" target="_blank"> <i class="fa-solid fa-eye"></i> </a>`;

                  row.appendChild(idCell);
                  row.appendChild(nombreCell);
                  row.appendChild(skuCell);
                  row.appendChild(seeCell);

                  tbody.appendChild(row);
               });
            } 
            else 
            {
               var tbody = table.getElementsByTagName('tbody')[0];
               tbody.innerHTML = '';
               var row = document.createElement('tr');
               var defaultText = document.createElement('td');
               defaultText.setAttribute("colspan", "3");
               defaultText.classList.add("notProductsMessage")
               defaultText.textContent = 'Aún no hay productos pertenecientes a esta etiqueta';
               row.appendChild(defaultText);
               tbody.appendChild(row);
            }

         })
         .catch(error => {
            console.error('Error:', error);
         });
      });
   });

</script>
@endsection