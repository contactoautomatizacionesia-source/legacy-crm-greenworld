@extends('template')
@section('content')
<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
      <h1 class=" lead">Marcas</h1>
      <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form action="{{route('brands.index')}}" method="get" class="w-full">
         <div class="bg-white rounded w-100 mb-3 shadow-sm">
            <div class="form-row border-b border-gray-200 d-flex p-3">
               <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
               <div class="input-group input-group-sm col-md-2 ml-auto">
                  <div class="input-group-prepend">
                     <label for="show_brands_quantity" class="input-group-text">Mostrar</label>
                  </div>
                  <select name="show_brands_quantity" id="show_brands_quantity" class="custom-select">
                     <option @if(isset($_GET['show_brands_quantity'])) @if ($_GET['show_brands_quantity'] == 8) selected @endif @endif value="8">8</option>
                     <option @if(isset($_GET['show_brands_quantity'])) @if ($_GET['show_brands_quantity'] == 16) selected @endif @endif value="16">16</option>
                     <option @if(isset($_GET['show_brands_quantity'])) @if ($_GET['show_brands_quantity'] == 32) selected @endif @endif value="32">32</option>
                     <option @if(isset($_GET['show_brands_quantity'])) @if ($_GET['show_brands_quantity'] == 50) selected @endif @endif value="50">50</option>
                     <option @if(isset($_GET['show_brands_quantity'])) @if ($_GET['show_brands_quantity'] == 100) selected @endif @endif value="100">100</option>
                  </select>
               </div>
            </div>
            <div class="form-row p-3">
               <div class="input-group input-group-sm col-md-3">
                  <div class="input-group-prepend">
                     <span for="name" class="input-group-text">Nombre</span>
                  </div>
                  <input type="text" name="name" id="name" class="form-control" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
               </div>
               <div class="input-group input-group-sm col-md-3">
                  <div class="input-group-prepend">
                     <span for="name" class="input-group-text">Slug</span>
                  </div>
                  <input type="text" name="slug" id="slug" class="form-control" @if(isset($_GET['slug'])) value="{{$_GET['slug']}}" @endif>
               </div>
            </div>
            <div class="d-flex p-3">
               <button class="btn btn-sm btn-secondary btn-size mr-1">Reiniciar Búsqueda <i class="fas fa-redo mr-1"></i></button>
               <button type="submit" class="btn btn-sm btn-outline-success btn-size"><i class="fas fa-search mr-1"></i></i> Buscar</button>
            </div>
         </div>
      </form>
      <div class="bg-white rounded shadow-md pb-3">
         <div class="p-3 d-flex">
            <h3 class="lead">Listado</h3>
            <div class="row w-75 ml-auto">
               <div class="col-sm-3 text-left">
                  <label for="url_exportacion_brand" class="col-form-label">Url exportación excel:</label>
               </div>
               <div class="col-sm-7">
                  <input value="{{route('exportacion.brands')}}" id="url_exportacion_brand" type="text" class="form-control-plaintext text-muted border border-light" readonly>
               </div>
               <div class="col-sm-2">
                  <button onclick="window.open('{{route('exportacion.brands')}}')" class="btn btn-sm btn-outline-success w-100">
                     Abrir <i class="fa fa-arrow-right"></i>
                  </button>
               </div>
            </div>
            <a href="{{ route('brands.create') }}" class="btn btn-sm btn-outline-secondary btn-size ml-auto">
               Crear Marca <i class="fa fa-plus"></i>
            </a>
         </div>
         <table class="w-100">
            <thead class="bg-success text-white">
               <tr>
                  <th scope="col" class="py-2 text-center">#</th>
                  <th scope="col" class="py-2 text-left">Nombre</th>
                  <th scope="col" class="py-2 text-left">Slug</th>
                  <th scope="col" class="py-2 text-left">Grupo Logístico</th>
                  <th scope="col" class="py-2 text-center">Número de productos</th>
                  <th scope="col" class="py-2 text-center">Visible</th>
                  <th scope="col" class="py-2 text-center">Modificar</th>
               </tr>
            </thead>
            <tbody id="tableBody" class="bg-white">
               @if (count($brands) > 0)
                  @foreach ($brands as $brand)
                     <?php
                        $cat_prods = App\Models\Product::where('brand_id', $brand->id)->get();
                     ?>
                     <tr>
                        <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer">
                           <i class="fas fa-arrows-alt-v"></i>
                        </td>
                        <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                           <a href="#">{{$brand->name}}</a>
                        </td>
                        <td data-id="{{ $brand->id }}" class="brand w-1/4 whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                           {{$brand->slug}}
                        </td>
                        <td class="brand w-1/4 whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                           {{$brand->logistic_group_name}}
                        </td>
                        <td data-id="{{ $brand->id }}" class="brand cursor-pointer text-indigo-600 font-medium w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm sm:pl-6 hover:underline">
                           {{ count($cat_prods) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                           <label class="switch">
                              <input type="checkbox" data-id="{{$brand->id}}" data-status="{{$brand->publish}}" class="publish_brand" name="publish_tag" id="publish_tag" {{ intval($brand->publish) === 1  ? 'checked' : '' }}>
                              <span class="slider round"></span>
                           </label>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                           <div class="flex items-center">
                              <a href="{{ route('brands.edit', $brand) }}">
                                 <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                    <i class="far fa-edit"></i>
                                 </div>
                              </a>
                              <div>
                                 <form action="{{ route('brands.destroy', $brand->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit">
                                       <i class="far fa-trash-alt"></i>
                                    </button>
                                 </form>
                              </div>
                           </div>
                        </td>
                     </tr>
                  @endforeach
               @else
                  <tr>
                     <td colspan="5" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                        <span>No existen marcas con estos criterios de búsqueda.</span>
                     </td>
                  </tr>
               @endif
            </tbody>
         </table>
         <div class="mt-3">{{ $brands->appends(request()->query())->links() }}</div>
      </div>
   </div>
</div>
<div class="modalShowProducts">
   <div class="modalShowProducts__container">
      <div class="modalShowProducts__heading">
         <div class="modalShowProducts__heading--title">
            <h2>Productos De La Marca: <span class="marcaName"></span> </h2>
         </div>
         <div class="modalShowProducts__heading--countProducts">
            <p>Total: <span class="counterProducts"></span> producto(s)</p>
         </div>
         <div class="modalShowProducts__heading--close">
            X
         </div>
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
<style>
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
   $(document).ready(function() {
      $('.publish_brand').on('change', function(){
         var productId = $(this).data('id');
         var status = $(this).prop('checked') ? 1 : 0;

         $.ajax({
            url: '/brands/' + productId + '/status',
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
   document.querySelector(".modalShowProducts__heading--close").addEventListener("click", ()=>{
      document.querySelector(".modalShowProducts").classList.remove("prodModalActive")
   })

   // Obtener las referencias a los elementos de categoría y tabla
   var brands = document.querySelectorAll('.brand');
   var table = document.getElementById('productos-table');

   // Agregar el evento de clic a cada categoría
   brands.forEach(function(categoria){
      categoria.addEventListener('click', function(){
         var categoriaId = categoria.dataset.id;
         document.querySelector(".modalShowProducts").classList.add("prodModalActive");
         document.querySelector(".marcaName").innerHTML = categoria.parentElement.children[1].children[0].innerHTML;

      // Realizar la solicitud al servidor para obtener los productos por categoría
      fetch('/obtener_producto_brand/' + categoriaId)
         .then(response => response.json())
         .then(data => {
            document.querySelector(".counterProducts").innerHTML = data.length;

            if (data.length > 0) {
               // Obtener la referencia al cuerpo de la tabla
               var tbody = table.getElementsByTagName('tbody')[0];

               // Limpiar el cuerpo de la tabla
               tbody.innerHTML = '';

               // Recorrer los productos y agregarlos a la tabla
               data.forEach(function(producto){
                  // Crear una nueva fila
                  var row = document.createElement('tr');

                  // Crear celdas para cada propiedad del producto
                  var idCell = document.createElement('td');
                  idCell.textContent = producto.id;

                  var nombreCell = document.createElement('td');
                  nombreCell.textContent = producto.name;

                  var skuCell = document.createElement('td');
                  skuCell.textContent = producto.sku;

                  var seeCell = document.createElement('td');
                  seeCell.classList.add("text-indigo-600");
                  seeCell.innerHTML = `<a href="/products/${producto.id}/edit?product_id=${producto.id}" target="_blank"> <i class="fa-solid fa-eye"></i> </a>`;

                  // Agregar las celdas a la fila
                  row.appendChild(idCell);
                  row.appendChild(nombreCell);
                  row.appendChild(skuCell);
                  row.appendChild(seeCell);

                  // Agregar la fila al cuerpo de la tabla
                  tbody.appendChild(row);
               });
            } else {
               // Obtener la referencia al cuerpo de la tabla
               var tbody = table.getElementsByTagName('tbody')[0];

               // Limpiar el cuerpo de la tabla
               tbody.innerHTML = '';
               var row = document.createElement('tr');
               var defaultText = document.createElement('td');
               defaultText.setAttribute("colspan", "3");
               defaultText.classList.add("notProductsMessage")
               defaultText.textContent = 'Aún no hay productos pertenecientes a esta Marca';
               row.appendChild(defaultText);
               tbody.appendChild(row);
            }
         }).catch(error => {
            console.error('Error:', error);
         });
      });
   });
</script>
@endsection
