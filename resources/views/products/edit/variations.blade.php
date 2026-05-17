<div class="mt-3 mb-3 px-3 d-flex">
   <h5 class="lead">Variaciones del Producto</h5>
   <button type="button" class="btn btn-sm btn-outline-success btn-size ml-auto" data-toggle="modal" data-target="#addVariationModal">
      Agregar Variacion <i class="fa fa-plus"></i> 
   </button>
</div>
@foreach ($variations as $key => $variation)
   @php
      $inventory = App\Models\Inventory::where('id', $variation->inventory_id)->first();
      $additional = App\Models\AdditionalField::where('id', $variation->additional_id)->first();
      if($variation->position===0) $position= $key+1; else $position= $variation->position;
   @endphp
   <input type="hidden" name="variation_ids[]" value="{{ $variation->id }}" />
   <input type="hidden" value="" name="name_variation_{{ $key }}" id="name_variation" class="border border-gray-300 w-full py-1 px-3 mt-1 rounded">
      {{-- <button id="up-position" type="button" class="btn btn-light shadow me-1 text-muted" data-id="{{$variation->id}}" data-position="{{$position}}" data-position-new="{{$position-1}}">
         <i class="fa fa-long-arrow-up"></i>
      </button>
      <button id="down-position" type="button" class="btn btn-light shadow me-1 text-muted" data-id="{{$variation->id}}" data-position="{{$position}}" data-position-new="{{$position+1}}">
         <i class="fa fa-long-arrow-down"></i>
      </button> --}}
      <button type="button" id="accordion_variation_{{ $key }}" class="accordion_variation flex items-center justify-between w-full p-3 bg-light rounded shadow">
         <div class="flex items-center gap-4">
            <div id="up-position" data-id="{{ $variation->id }}" data-position="{{$position}}" data-position-new="{{$position-1}}"
               class="w-35px h-35px cursor-pointer border text-gray-500 flex items-center text-sm justify-center hover:bg-grey-600 hover:text-white duration-300">
               <i class="fa fa-long-arrow-up"></i>
            </div>
         </div>
         <div class="flex items-center gap-4">
            <div id="down-position" data-id="{{ $variation->id }}" data-position="{{$position}}" data-position-new="{{$position+1}}"
               class="w-35px h-35px cursor-pointer border text-gray-500 flex items-center text-sm justify-center hover:bg-grey-600 hover:text-white duration-300">
               <i class="fa fa-long-arrow-down"></i>
            </div>
         </div>
         <div class="me-3 ms-5">
            <span class="text-muted lead">
               <strong class="text-muted lead">{{$variation->position}}.</strong>
            </span>
         </div>
         <div class="w-full">
            <div class="flex items-center justify-between">
               <div>
                  <span class="text-muted lead">
                     <strong>{{$variation->name}}</strong>
                  </span>
               </div>
            </div>
         </div>
         <div class="mr-12 whitespace-nowrap">
            <label class="switch">
               <input class="publish_var" data-product="{{$product->id}}" data-id="{{$variation->id}}" data-status="{{$variation->publish}}" type="checkbox" id="publish_var" {{ $variation->publish == 1  ? 'checked' : '' }}>
               <span class="slider round"></span>
            </label>
         </div>
         <div class="mr-12 whitespace-nowrap lead">
            @if ($additional['stock_local'] > 0 || $additional['supplier_stock'] > 0)
               <div class="badge badge-warning text-wrap" style="width: 6rem;">En Stock</div>
            @else
               <div class="badge badge-danger text-wrap" style="width: 6rem;">Agotado</div>
            @endif
         </div>
         <div class="mr-12 whitespace-nowrap">
            <ul class="list-unstyled">
               <li class="text-left">Stock proveedor: <span class="text-sm text-mundoVerdeGreen text-primary">{{ $additional->supplier_stock }}</span></li>
               <li class="text-left">Stock local: <span class="text-sm text-mundoVerdeGreen text-primary">{{ $additional->stock_local ?? '0' }}</span></li>
            </ul>
         </div>
         <div class="mr-12 whitespace-nowrap lead">
            <span class="text-md text-mundoVerdeGreen">Ref: {{ $additional->reference }}</span>
         </div>
         <div class="flex items-center gap-4">
            <div id="delete-variation" data-id="{{ $variation->id }}"
               class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300">
               <i class="far fa-trash-alt"></i>
            </div>
            <img class="w-15px duration-300" src="/images/down-chevron.png" alt="">
         </div>
      </button>
   <div class="panelVariations Content__addVariation--container grid grid-cols-5 gap-10 mb-3 px-3 bg-white rounded shadow">
      <div class="Content__addVariation--navs col-span-1">
         <div class="Content__addVariation--navs-nav mb-5">
            <button type="button" variationNavFor="productDescription-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Descripcion</button>
         </div>
         <div class="Content__addVariation--navs-nav mb-5">
            <button type="button" variationNavFor="preciosVariation-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Precios</button>
         </div>
         <div class="Content__addVariation--navs-nav mb-5">
            <button type="button" variationNavFor="inventarioVariation-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Inventario</button>
         </div>
         <div class="Content__addVariation--navs-nav mb-5">
            <button type="button" variationNavFor="productImages-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Imagenes</button>
         </div>
         <div class="Content__addVariation--navs-nav mb-5">
            <button type="button" variationNavFor="intDataVariation-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Datos Int.</button>
         </div>
         <div class="Content__addVariation--navs-nav">
            <button type="button" variationNavFor="settingsVariations-{{ $key }}"
               class="btn btn-sm btn-outline-secondary text-sm mr-2 w-100">Ajustes</button>
         </div>
      </div>
      <?php
         $internalVariations = [];
         
         if (!empty($variation->internal_data)) {
            $decodedData = json_decode($variation->internal_data);
            if (is_array($decodedData) && count($decodedData) > 0) {
               $internalVariations = $decodedData[0]->internal_data;
            }
         }
      ?>
      <div class="Content__addVariation--bodies col-span-4">
         <div class="Content__addVariation--bodies-body generalVariation-{{ $key }} variationBodyActive">
            <div class="addVariation__bodies--body-inputContainer w-full grid grid-cols-1">
               <div class="addVariation__bodies--body-input"></div>
            </div>
         </div>
         <div class="Content__addVariation--bodies-body productDescription-{{ $key }}">
            <div class="bodyContainer__productData--item flex flex-col">
               <input value="{{ $variation->name }}" type="text" name="variation_product_name[]" id="variation_product_name" class="border-none px-2 py-1 text-md text-mundoVerdeGreen bg-transparent font-medium"
                  placeholder="Ingrese el nombre para el producto">
            </div>
            <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
               <textarea name="short_description_variation[]" id="short_description_variation" rows="2" class="border-x-0 border-y my-6 border-gray-300 bg-transparent p-3 py-4 overflow-auto text-md leading-5 h-170px"
                  placeholder="Descripción corta">{{ old('short_description_variation', $variation->short_description) }}</textarea>
            </div>
         </div>

         <div class="Content__addVariation--bodies-body preciosVariation-{{ $key }}">
            <small class="form-text text-muted"><strong>España</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_cost_price[]" id="cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_precio_de_costo_oferta[]" id="precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_regular_price[]" id="regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->regular_price }}">
               </div>
               <div
                  class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_sale_price[]" id="sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="cost_price" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_gestion_cost[]" id="gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_transport_price[]" id="transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Francia</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_francia_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_francia_cost_price[]" id="variation_francia_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_francia_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_francia_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_francia_precio_de_costo_oferta[]" id="variation_francia_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_francia_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_francia_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_francia_regular_price[]" id="_francia_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_francia_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_francia_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_francia_sale_price[]" id="_francia_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_francia_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_francia_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_francia_gestion_cost[]" id="variation_francia_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_francia_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_francia_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_francia_transport_price[]" id="variation_francia_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_francia_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Portugal</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_portugal_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_portugal_cost_price[]" id="variation_portugal_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_portugal_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_portugal_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_portugal_precio_de_costo_oferta[]" id="variation_portugal_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_portugal_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_portugal_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_portugal_regular_price[]" id="_portugal_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_portugal_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_portugal_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_portugal_sale_price[]" id="_portugal_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_portugal_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_portugal_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_portugal_gestion_cost[]" id="variation_portugal_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_portugal_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_portugal_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_portugal_transport_price[]" id="variation_portugal_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_portugal_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Belgica</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_belgica_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_belgica_cost_price[]" id="variation_belgica_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_belgica_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_belgica_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_belgica_precio_de_costo_oferta[]" id="variation_belgica_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_belgica_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_belgica_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_belgica_regular_price[]" id="_belgica_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_belgica_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_belgica_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_belgica_sale_price[]" id="_belgica_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_belgica_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_belgica_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_belgica_gestion_cost[]" id="variation_belgica_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_belgica_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_belgica_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_belgica_transport_price[]" id="variation_belgica_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_belgica_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Dinamarca</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_dinamarca_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_dinamarca_cost_price[]" id="variation_dinamarca_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_dinamarca_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_dinamarca_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_dinamarca_precio_de_costo_oferta[]" id="variation_dinamarca_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_dinamarca_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_dinamarca_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_dinamarca_regular_price[]" id="_dinamarca_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_dinamarca_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_dinamarca_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_dinamarca_sale_price[]" id="_dinamarca_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_dinamarca_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_dinamarca_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_dinamarca_gestion_cost[]" id="variation_dinamarca_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_dinamarca_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_dinamarca_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_dinamarca_transport_price[]" id="variation_dinamarca_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_dinamarca_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Irlanda</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_irlanda_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_irlanda_cost_price[]" id="variation_irlanda_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_irlanda_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_irlanda_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_irlanda_precio_de_costo_oferta[]" id="variation_irlanda_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_irlanda_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_irlanda_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_irlanda_regular_price[]" id="_irlanda_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_irlanda_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_irlanda_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_irlanda_sale_price[]" id="_irlanda_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_irlanda_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_irlanda_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_irlanda_gestion_cost[]" id="variation_irlanda_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_irlanda_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_irlanda_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_irlanda_transport_price[]" id="variation_irlanda_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_irlanda_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Alemania</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_alemania_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_alemania_cost_price[]" id="variation_alemania_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_alemania_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_alemania_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_alemania_precio_de_costo_oferta[]" id="variation_alemania_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_alemania_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_alemania_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_alemania_regular_price[]" id="_alemania_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_alemania_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_alemania_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_alemania_sale_price[]" id="_alemania_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_alemania_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_alemania_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_alemania_gestion_cost[]" id="variation_alemania_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_alemania_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_alemania_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_alemania_transport_price[]" id="variation_alemania_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_alemania_precio_de_transporte }}">
               </div>
            </div>

            <small class="form-text text-muted"><strong>Italia</strong></small>
            <hr class="mb-2">
            <div class="grid grid-cols-6 gap-3">
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_italia_cost_price" class="mb-1 text-md">Precio Coste</label>
                  <input type="text" name="variation_italia_cost_price[]" id="variation_italia_cost_price" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_italia_precio_de_costo }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4 p-0">
                  <label for="variation_italia_precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                  <input type="text" name="variation_italia_precio_de_costo_oferta[]" id="variation_italia_precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" 
                        value="{{ $inventory->_italia_precio_de_costo_oferta }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="_italia_regular_price" class="mb-1 text-md">Precio</label>
                  <input type="text" name="variation_italia_regular_price[]" id="_italia_regular_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_italia_regular_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="_italia_sale_price" class="mb-1 text-md">Precio Oferta</label>
                  <input type="text" name="variation_italia_sale_price[]" id="_italia_sale_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_italia_sale_price }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                  <label for="variation_italia_gestion_cost" class="mb-1 text-md">Gastos Gestion</label>
                  <input type="text" name="variation_italia_gestion_cost[]" id="variation_italia_gestion_cost" class="border border-gray-300 py-1 px-3"
                     value="{{ $inventory->_italia_gastos_de_gestion }}">
               </div>
               <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                  <label for="variation_italia_transport_price" class="mb-1 text-md">Precio Transporte</label>
                  <input type="text" name="variation_italia_transport_price[]" id="variation_italia_transport_price" class="border border-gray-300 py-1 px-3"
                        value="{{ $inventory->_italia_precio_de_transporte }}">
               </div>
            </div>
         </div>
            <div class="Content__addVariation--bodies-body inventarioVariation-{{ $key }}">
               <div class="grid grid-cols-2 gap-6 gap-x-2 pb-8">
                  <?php
                     $decodedDimensionsVar = null;
                     $dimensionsVar = $variation->dimensions;
                     if ($decodedVar = json_decode($dimensionsVar)) 
                     {
                        if (is_array($decodedVar)) 
                        {
                           $decodedDimensionsVar = $decodedVar[0];
                        }
                     }
                  ?>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full mb-3">
                     <div class="mb-2">
                        <label for="variation_sku" class="mb-1 text-md mr-8">SKU</label>
                     </div>
                     <div class="flex items-center w-full">
                        <input type="text" name="variation_sku[]" id="variation_sku"
                           class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md"
                           value="{{ $additional->sku }}">
                     </div>
                  </div>
                  <div class="text-sm">
                     <label for="variation_weight" class="mb-1 text-md mr-8 mb-2">Peso</label>
                     <div class="input-group mb-3">
                        <input type="number" name="variation_weight[]" id="variation_weight" class="form-control" value="{{$variation->weight}}" step="0.01">
                        <div class="input-group-append"><span class="input-group-text">Kg</span></div>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                     <label for="variation_length" class="mb-1 text-md">Longitud</label>
                     <input type="text" name="variation_length[]" id="variation_length"
                           class="border border-labelFilterBorder w-full py-1 px-3"
                           value="{{ isset($decodedDimensionsVar->longitud) ? $decodedDimensionsVar->longitud : '' }}">
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                     <label for="variation_width" class="mb-1 text-md">Anchura</label>
                     <input type="text" name="variation_width[]" id="variation_width"
                           class="border border-labelFilterBorder w-full py-1 px-3"
                           value="{{ isset($decodedDimensionsVar->altura) ? $decodedDimensionsVar->altura : '' }}">
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                     <label for="variation_height" class="mb-1 text-md">Altura</label>
                     <input type="text" name="variation_height[]" id="variation_height"
                           class="border border-labelFilterBorder w-full py-1 px-3"
                           value="{{ isset($decodedDimensionsVar->anchura) ? $decodedDimensionsVar->anchura : '' }}">
                  </div>
                  <div class="text-sm">
                     <label for="variation_volumen" class="mb-1 text-md mr-8 mb-2">Volumen</label>
                     <div class="input-group mb-3">
                        <input type="number" name="variation_volumen[]" id="variation_volumen" class="form-control" value="{{ $additional->volumen }}">
                        <div class="input-group-prepend"><span class="input-group-text">m³</span></div>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2 w-full">
                           <label for="variation_barcode" class="mb-1 text-md mr-8">Código de barra</label>
                     </div>
                     <div class="w-full">
                        <input type="text" name="variation_barcode[]" id="variation_barcode"
                           class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md"
                           value="{{ $additional->barcode }}">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_reference" class="mb-1 text-md mr-8">Referencia</label>
                     </div>
                     <div class="flex items-center w-full">
                        <input type="text" name="variation_reference[]"
                           id="variation_reference"
                           class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md"
                           value="{{ $additional->reference }}">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_supplier_units" class="mb-1 text-md mr-8">Unidades de compra proveedor</label>
                     </div>
                     <div class="w-full">
                           <input type="number" name="variation_supplier_units[]" id="variation_supplier_units"
                              class="border border-labelFilterBorder w-full py-1 px-3"
                              value="{{ $additional->supplier_purchase_units }}">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4 mb-6">
                     <label for="variation_shipping_class" class="mb-1 text-md">Clase de envio</label>
                     <input type="text" name="variation_shipping_class[]" id="variation_shipping_class"
                           class="border border-gray-300 py-1 px-3"
                           value="{{ $variation->shipping_class }}">
                  </div>
               </div>

               <div class="grid grid-cols-2 gap-6 gap-x-2 pb-8">
                  <div class="bodyContainer__productData--table-inputs-input flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2 w-full">
                        <label for="variation_management_type" class="mb-1 text-md mr-8">Tipo de gestión del stock</label>
                     </div>
                     <div class="w-full">
                        <select name="variation_management_type[]" id="variation_management_type" class="border border-gray-300 w-full py-1 px-3">
                           <option value="1" {{ $additional->type_management_stock == '1' ? 'selected' : '' }}>Gestión por defecto de la empresa</option>
                           <option value="2" {{ $additional->type_management_stock == '2' ? 'selected' : '' }}>No usar gestión de stock</option>
                           <option value="3" {{ $additional->type_management_stock == '3' ? 'selected' : '' }}>No vender si no hay stock (Propio o del proveedor)</option>
                           <option value="4" {{ $additional->type_management_stock == '4' ? 'selected' : '' }}>No vender si no hay stock (Propio)</option>
                           <option value="5" {{ $additional->type_management_stock == '5' ? 'selected' : '' }}>El pedido se puede atrasar</option>
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_days_without_stock" class="mb-1 text-md mr-8">Plazo de entrega sin stock</label>
                     </div>
                     <div class="flex items-center w-full">
                           <input type="number" name="variation_days_without_stock[]" id="variation_days_without_stock"
                              class="border border-labelFilterBorder w-full py-1 px-3"
                              value="{{ $additional->supplier_purchase_units }}">
                           <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Días</span>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="stackabble_product" class="mb-1 text-md mr-8">Es un producto apilable</label>
                     </div>
                     <div>
                           <label class="switch">
                              <input type="checkbox">
                              <span class="slider round"></span>
                           </label>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="shop_pickup" class="mb-1 text-md">Se permite recogida en tienda</label>
                     </div>
                     <div>
                           <label class="switch">
                              <input type="checkbox">
                              <span class="slider round"></span>
                           </label>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_supplier_stock" class="mb-1 text-md">Stock del Proveedor</label>
                     </div>
                     <div class="w-full">
                           <input value="{{ $additional->supplier_stock }}" type="number"
                              name="variation_supplier_stock[]"
                              id="variation_supplier_stock"
                              class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_ubication" class="mb-1 text-md">Ubicación</label>
                     </div>
                     <div class="w-full">
                           <input type="text" name="variation_ubication[]" id="variation_ubication"
                              class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_internal_id" class="mb-1 text-md mr-8">ID Interno</label>
                     </div>
                     <div class="w-full">
                           <input type="number" name="variation_internal_id[]" id="variation_internal_id"
                              class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                        <label for="variation_stock_local" class="mb-1 text-md">Stock en Tienda</label>
                     </div>
                     <div class="w-full">
                        <input value="{{ $additional->stock_local }}" type="number" name="variation_stock_local[]" id="variation_stock_local"
                           class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_proxima_entrada_de_stock" class="mb-1 text-md mr-8">Próxima entrada stock</label>
                     </div>
                     <div class="flex items-center w-full">
                           <input type="number" name="variation_proxima_entrada_de_stock[]" id="variation_proxima_entrada_de_stock"
                              class="border border-labelFilterBorder w-full py-1 px-3"
                              value="{{ $additional->prox_stock }}">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                     <div class="mb-2">
                           <label for="variation_date_next_stock" class="mb-1 text-md mr-8">Fecha próxima entrada stock</label>
                     </div>
                     <div class="flex items-center w-full">
                           <input type="number" name="variation_date_next_stock[]" id="variation_date_next_stock"
                              class="border border-labelFilterBorder w-full py-1 px-3"
                              value="{{ $additional->date_prox_stock }}">
                     </div>
                  </div>
               </div>

            </div>
            <div class="Content__addVariation--bodies-body productImages-{{ $key }}">
               {{-- Imagenes cargadas, vinculadas y guardadas. --}}
               <div class="row mb-3">
                  <div class="col-12">
                     <h5 class="lead">Imagenes guardadas:</h5>
                  </div>
               </div>
               <div class="galeria-imagenes-variaciones">
                  @if ($variation->images)
                     <?php $var_images = explode(',', $variation->images); ?>
                     @foreach ($var_images as $keyVar => $image)
                        <div id="img-{{ $keyVar }}" class="relative">
                           <img src="{{ $image }}" alt="">
                           <button onclick="eliminarImagenVariation({{ $keyVar }}, {{ $variation->id }})"
                              class="absolute z-10 top-10px right-[5px] w-[20px] h-[20px] text-sm flex items-center font-bold justify-center bg-transparent border border-gray-600 text-gray-600 rounded-full"
                              type="button">X</button>
                        </div>
                     @endforeach
                  @endif
               </div>
               {{-- Imagenes detectadas --}}
               <div class="row mb-3 mt-3">
                  <div class="col-12">
                     <h5 class="lead">Imagenes detectadas:</h5>
                  </div>
               </div>
               <div class="row mb-3">
                  <div class="col-12">
                     @php
                        $var_images = explode(',', $variation->images);
                     @endphp
                     @foreach ($library_images_var as $image_var)
                        @php
                           $contain = false;
                           foreach($var_images as $var_image) {
                              if(str_contains($var_image, $image_var->getRelativePathName())){
                                 $contain = true;
                              }else{
                                 if(!str_contains($image_var->getRelativePathName(), $variation->sku)) $contain = true;
                              }
                           }
                        @endphp
                        @if(!$contain)
                           <div class="card col-4 px-0">
                              <ul class="list-unstyled">
                                 <li>{{explode('.', $image_var->getRelativePathName())[0]}}</li>
                                 <li>.{{explode('.', $image_var->getRelativePathName())[1]}}</li>
                              </ul>
                              <div class="card-body p-1">
                                 <div class="row p-0">
                                    <div class="col-sm-12">
                                       <img src="{{env('URL_CRM')}}/library-images/{{$image_var->getRelativePathname()}}" alt="{{$variation->sku}}">
                                    </div>
                                 </div>
                              </div>
                              <div class="card-footer text-muted py-0 px-0 d-flex">
                                 <button onclick="vincularImagenVar({{$variation->id}}, '{{$image_var->getRelativePathname()}}')" class="btn btn-sm btn-outline-success ml-auto" type="button">
                                    Vincular
                                 </button>
                              </div>
                           </div>
                        @endif
                     @endforeach
                  </div>
               </div>
               {{-- Dropzone para la carga manual --}}
               <div class="max-w-screen-2xl w-full mx-auto">
                  <div class="row max-w-full"></div>
                  <form method="post" action="{{ route('variation.images') }}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone_{{ $key + 1 }}">
                     <input type="hidden" name="product_id" value="{{ $product->id }}">
                     <input type="hidden" name="variation_id" value="{{ $variation->id }}">
                     @csrf
                  </form>
               </div>
               <script type="text/javascript">
                  Dropzone.options.dropzone_{{ $key + 1 }} = {
                     maxFilesize: 12,
                     resizeQuality: 1.0,
                     acceptedFiles: ".jpeg,.jpg,.png,.gif,.webp,.pdf",
                     addRemoveLinks: true,
                     timeout: 60000,
                     removedfile: function(file) {
                        var name = file.upload.filename;
                        $.ajax({
                           headers: {
                              'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                           },
                           type: 'DELETE',
                           url: '{{ url('library/destroy') }}',
                           data: {
                              filename: name
                           },
                           success: function(data) {
                              console.log("File has been successfully removed!!");
                           },
                           error: function(e) {
                              console.log(e);
                           }
                        });
                        var fileRef;
                        
                        return (fileRef = file.previewElement) != null ? fileRef.parentNode.removeChild(file.previewElement) : void 0;
                     },
                     success: function(file, response) {
                           console.log(response);
                     },
                     error: function(file, response) {
                           return false;
                     }
                  };
               </script>
            </div>
            <div class="Content__addVariation--bodies-body intDataVariation-{{ $key }}">
               <div class="p-3 border-b border-gray-300 mb-3 flex items-center justify-between">
                  <h4 class="text-xl font-normal">Datos Internos</h4>
                  <button onclick="newFieldInternalDataVariation({{ $variation->id }})" variation_id="{{ $variation->id }}" 
                     class="newFieldInternalData_variation_{{ $variation->id }} rounded bg-gray-800 text-white text-md font-medium max-w-xs w-full py-2"
                     type="button">Agregar Campo
                  </button>
               </div>
               <div class="internalData__fieldsContainer-{{ $variation->id }} mt-[50px]">
                  @if ($variation->internal_data)
                     @foreach ($internalVariations as $label => $item)
                        <div class="internalData__fieldsContainer--field flex items-center gap-4 mt-[40px] w-full relative">
                           <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
                           <div class="internalData__fieldsContainer--field-label w-[35%]">
                              <input type="text" name="internal_data_input_label_{{ $variation->id }}[]" id="internal_data_input_label_var" class="border w-full border-gray-300 py-1 px-3" value="{{ $label }}">
                           </div>
                           <div class="internalData__fieldsContainer--field-input w-[65%]">
                              <input type="text" name="internal_data_input_input_{{ $variation->id }}[]" id="internal_data_input_input_var" class="border w-full border-gray-300 py-1 px-3" value="{{ $item }}">
                           </div>
                        </div>
                     @endforeach
                  @endif
               </div>
            </div>
            <div class="Content__addVariation--bodies-body settingsVariations-{{ $key }}">
               <div class="px-4 py-4 border-b border-gray-300 mb-4 flex items-center justify-between">
                  <h4 class="text-xl font-normal">Ajustes</h4>
               </div>
               <div class="settingsVariations__fieldsContainer mt-[50px]">
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="IVA" class="mb-1 text-md mr-8">IVA</label>
                     </div>
                     <div>
                        <select name="IVA_VARIATIONS[]" id="IVA" class="border border-gray-300 w-full py-1 px-3">
                           <option value="21" {{ $variation->tax_class === '21' ? 'selected' : '' }}>General (21%)</option>
                           <option value="10" {{ $variation->tax_class === '10' ? 'selected' : '' }}>Reducido (10%)</option>
                           <option value="4" {{ $variation->tax_class === '4' ? 'selected' : '' }}>Superreducido (4.0%)</option>
                           <option value="0" {{ $variation->tax_class === '0' ? 'selected' : '' }}>Sin IVA (0.0%)</option>
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="variation_min_quantity" class="mb-1 text-md mr-8">Cantidad mínima de venta</label>
                     </div>
                     <div>
                        <input type="number" name="variation_min_quantity[]" id="variation_min_quantity" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional->min_amount }}">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="variation_multiplo" class="mb-1 text-md mr-8">Múltiplo</label>
                     </div>
                     <div>
                        <input type="number" name="variation_multiplo[]" id="variation_multiplo" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional->multiple }}">
                     </div>
                  </div>
               </div>
            </div>
         </div>
   </div>
   <div style="background: transparent; outline: none;" class="ContainerVariation selectContainerVariation-{{ $key }}"></div>
   <script>
      document.querySelector("#accordion_variation_" + {{ $key }}).addEventListener("click", () => {
         document.querySelector("#accordion_variation_" + {{ $key }}).classList.toggle("accordion_variation_active");
         var panel = document.querySelector("#accordion_variation_" + {{ $key }}).nextElementSibling;
         panel.classList.toggle("variationPanelActive");
      })
   </script>
@endforeach
<script>
   $(document).ready(function(){
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $('.publish_var').on('change', function(){
         var product = $(this).data('product');
         var variation = $(this).data('id');
         var status = $(this).prop('checked') ? 1 : 0;
         $.ajax({
            url: '/update_status_variation',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', product: product, variation: variation, published: status, ajax: true },
            beforeSend: function(){
               loadingModal.show();
            },
            success: function(response){
               console.log(response.mensage);
            },
            complete: function(){
               loadingModal.hide();
            },
            error: function(xhr){
               console.log(xhr.responseText);
            }
         });
      });
   });
   function vincularImagenVar(id,name){
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         url: '/variation/update/image',
         method: 'POST',
         data: { _token: '{{ csrf_token() }}', id: id, name: name },
         beforeSend: function(){
            loadingModal.show();
         },
         success: function(response){
            console.log(response.message);
            console.log(response.product_id);
         },
         complete: function(){
            loadingModal.hide();
         },
         error: function(xhr){
            console.log(xhr.responseText);
         }
      });
   }
</script>
@include("products.edit.variation-modal")