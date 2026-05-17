@extends('template')
@section('content')
<script src="https://code.jquery.com/jquery-3.6.4.min.js" integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
<div class="mt-6 text-sm text-muted">
   <div class="max-w-screen-2xl pt-2 mx-auto px-4 sm:px-6 lg:px-8">
      <div class="rounded p-3 text-white bg-mundoVerdeGreen shadow mb-3 d-flex">
         <h3 class="lead">Catalogo de productos</h3>
         <a href="{{route('products.create')}}" class="btn btn-sm btn-outline-light btn-size mr-2 ml-auto">
            Agregar Producto <i class="fa fa-plus ml-1"></i>
         </a>
         <a href="{{route('products.index')}}" class="btn btn-outline-light btn-sm btn-size">
            Volver al listado <i class="fa fa-arrow-circle-left"></i>
         </a>
      </div>
      <form action="{{route('products.index')}}" method="get" class="mb-3">
         @livewire('filter-products-component')
      </form>
      <div class="bg-white rounded shadow px-0 pt-0 pb-3">
         <div class="d-flex w-100 pt-3 px-3 mb-1">
            <label class="mr-2 w-25 mt-1 text-right col-sm-2">Exportación excel:</label>
            <input value="{{route('exportacion.products')}}" id="url_exportacion_products" type="text" class="form-control form-control-sm text-muted mr-2 col-sm-5" readonly>
            <button type="button" onclick="window.open('{{route('exportacion.products')}}')" class="btn btn-sm btn-outline-secondary btn-size">
               Abrir <i class="fa fa-arrow-right"></i>
            </button>
            <select name="show_products_quantity" id="show_products_quantity" class="form-control form-control-sm col-md-2 ml-auto">
               <option @if(isset($show_products_quantity)) @if ($show_products_quantity==24) selected @endif @endif value="24">Mostrar 24</option>
               <option @if(isset($show_products_quantity)) @if ($show_products_quantity==48) selected @endif @endif value="48">Mostrar 48</option>
               <option @if(isset($show_products_quantity)) @if ($show_products_quantity==96) selected @endif @endif value="96">Mostrar 96</option>
            </select>
         </div>
         <table class="table table-striped">
            <thead class="bg-mundoVerdeGreen text-white">
               <tr class="pb-4 text-sm">
                  <th scope="col" class="py-2 pr-1 text-center pb-8">Imagen</th>
                  <th scope="col" class="py-2 pr-1 text-left pb-8">Tipo</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8">SKU</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8">Proveedor</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8">Nombre</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8">Publicado</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8 whitespace-nowrap">Precios<br>Estado</th>
                  <th scope="col" class="px-1 py-2 text-left pb-8">Completado</th>
                  <th scope="col" class="px-1 py-2 text-center pb-8">Modificar</th>
               </tr>
            </thead>
            <tbody class="bg-white text-sm text-muted">
               @if (count($products) > 0)
                  @foreach ($products as $product)
                     @php
                        $porcentaje = $productController->calculateCompletionPercentage($product);
                     @endphp
                     <tr>
                        <td>
                           <div class="flex items-center">
                              <div class="h-10 w-10 flex-shrink-0">
                                 <?php $prod_images = explode(',', $product->images); ?>
                                 <img class="h-10 w-10 rounded-full" src="{{env('URL_CRM').$prod_images[0]}}" alt="{{$product->sku}}">
                              </div>
                           </div>
                        </td>
                        <td>
                           <div>
                              @if ($product->product_type == 'simple')
                                 <div><i class="fa fa-cube"></i></div>
                              @else
                                 <div><i class="fa fa-cubes"></i></div>
                              @endif
                           </div>
                        </td>
                        <td>{{ $product->sku }}</td>
                        <td>
                           <span class="truncate bg-gray-100">
                              @if ($product->supplier_id)
                                 {{App\Models\Supplier::where('id', $product->supplier_id)->first()->name}}
                              @endif
                           </span>
                        </td>
                        <td>{{$product->name}}</td>
                        <td>
                           <div class="flex items-center justify-center pt-2">
                              <label class="switch">
                                 <input class="publish_prod" data-id="{{$product->id}}" data-status="{{$product->publish}}" type="checkbox" name="publish_prod" id="publish_prod" {{ $product->publish == 1  ? 'checked' : '' }}>
                                 <span class="slider round"></span>
                              </label>
                           </div>
                        </td>
                        <td>
                           <?php $inventoryProd = App\Models\Inventory::where("sku", $product->sku)->first(); ?>
                           @if ($inventoryProd->problem_price == 1)
                              <div class="w-[25px] h-[25px] flex items-center justify-center rounded-full bg-red-500 text-white mx-auto">
                                 <i class="fa fa-xmark"></i>
                              </div>
                           @else
                              <div class="w-[25px] h-[25px] flex items-center justify-center rounded-full bg-mundoVerdeGreen text-white mx-auto">
                                 <i class="fa fa-check"></i>
                              </div>
                           @endif
                        </td>
                        <td>
                           @if ($porcentaje == 100)
                              <div class="py-1 px-4 bg-mundoVerdeGreen max-w-fit rounded-full">
                                 <span class="text-white">
                                    <i class="fa fa-check"></i>
                                 </span>
                              </div>
                           @else
                              <div class="py-1 px-2 bg-red-500 max-w-fit rounded-full">
                                 <span class="text-white">
                                    {{ number_format($porcentaje, 2) ?? '' }}%
                                 </span>
                              </div>
                           @endif
                        </td>
                        <td>
                           <div class="flex items-center">
                              <a href="{{env('URL_STORE')}}/details/{{Str::slug($product->id)}}?despublic=1" target="_blank">
                                 <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-1 hover:bg-indigo-600 hover:text-white duration-300">
                                    <i class="fa fa-eye"></i>
                                 </div>
                              </a>
                              <a href="/products/{{$product->id}}/edit" class="editProductLink">
                                 <button type="submit" class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-1 hover:bg-indigo-600 hover:text-white duration-300">
                                    <i class="far fa-edit"></i>
                                 </button>
                              </a>
                              <div>
                                 <form action="/products/{{$product->id}}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('¿Seguro que desea eliminar el producto?')" class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit">
                                       <i class="far fa-trash-alt"></i>
                                    </button>
                                 </form>
                              </div>
                           </div>
                        </td>
                     </tr>
                  @endforeach
               @else
                  <tr class="border-b-8 border-white">
                     <td colspan=9 style="text-align: center;">No se encontraron productos con el filtro de busqueda</td>
                  </tr>
               @endif
            </tbody>
         </table>
         {{ $products->links() }}
      </div>
      <script>
         document.querySelectorAll(".editProductLink").forEach((link) => {
            link.addEventListener("click", () => {
               let currentURL = window.location.href;
               localStorage.setItem('lastVisitedURL', currentURL);
            })
         })

         $(document).ready(function() {
            var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

            $('.publish_prod').on('change', function() {
               var productId = $(this).data('id');
               var status = $(this).prop('checked') ? 1 : 0;
               $.ajax({
                  url: '/update_status',
                  method: 'POST',
                  data: { _token: '{{ csrf_token() }}', product: productId, published: status, ajax: true },
                  beforeSend: function() {
                     loadingModal.show();
                  },
                  success: function(response) {
                     console.log(response.message);
                  },
                  complete: function() {
                     loadingModal.hide();
                  },
                  error: function(xhr) {
                     console.log(xhr.responseText);
                  }
               });
            });
         });
      </script>
   </div>
</div>
@endsection