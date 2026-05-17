@extends('template')

@section('content')

<div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

  <form action="{{route('tags.index')}}" method="get" class="flex items-center gap-5 w-full mt-12">

    <div class="bg-white rounded-md mb-8">

      <div class="px-6 py-4 border-b border-gray-200">
        <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
      </div>

      <div class="py-8 px-6 grid grid-cols-4 gap-10">

        <div class="mb-6 flex items-center">
          <label for="name" class="px-4 text-sm flex items-center py-1 h-35px w-150px border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Nombre</label>
          <input type="text" name="name" id="name" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
        </div>

        <div class="mb-6 flex items-center">
          <label for="slug" class="px-4 text-sm flex items-center py-1 h-35px w-150px border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Slug</label>
          <input type="text" name="slug" id="slug" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4" @if(isset($_GET['slug'])) value="{{$_GET['slug']}}" @endif>
        </div>

      </div>

      <div class="px-6 py-4 flex items-center justify-end">

        <div class="mr-6">
          <button class="px-4 py-2 bg-reloadButtonBG hover:bg-reloadButtonHoverBG duration-300 text-white text-sm rounded"><i class="fas fa-redo mr-1"></i> Reiniciar Búsqueda</button>
        </div>

        <div>
          <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 duration-300 text-white text-sm rounded"><i class="fas fa-search mr-1"></i></i> Buscar</button>
        </div>

      </div>

    </div>

  </form>
  <div class="bg-white rounded-md">
    <div class="mb-3 d-flex px-3 pt-3">
      <div class="row w-75">
        <div class="col-sm-3 text-left">
           <label for="url_exportacion_tags" class="col-form-label">Url exportación excel:</label>
        </div>
        <div class="col-sm-7">
           <input value="{{route('exportacion.tags')}}" id="url_exportacion_tags" type="text" class="form-control-plaintext text-muted border border-light" readonly>
        </div>
        <div class="col-sm-2">
           <button onclick="window.open('{{route('exportacion.tags')}}')" class="btn btn-sm btn-outline-success w-100">
              Abrir <i class="fa fa-arrow-right"></i>
           </button>
        </div>
      </div>
      <a href="{{ route('tags.create') }}" class="ml-auto">
        <button class="px-6 py-2 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
          <img class="w-16px mr-2" src="images/plus.png" alt="">
          <span>Crear Etiqueta</span>
        </button>
      </a>
    </div>
    <div class="px-4 sm:px-6 lg:px-8 pb-12">
      <div class="mt-8 flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
          <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden ring-1 ring-transparent ring-opacity-5">
              <table class="min-w-full">
                <thead class="bg-mundoVerdeGreen">
                  <tr>
                    <th class="mx-w-50px py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6"></th>
                    <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Nombre</th>
                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Slug</th>
                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Número de productos</th>
                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Publicado</th>
                    <th scope="col" class="relative py-2 pl-3 pr-4 sm:pr-6 text-sm font-semibold text-white text-left">Modificar</th>
                  </tr>
                </thead>
                <tbody id="tableBody" class="bg-white">
                  @if (Count($tags) > 0)

                  @foreach ($tags as $tag)
                  <?php
                                $label_prods = App\Models\Product::whereJsonContains('tags_id', $tag->id)->get();
                              ?>

                  <?php

                              // $cat_prods = App\Models\Product::get();
                              $products = App\Models\Product::get();

                              $filteredProducts = $products->filter(function ($product) use ($tag) {
                                  $categoryIds = json_decode($product->tags_id, true);
                                  if ($categoryIds !== null) {
                                      return in_array($tag->id, $categoryIds);
                                  }
                              });

                            ?>

                  <tr>
                    <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer"><i class="fas fa-arrows-alt-v"></i></td>
                    <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                      <a href="#">{{$tag->name}}</a>
                    </td>
                    <td class="w-1/4 whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$tag->slug}}</td>
                    <td data-id="{{ $tag->id }}" class="tag cursor-pointer text-indigo-600 font-medium whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{ count($filteredProducts) }}</td>
                    <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                      <label class="switch">
                        <input type="checkbox" onclick="return false;" name="publish_tag" id="publish_tag" {{ $tag->publish == 'true'  ? 'checked' : '' }}>
                        <span class="slider round"></span>
                      </label>
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                      <div class="flex items-center">
                        <a href="{{ route('tags.edit', $tag) }}">
                          <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                            <i class="far fa-edit"></i>
                          </div>
                        </a>
                        <div>
                          <form action="{{ route('tags.destroy', $tag) }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <div>
                              <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')"><i class="far fa-trash-alt"></i></button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </td>
                  </tr>

                  @endforeach

                  @else

                  <tr>
                    <td colspan="6" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                      <span>No existen etiquetas con estos criterios de búsqueda.</span>
                    </td>
                  </tr>

                  @endif
                  <!-- Odd row -->


                  <!-- More people... -->
                </tbody>
              </table>

              <div class="mt-10">

                {{ $tags->links() }}

              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>

<div class="modalShowProducts">
  <div class="modalShowProducts__container">
    <div class="modalShowProducts__heading">
      <div class="modalShowProducts__heading--title">
        <h2>Productos De La Etiqueta: <span class="marcaName"></span> </h2>
      </div>
      <div class="modalShowProducts__heading--countProducts">
        <p>Total: <span class="counterProducts">0</span> producto(s)</p>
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
        <tbody>
          <!-- Aquí se agregarán los productos dinámicamente -->
        </tbody>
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
  document.querySelector(".modalShowProducts__heading--close").addEventListener("click", () => {
    document.querySelector(".modalShowProducts").classList.remove("prodModalActive")
  })

  // Obtener las referencias a los elementos de categoría y tabla
  var tags = document.querySelectorAll('.tag');
  var table = document.getElementById('productos-table');

  // Agregar el evento de clic a cada categoría
  tags.forEach(function(categoria) {
    categoria.addEventListener('click', function() {
      var id = categoria.dataset.id;
      document.querySelector(".modalShowProducts").classList.add("prodModalActive");
      document.querySelector(".marcaName").innerHTML = categoria.parentElement.children[1].children[0].innerHTML;

      // Realizar la solicitud al servidor para obtener los productos por categoría
      fetch('/obtener_producto_etiqueta/' + id)
        .then(responseTag => responseTag.json())
        .then(dataTag => {

          document.querySelector(".counterProducts").innerHTML = dataTag.length;
          console.log(dataTag);
          console.log(id);

          if (dataTag.length > 0) {
            // Obtener la referencia al cuerpo de la tabla
            var tbody = table.getElementsByTagName('tbody')[0];

            // Limpiar el cuerpo de la tabla
            tbody.innerHTML = '';

            // Recorrer los productos y agregarlos a la tabla
            dataTag.forEach(function(producto) {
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
