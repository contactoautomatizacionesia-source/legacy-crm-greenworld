@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted ms-10 me-6">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md my-3" style="margin-left: -17px; margin-right: -17px;">
      <h3 class="lead">Crear Producto</h3>
      <a href="{{route('products.index')}}" class="btn btn-light btn-sm btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <form id="products_store" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
      @csrf

      <div class="px-3 py-3 d-flex bg-white shadow rounded" style="margin-left: -16px; margin-right: -16px;">
         <h5 class="lead mr-auto ">Operaciones:</h5>
         <button id="guardar" type="submit" class="btn btn-sm btn-success btn-size ml-auto mr-2">
            Guardar <i class="fa fa-save"></i>
         </button>
      </div>

      <div class="pt-3 pb-0 bg-white mt-3 rounded shadow row px-3">
         <div class="col-md-12 pl-0">
            <div class="form-row mb-3">
               <div class="form-group col-md-4">
                  <label for="product_type">Tipo: </label>
                  <select class="form-control text-muted" id="product_type" name="product_type" required>
                     <option value="">Seleccione el tipo de producto</option>
                     <option value="simple">Simple</option>
                     <option value="variable">Variable</option>
                  </select>
                  <div class="invalid-feedback">Seleccione el tipo de producto</div>
               </div>
               <div class="form-group col-md-4">
                  <label for="sku">SKU: </label>
                  <input type="text" name="sku" id="sku" class="form-control" value="{{old('sku')}}" required>
                  <div class="invalid-feedback">Introduzca el SKU</div>
               </div>
               <div class="form-group col-md-4">
                  <label id="label_price" for="price">Precio: </label>
                  <input type="text" name="price" id="price" class="form-control" value="{{old('price')}}" placeholder="Ingrese el precio">
               </div>
            </div>
            <div class="form-row mb-3">
               <div class="form-group col-md-2 text-center">
                  <div class="d-flex text-center">
                     <button type="button" class="agotedButton w-120px rounded-md px-1 py-1 box-border bg-agotadoBG border-2 border-agotadoBorderColor text-md text-agotadoColor font-medium flex justify-center items-center">Agotado</button>
                     <button type="button" class="inStockButton w-120px rounded-md px-1 py-1 mb-3 box-border bg-stockBGTransparent border-2 border-stockBorderGreen text-md font-medium text-mundoVerdeGreen hidden justify-center items-center">En Stock</button>
                  </div>
               </div>
               <div class="form-group col-md-10">
                  <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Ingrese el nombre para el producto" required>
                  <div class="invalid-feedback">Introduzca el nombre del producto</div>
               </div>
            </div>
         </div>

         <div class="col-md-12 pl-0 pb-3">
            <div class="bodyContainer__productData--table border border-mundoVerdeGreen">
               <div class="bodyContainer__productData--table-Filters flex items-center flex-wrap gap-2 justify-center py-2 px-1 bg-mundoVerdeGreen">
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="general" class="px-6 py-1 text-md bg-white rounded-full" type="button">General</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="prices" class="px-6 py-1 text-md bg-white rounded-full" type="button">Precios</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="meta_data" class="px-6 py-1 text-md bg-white rounded-full" type="button">Etiquetas</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="settings" class="px-6 py-1 text-md bg-white rounded-full" type="button">Ajustes</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="inventory" class="px-6 py-1 text-md bg-white rounded-full" type="button">Inventario</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="atributo" class="px-6 py-1 text-md bg-white rounded-full" type="button">Atributos</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="variations" class="px-6 py-1 text-md bg-white rounded-full" type="button">Variaciones</button>
                  </div>
                  <div class="bodyContainer__productData--table-Filters-filter">
                     <button navFor="internal_data" class="px-6 py-1 text-md bg-white rounded-full" type="button">Datos Internos</button>
                  </div>
               </div>

               <div class="bodyContainer__productData--table-inputs px-3 py-3 general bodyDisplay">
                  <div class="row">
                     <div class="col-md-4 pl-0 pl-3">
                        <div class="relative z-20 mb-8 h-500px">
                           <div class="preview hidden absolute top-0 left-0 w-full h-full">
                              <img id="file-ip-1-preview" class="w-full h-full">
                              <div class="deleteImage absolute z-10 top-10px right-10px w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
                                 X
                              </div>
                           </div>
                           <label for="file-ip-1" class="mainImageLabel p-4 box-border flex items-center justify-center h-500px w-full border border-black bg-white cursor-pointer">
                              <span class="w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
                                 <img class="w-30px" src="/images/plus.png" alt="">
                              </span>
                           </label>
                           <input type="file" name="featured_image" id="file-ip-1" class="appearance-none opacity-0 invisible" onchange="showPreview(event);">
                        </div>
                        <div class="flex gap-6 w-full">
                           <div class="w-full relative h-70px">
                              <label for="file-ip-2" class="previewLabel relative z-20 p-4 box-border flex items-center justify-center h-70px w-full h-full border border-black bg-white cursor-pointer">
                                 <span class="plusIcon w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
                                    <img class="w-30px" src="/images/plus.png" alt="">
                                 </span>
                              </label>
                              <input type="file" name="gallery[]" id="file-ip-2" class="appearance-none opacity-0 invisible" multiple onchange="showPreviewGallery(event);">
                           </div>
                        </div>
                        <h4 class="mb-6 mt-6 text-2xl font-medium">Medios PDF</h4>
                        <div class="flex gap-6 w-full mt-6">
                           <div class="w-full relative h-70px">
                              <label for="file-ip-3" class="previewLabelPDF relative z-20 p-4 box-border flex items-center justify-center h-70px w-full h-full border border-black bg-white cursor-pointer">
                                 <span class="plusIconPDF w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
                                    <img class="w-30px" src="/images/plus.png" alt="">
                                 </span>
                              </label>
                              <input type="file" name="pdfs[]" id="file-ip-3" class="appearance-none opacity-0 invisible" multiple onchange="showPreviewPDF(event);">
                           </div>
                        </div>
                     </div>
                     <div class="col-md-8 pl-0">
                        <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                           <label style="display: none;" for="woo_product_id" class="mb-1 text-md">ID Woocommerce</label>
                           <input type="hidden" name="woo_product_id" id="woo_product_id" class="border border-gray-300 py-1 px-3">
                        </div>
                        <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                           <div class="mb-1">
                              <button id="insert-table-sd" type="button" class="btn btn-sm btn-secondary py-0">Insertar tabla</button>
                              <button id="get-table-sd" type="button" class="btn btn-sm btn-secondary py-0">Get table</button>
                           </div>
                           <div id="q_short_description">{!! old('short_description') !!}</div>
                           <p id="delta-view-sd"></p>
            
                           <textarea name="short_description" id="short_description" rows="2" class="form-control hidden">{{old('short_description')}}</textarea>
                        </div>
                        <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                           <label for="description" class="mb-1 text-md flex-items-center">
                              Descripcion Larga
                              <span class="text-xs text-red-600 ml-3">@error('description') {{ $message }} @enderror</span>
                           </label>
                           <div class="mb-1">
                              <button id="insert-table-d" type="button" class="btn btn-sm btn-secondary py-0">Insertar tabla</button>
                              <button id="get-table-d" type="button" class="btn btn-sm btn-secondary py-0">Get table</button>
                           </div>
                           <div id="q_description">{!! old('description') !!}</div>
                           <p id="delta-view-d"></p>
            
                           <textarea name="description" id="description" rows="2" class="form-control hidden">{{old('description')}}</textarea>
                        </div>
                        <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-3">
                           <label for="description" class="mb-1 text-md flex-items-center">
                              Productos Relacionados
                              <span class="text-xs text-red-600 ml-3">@error('description') {{ $message }} @enderror</span>
                           </label>
                           <input type="text" name="related_products" id="related_products" class="border border-gray-300 py-1">
                        </div>
                     </div>
                  </div>
               </div>

               <div class="bodyContainer__productData--table-inputs px-4 py-4 atributo">
                  @livewire('attribute-component')
               </div>
               <div class="bodyContainer__productData--table-inputs px-4 py-4 variations">
                  <button type="button" class="addVariation px-4 py-2 rounded mb-4 bg-gray-800 text-white text-md font-medium max-w-xs w-full">Agregar Variacion</button>
                  <input type="hidden" name="variation_count" class="variation_count">
                  <div class="Content__addVariation">
                     <div class="container">
                        <div class="variationContainer w-full"></div>                                
                     </div>
                  </div>
               </div>
               <div class="bodyContainer__productData--table-inputs px-4 py-4 prices">
                  <div class="grid grid-cols-4 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="cost_price" class="mb-1 text-md">Precio Coste</label>
                        <input type="text" name="cost_price" id="cost_price" class="border border-gray-300 py-1 px-3" value="{{old('_francia_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                        <input type="text" name="precio_de_costo_oferta" id="precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" value="{{old('_francia_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="cost_price" class="mb-1 text-md">Gastos Gestion</label>
                        <input type="text" name="gestion_cost" id="gestion_cost" class="border border-gray-300 py-1 px-3" value="{{old('gestion_cost')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="transport_price" class="mb-1 text-md">Precio Transporte</label>
                        <input type="text" name="transport_price" id="transport_price" class="border border-gray-300 py-1 px-3" value="{{old('_francia_sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="regular_price" class="mb-1 text-md">Precio Regular</label>
                        <input type="text" name="regular_price" id="regular_price" class="border border-gray-300 py-1 px-3" value="{{old('sale_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="sale_price" class="mb-1 text-md">Precio Oferta</label>
                        <input type="text" name="sale_price" id="sale_price" class="border border-gray-300 py-1 px-3" value="{{old('sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="_francia_regular_price" class="mb-1 text-md">Francia Precio</label>
                        <input type="text" name="_francia_regular_price" id="_francia_regular_price" class="border border-gray-300 py-1 px-3" value="{{old('_francia_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="_francia_sale_price" class="mb-1 text-md">Francia Precio Oferta</label>
                        <input type="text" name="_francia_sale_price" id="_francia_sale_price" class="border border-gray-300 py-1 px-3" value="{{old('_francia_sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="_portugal_regular_price" class="mb-1 text-md">Portugal Precio</label>
                        <input type="text" name="_portugal_regular_price" id="_portugal_regular_price" class="border border-gray-300 py-1 px-3" value="{{old('_portugal_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="_portugal_sale_price" class="mb-1 text-md">Portugal Precio Oferta</label>
                        <input type="text" name="_portugal_sale_price" id="_portugal_sale_price" class="border border-gray-300 py-1 px-3" value="{{old('_portugal_sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="_belgica_regular_price" class="mb-1 text-md">Belgica Precio</label>
                        <input type="text" name="_belgica_regular_price" id="_belgica_regular_price" class="border border-gray-300 py-1 px-3" value="{{old('_belgica_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="_belgica_sale_price" class="mb-1 text-md">Belgica Precio Oferta</label>
                        <input type="text" name="_belgica_sale_price" id="_belgica_sale_price" class="border border-gray-300 py-1 px-3" value="{{old('_belgica_sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="_dinamarca_regular_price" class="mb-1 text-md">Dinamarca Precio</label>
                        <input type="text" name="_dinamarca_regular_price" id="_dinamarca_regular_price" class="border border-gray-300 py-1 px-3" value="{{old('_dinamarca_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="_dinamarca_sale_price" class="mb-1 text-md">Dinamarca Precio Oferta</label>
                        <input type="text" name="_dinamarca_sale_price" id="_dinamarca_sale_price" class="border border-gray-300 py-1 px-3" value="{{old('_dinamarca_sale_price')}}">
                     </div>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                        <label for="_irlanda_regular_price" class="mb-1 text-md">Irlanda Precio</label>
                        <input type="text" name="_irlanda_regular_price" id="_irlanda_regular_price" class="border border-gray-300 py-1 px-3" value="{{old('_irlanda_regular_price')}}">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="_irlanda_sale_price" class="mb-1 text-md">Irlanda Precio Oferta</label>
                        <input type="text" name="_irlanda_sale_price" id="_irlanda_sale_price" class="border border-gray-300 py-1 px-3" value="{{old('_irlanda_sale_price')}}">
                     </div>
                  </div>
               </div>
               <div class="bodyContainer__productData--table-inputs px-4 py-4 meta_data">
                  <div style="display: none;" class="grid grid-cols-2 gap-3 mb-4">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="product_coupon" class="mb-1 text-md">Cupón de Producto</label>
                        <input type="text" name="product_coupon" id="product_coupon" class="border border-gray-300 py-1 px-3">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="aditional_pricing" class="mb-1 text-md">Precios Adicionales</label>
                        <input type="text" name="aditional_pricing" id="aditional_pricing" class="border border-gray-300 py-1 px-3">
                     </div>
                  </div>
                  <div class="grid grid-cols-1 gap-3 mb-4">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <label for="labels" class="mb-1 text-md">Etiquetas</label>
                        <select name="labels[]" id="labels" class="border border-gray-300 w-full py-1 px-3" multiple="multiple">
                           <option value="default">Seleccione una opción</option>
                           @foreach ($tags as $tag)
                              <option value="{{$tag->id}}">{{$tag->name}}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
               </div>
               <div class="bodyContainer__productData--table-inputs settings">
                  <div class="px-4 py-4 border-b border-gray-300 mb-4">
                     <h4 class="text-xl font-normal">Ajustes</h4>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="IVA" class="mb-1 text-md mr-8">IVA</label>
                     </div>
                     <div>
                        <select name="IVA" id="IVA" class="border border-gray-300 w-full py-1 px-3">
                           <option value="general">General (21%)</option>
                           <option value="reducido">Reducido (10%)</option>
                           <option value="superreducido">Superreducido (4.0%)</option>
                           <option value="sin_iva">Sin IVA (0.0%)</option>
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="status" class="mb-1 text-md mr-8">Publicado</label>
                     </div>
                     <div>
                        <label class="switch">
                           <input type="checkbox" name="status" id="status">
                           <span class="slider round"></span>
                        </label>
                        <script>
                           let publishProduct = document.querySelector("#status").checked;
                           document.querySelector("#status").value = publishProduct;
                           document.querySelector("#status").addEventListener("change", ()=>{
                              let publishProduct = document.querySelector("#status").checked;
                              document.querySelector("#status").value = publishProduct;
                           })
                        </script>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="settings_brand" class="mb-1 text-md mr-8">Marca</label>
                     </div>
                     <div>
                        <select name="settings_brand" id="settings_brand" class="border border-gray-300 w-full py-1 px-3">
                           @foreach ($brands as $brand)
                              @if ($brand->name == 'Default')
                                 <option selected value="{{$brand->id}}">{{$brand->name}}</option>
                              @else
                                 <option value="{{$brand->id}}">{{$brand->name}}</option>
                              @endif
                           @endforeach
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="seetings_supplier" class="mb-1 text-md mr-8">Proovedor</label>
                     </div>
                     <div>
                        <select name="seetings_supplier" id="seetings_supplier" class="border border-gray-300 w-full py-1 px-3">
                           @foreach ($suppliers as $supplier)
                              @if ($supplier->name == 'Default')
                                 <option selected value="{{$supplier->id}}">{{$supplier->name}}</option>
                              @else
                                 <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                              @endif
                           @endforeach
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="repetitive_purchase" class="mb-1 text-md mr-8">Producto de compra repetitiva</label>
                     </div>
                     <div>
                        <select name="repetitive_purchase" id="repetitive_purchase" class="border border-gray-300 w-full py-1 px-3">
                           <option value="1">No repetitivo</option>
                           <option value="2">Mensual</option>
                           <option value="3">Trimestral</option>
                           <option value="4">Anual</option>
                           <option value="5">Anual (Equivalente)</option>
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="product_variability" class="mb-1 text-md mr-8">Presentación de variedades de este producto</label>
                     </div>
                     <div>
                        <select name="product_variability" id="product_variability" class="border border-gray-300 w-full py-1 px-3">
                           <option value="1">Presentación por defecto</option>
                           <option value="2">Presentación con desplegaables</option>
                           <option value="3">Presentación en tabla</option>
                           <option value="4">Presentación inteligente</option>
                        </select>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="new_to_date" class="mb-1 text-md mr-8">Novedad hasta</label>
                     </div>
                     <div>
                        <input type="date" name="new_to_date" id="new_to_date" class="mb-4 w-full border border-gray-300 py-1 px-3" value="Prebonsái Pinus. Pino_MISTRAL">
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="cash_on_delivery" class="mb-1 text-md mr-8">Acepta pago contrareembolso</label>
                     </div>
                     <div>
                        <label class="switch">
                           <input type="checkbox" name="cash_on_delivery" id="cash_on_delivery" value="0">
                           <span class="slider round"></span>
                        </label>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-4 px-4 max-w-xl w-full">
                     <div>
                        <label for="only_store" class="mb-1 text-md mr-8">Sólo se puede comprar en tienda</label>
                     </div>
                     <div>
                        <label class="switch">
                           <input type="checkbox">
                           <span class="slider round"></span>
                        </label>
                     </div>
                  </div>
               </div>
               <div class="bodyContainer__productData--table-inputs px-4 py-4 pb-8 inventory">
                  <div class="px-4 py-4 border-b border-gray-300 mb-4">
                     <h4 class="text-xl font-normal">Inventario</h4>
                  </div>
                  <div class="grid grid-cols-2 gap-6 pb-8">
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="weight" class="mb-1 text-md mr-8">Peso</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="number" name="weight" id="weight" class="border border-labelFilterBorder w-full py-1 px-3">
                           <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Kg</span>
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                        <label for="length" class="mb-1 text-md">Longitud</label>
                        <input type="text" name="length" id="length" class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                        <label for="width" class="mb-1 text-md">Anchura</label>
                        <input type="text" name="width" id="width" class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                        <label for="height" class="mb-1 text-md">Altura</label>
                        <input type="text" name="height" id="height" class="border border-labelFilterBorder w-full py-1 px-3">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="volumen" class="mb-1 text-md mr-8">Volumen</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="number" name="volumen" id="volumen" class="border border-labelFilterBorder w-full py-1 px-3">
                           <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">m³</span>
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2 w-full">
                           <label for="barcode" class="mb-1 text-md mr-8">Código de barra</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="barcode" id="barcode" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="referencia" class="mb-1 text-md mr-8">Referencia</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="text" name="referencia" id="referencia" class="border border-labelFilterBorder w-full py-1 px-3" value="{{old('sku')}}">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="min_quantity" class="mb-1 text-md mr-8">Cantidad mínima</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="number" name="min_quantity" id="min_quantity" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2 w-full">
                           <label for="multiplo" class="mb-1 text-md mr-8">Múltiplo</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="multiplo" id="multiplo" class="border border-labelFilterBorder w-full py-1 px-3">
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
                     <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="shipping_group_free" class="mb-1 text-md mr-8">Grupos de zonas de envíos gratis</label>
                        </div>
                        <div class="w-full">
                           <select name="shipping_group_free" id="shipping_group_free" class="border border-gray-300 w-full py-1 px-3">
                              <option value="1">------</option>
                              <option value="2">Grupo básico</option>
                              <option value="3">Grupo extendido 1</option>
                              <option value="4">Grupo extendido 2</option>
                           </select>
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="supplier_stock" class="mb-1 text-md">Stock del Proveedor</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="supplier_stock" id="supplier_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="supplier_units" class="mb-1 text-md mr-8">Unidades de compra proveedor</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="supplier_units" id="supplier_units" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="ubication" class="mb-1 text-md">Ubicación</label>
                        </div>
                        <div class="w-full">
                           <input type="text" name="ubication" id="ubication" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="internal_id" class="mb-1 text-md mr-8">ID Interno</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="internal_id" id="internal_id" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="stock_local" class="mb-1 text-md">Stock</label>
                        </div>
                        <div class="w-full">
                           <input type="number" name="stock_local" id="stock_local" value="0" class="border border-labelFilterBorder w-full py-1 px-3" required>
                           <div class="invalid-feedback">Introduzca el Stock</div>
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="date_next_stock" class="mb-1 text-md mr-8">Fecha próxima entrada stock</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="number" name="date_next_stock" id="date_next_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                        </div>
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                        <div class="mb-2">
                           <label for="days_without_stock" class="mb-1 text-md mr-8">Plazo de entrega sin stock</label>
                        </div>
                        <div class="flex items-center w-full">
                           <input type="number" name="days_without_stock" id="days_without_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                           <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Días</span>
                        </div>
                     </div>
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4 mb-6">
                     <label for="proxima_entrada_de_stock" class="mb-1 text-md">Proxima entrada de stock</label>
                     <input type="text" name="proxima_entrada_de_stock" id="proxima_entrada_de_stock" class="border border-gray-300 py-1 px-3">
                  </div>
                  <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 w-full">
                     <div class="mb-2 w-full">
                        <label for="management_type" class="mb-1 text-md mr-8">Tipo de gestión del stock</label>
                     </div>
                     <div class="w-full">
                        <select name="management_type" id="management_type" class="border border-gray-300 w-full py-1 px-3">
                           <option value="1">Gestión por defecto de la empresa</option>
                           <option value="1">No usar gestión de stock</option>
                           <option value="1">No vender si no hay stock (Propio o del proveedor)</option>
                           <option value="1">No vender si no hay stock (Propio)</option>
                           <option value="1">El pedido se puede atrasar</option>
                        </select>
                     </div>
                  </div>
               </div>
               <div class="bodyContainer__productData--table-inputs px-4 py-4 pb-8 internal_data">
                  <div class="px-4 py-4 border-b border-gray-300 mb-4 flex items-center justify-between">
                     <h4 class="text-xl font-normal">Datos Internos</h4>
                     <button class="newFieldInternalData px-4 py-2 rounded mb-4 bg-gray-800 text-white text-md font-medium max-w-xs w-full" type="button">Agregar Campo</button>
                  </div>
               </div>
            </div>
         </div>





      </div>
   </form>
</div>
<script>

   let removeRowsInternalData = document.querySelectorAll(".removeItem");

   document.querySelector(".newFieldInternalData").addEventListener("click", ()=>{
      let newLine = document.createElement("div");
      newLine.classList.add("internalData__fieldsContainer--field", "flex", "items-center", "gap-4", "mt-[40px]", "w-full", "relative");
      newLine.innerHTML = `
         <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
         <div class="internalData__fieldsContainer--field-label w-[35%]">
            <input type="text" name="internal_data_input_label[]" id="internal_data_input_label" class="border w-full border-gray-300 py-1 px-3">
         </div>
         <div class="internalData__fieldsContainer--field-input w-[65%]">
            <input type="text" name="internal_data_input_input[]" id="internal_data_input_input" class="border w-full border-gray-300 py-1 px-3">
         </div>
      `;
      document.querySelector(".internalData__fieldsContainer").appendChild(newLine);
      removeRowsIntDat(document.querySelectorAll(".removeItem"));
   })

   function addVariationsInternalData() {
      document.querySelectorAll(".newFieldInternalDataVariations").forEach((internalVariationButton)=>{
         internalVariationButton.addEventListener("click", ()=>{
            let newLine = document.createElement("div");
            newLine.classList.add("internalData__fieldsContainer--field", "flex", "items-center", "gap-4", "mt-[40px]", "w-full", "relative");
            newLine.innerHTML = `
               <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
               <div class="internalData__fieldsContainer--field-label w-[35%]">
                  <input type="text" name="internal_data_input_label[]" id="internal_data_input_label_var" class="border w-full border-gray-300 py-1 px-3">
               </div>
               <div class="internalData__fieldsContainer--field-input w-[65%]">
                  <input type="text" name="internal_data_input_input[]" id="internal_data_input_input_var" class="border w-full border-gray-300 py-1 px-3">
               </div>
            `;
            internalVariationButton.parentElement.parentElement.children[1].appendChild(newLine)
            removeRowsIntDat(document.querySelectorAll(".removeItem"));
         })
      }) 
   }

   removeRowsIntDat(document.querySelectorAll(".removeItem"))

   function removeRowsIntDat(removeRowsInternalData) {
      removeRowsInternalData.forEach((internalData)=>{
         internalData.addEventListener("click", ()=>{
            internalData.parentElement.remove();
         })
      })
   }

</script>
<script>

   $(document).ready(function() {
      $('#labels').select2();
      $('#seetings_supplier').select2();
      $('#settings_brand').select2();
   });

</script>
<script>

   let counter = 0;

   document.querySelector(".addVariation").addEventListener("click", ()=>{

                if(document.querySelector(".selectContainer") !== null && document.querySelector(".usedForVariation input").checked) {

                    let costPrice = document.querySelector("#cost_price").value;
                    let precioCoste_ofert = document.querySelector("#precio_de_costo_oferta").value;
                    let transportPrice = document.querySelector("#transport_price").value;
                    let regularPrice = document.querySelector("#regular_price").value;
                    let salePrice = document.querySelector("#sale_price").value;
                    let france_regular_price = document.querySelector("#_francia_regular_price").value;
                    let france_ofert_price = document.querySelector("#_francia_sale_price").value;
                    let portugal_regular_price = document.querySelector("#_portugal_regular_price").value;
                    let portugal_sale_price = document.querySelector("#_portugal_sale_price").value;
                    let belgica_regular_price = document.querySelector("#_belgica_regular_price").value;
                    let belgica_sale_price = document.querySelector("#_belgica_sale_price").value;
                    let dinamarca_regular_price = document.querySelector("#_dinamarca_regular_price").value;
                    let dinamarca_sale_price = document.querySelector("#_dinamarca_sale_price").value;
                    let irlanda_regular_price = document.querySelector("#_irlanda_regular_price").value;
                    let irlanda_sale_price = document.querySelector("#_irlanda_sale_price").value;
                    let gestionCost = document.querySelector("#gestion_cost").value;
                    
                    let createVariation = document.createElement("div");
                    createVariation.classList.add("variation-group");
                    
                    createVariation.innerHTML =
                    `
                    <input type="hidden" name="variations[]" />
                    <input type="hidden" value="" name="name_variation_${counter}" id="name_variation" class="border border-gray-300 w-full py-1 px-3 mt-1 rounded-md">
                    <button type="button" id="accordion_variation_${counter}" class="accordion_variation flex items-center justify-between w-full text-lg p-3 px-8 bg-white rounded-md mb-2">
                        <div>
                        </div>
                        <img class="w-15px duration-300" src="/images/down-chevron.png" alt="">
                    </button>
                    <div class="panelVariations Content__addVariation--container grid grid-cols-5 gap-10 mb-2 p-8 bg-white rounded-md">
                        <div class="Content__addVariation--navs col-span-1">
                            <div class="Content__addVariation--navs-nav">
                                <button type="button" variationNavFor="preciosVariation-${counter}" class="px-6 py-2 w-full text-md bg-white rounded-full mr-2 border border-gray-300 mb-5 hover:bg-mundoVerdeGreen hover:text-white duration-300">Precios</button>
                            </div>
                            <div class="Content__addVariation--navs-nav">
                                <button type="button" variationNavFor="inventarioVariation-${counter}" class="px-6 py-2 w-full text-md bg-white rounded-full mr-2 border border-gray-300 mb-5 hover:bg-mundoVerdeGreen hover:text-white duration-300">Inventario</button>
                            </div>
                            <div class="Content__addVariation--navs-nav">
                                <button type="button" variationNavFor="imagesVariation-${counter}" class="px-6 py-2 w-full text-md bg-white rounded-full mr-2 border border-gray-300 mb-5 hover:bg-mundoVerdeGreen hover:text-white duration-300">Imagenes</button>
                            </div>
                            <div class="Content__addVariation--navs-nav">
                                <button type="button" onClick="addVariationsInternalData();" variationNavFor="internalDataVariation-${counter}" class="px-6 py-2 w-full text-md bg-white rounded-full mr-2 border border-gray-300 mb-5 hover:bg-mundoVerdeGreen hover:text-white duration-300">Datos Int.</button>
                            </div>
                        </div>
                        <div class="Content__addVariation--bodies col-span-4">
                            <div class="Content__addVariation--bodies-body generalVariation-${counter} variationBodyActive">
                                <div class="addVariation__bodies--body-inputContainer w-full grid grid-cols-1">
                                    <div class="addVariation__bodies--body-input">
                                    </div>
                                </div>
                            </div>
                            <div class="Content__addVariation--bodies-body preciosVariation-${counter}">
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="cost_price" class="mb-1 text-md">Precio Coste</label>
                                        <input type="text" name="variation_cost_price[]" id="cost_price" class="border border-gray-300 py-1 px-3" value="${costPrice}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="precio_de_costo_oferta" class="mb-1 text-md">Precio Coste Oferta</label>
                                        <input type="text" name="variation_precio_de_costo_oferta[]" id="precio_de_costo_oferta" class="border border-gray-300 py-1 px-3" value="${precioCoste_ofert}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="cost_price" class="mb-1 text-md">Gastos Gestion</label>
                                        <input type="text" name="variation_gestion_cost[]" id="gestion_cost" class="border border-gray-300 py-1 px-3" value="${gestionCost}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="transport_price" class="mb-1 text-md">Precio Transporte</label>
                                        <input type="text" name="variation_transport_price[]" id="transport_price" class="border border-gray-300 py-1 px-3" value="${transportPrice}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="regular_price" class="mb-1 text-md">Precio Regular</label>
                                        <input type="text" name="variation_regular_price[]" id="regular_price" class="border border-gray-300 py-1 px-3" value="${regularPrice}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="sale_price" class="mb-1 text-md">Precio Oferta</label>
                                        <input type="text" name="variation_sale_price[]" id="sale_price" class="border border-gray-300 py-1 px-3" value="${salePrice}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="_francia_regular_price" class="mb-1 text-md">Francia Precio</label>
                                        <input type="text" name="variation_francia_regular_price[]" id="_francia_regular_price" class="border border-gray-300 py-1 px-3" value="${france_regular_price}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="_francia_sale_price" class="mb-1 text-md">Francia Precio Oferta</label>
                                        <input type="text" name="variation_francia_sale_price[]" id="_francia_sale_price" class="border border-gray-300 py-1 px-3" value="${france_ofert_price}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="_portugal_regular_price" class="mb-1 text-md">Portugal Precio</label>
                                        <input type="text" name="variation_portugal_regular_price[]" id="_portugal_regular_price" class="border border-gray-300 py-1 px-3" value="${portugal_regular_price}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="_portugal_sale_price" class="mb-1 text-md">Portugal Precio Oferta</label>
                                        <input type="text" name="variation_portugal_sale_price[]" id="_portugal_sale_price" class="border border-gray-300 py-1 px-3" value="${portugal_sale_price}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="_belgica_regular_price" class="mb-1 text-md">Belgica Precio</label>
                                        <input type="text" name="variation_belgica_regular_price[]" id="_belgica_regular_price" class="border border-gray-300 py-1 px-3" value="${belgica_regular_price}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="_belgica_sale_price" class="mb-1 text-md">Belgica Precio Oferta</label>
                                        <input type="text" name="variation_belgica_sale_price[]" id="_belgica_sale_price" class="border border-gray-300 py-1 px-3" value="${belgica_sale_price}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="_dinamarca_regular_price" class="mb-1 text-md">Dinamarca Precio</label>
                                        <input type="text" name="variation_dinamarca_regular_price[]" id="_dinamarca_regular_price" class="border border-gray-300 py-1 px-3" value="${dinamarca_regular_price}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="_dinamarca_sale_price" class="mb-1 text-md">Dinamarca Precio Oferta</label>
                                        <input type="text" name="variation_dinamarca_sale_price[]" id="_dinamarca_sale_price" class="border border-gray-300 py-1 px-3" value="${dinamarca_sale_price}">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-4">
                                        <label for="_irlanda_regular_price" class="mb-1 text-md">Irlanda Precio</label>
                                        <input type="text" name="variation_irlanda_regular_price[]" id="_irlanda_regular_price" class="border border-gray-300 py-1 px-3" value="${irlanda_regular_price}">
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                                        <label for="_irlanda_sale_price" class="mb-1 text-md">Irlanda Precio Oferta</label>
                                        <input type="text" name="variation_irlanda_sale_price[]" id="_irlanda_sale_price" class="border border-gray-300 py-1 px-3" value="${irlanda_sale_price}">
                                    </div>
                                </div>
                            </div>
                            <div  class="Content__addVariation--bodies-body inventarioVariation-${counter}">
                                <div class="grid grid-cols-2 gap-6 gap-x-2 pb-8">
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_weight" class="mb-1 text-md mr-8">Peso</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="number" name="variation_weight[]" id="variation_weight" class="border border-labelFilterBorder w-full py-1 px-3">
                                            <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Kg</span>
                                        </div>
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                                        <label for="variation_length" class="mb-1 text-md">Longitud</label>
                                        <input type="text" name="variation_length[]" id="variation_length" class="border border-labelFilterBorder w-full py-1 px-3">
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                                        <label for="variation_width" class="mb-1 text-md">Anchura</label>
                                        <input type="text" name="variation_width[]" id="variation_width" class="border border-labelFilterBorder w-full py-1 px-3">
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4">
                                        <label for="variation_height" class="mb-1 text-md">Altura</label>
                                        <input type="text" name="variation_height[]" id="variation_height" class="border border-labelFilterBorder w-full py-1 px-3">
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_volumen" class="mb-1 text-md mr-8">Volumen</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="number" name="variation_volumen[]" id="variation_volumen" class="border border-labelFilterBorder w-full py-1 px-3">
                                            <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">m³</span>
                                        </div>
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2 w-full">
                                            <label for="variation_barcode" class="mb-1 text-md mr-8">Código de barra</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="text" name="variation_barcode[]" id="variation_barcode" class="border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                                        </div>
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_sku" class="mb-1 text-md mr-8">SKU</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="text" name="variation_sku[]" id="variation_sku" class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                                        </div>
                                    </div>
                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_reference" class="mb-1 text-md mr-8">Referencia</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="text" name="variation_reference[]" id="variation_reference" class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_min_quantity" class="mb-1 text-md mr-8">Cantidad mínima</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="number" name="variation_min_quantity[]" id="variation_min_quantity" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2 w-full">
                                            <label for="variation_multiplo" class="mb-1 text-md mr-8">Múltiplo</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="number" name="variation_multiplo[]" id="variation_multiplo" class="border border-labelFilterBorder w-full py-1 px-3">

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

                                    <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_shipping_group_free" class="mb-1 text-md mr-8">Grupos de zonas de envíos gratis</label>
                                        </div>
                                        <div class="w-full">
                                            <select name="variation_shipping_group_free[]" id="variation_shipping_group_free" class="border border-gray-300 w-full py-1 px-3">
                                                <option value="1">------</option>
                                                <option value="2">Grupo básico</option>
                                                <option value="3">Grupo extendido 1</option>
                                                <option value="4">Grupo extendido 2</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_supplier_stock" class="mb-1 text-md">Stock del Proveedor</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="number" name="variation_supplier_stock[]" id="variation_supplier_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_supplier_units" class="mb-1 text-md mr-8">Unidades de compra proveedor</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="number" name="variation_supplier_units[]" id="variation_supplier_units" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_ubication" class="mb-1 text-md">Ubicación</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="text" name="variation_ubication[]" id="variation_ubication" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_internal_id" class="mb-1 text-md mr-8">ID Interno</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="number" name="variation_internal_id[]" id="variation_internal_id" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="stock_local" class="mb-1 text-md">Stock</label>
                                        </div>
                                        <div class="w-full">
                                            <input type="text" name="variation_stock[]" id="variation_stock" class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_date_next_stock" class="mb-1 text-md mr-8">Fecha próxima entrada stock</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="number" name="variation_date_next_stock[]" id="variation_date_next_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                                        </div>
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 max-w-xl w-full">
                                        <div class="mb-2">
                                            <label for="variation_days_without_stock" class="mb-1 text-md mr-8">Plazo de entrega sin stock</label>
                                        </div>
                                        <div class="flex items-center w-full">
                                            <input type="number" name="variation_days_without_stock[]" id="variation_days_without_stock" class="border border-labelFilterBorder w-full py-1 px-3">
                                            <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Días</span>
                                        </div>
                                    </div>

                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col px-4 mb-6">
                                        <label for="variation_proxima_entrada_de_stock" class="mb-1 text-md">Proxima entrada de stock</label>
                                        <input type="text" name="variation_proxima_entrada_de_stock[]" id="variation_proxima_entrada_de_stock" class="border border-gray-300 py-1 px-3">
                                    </div>

                                    <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start px-4 w-full">
                                        <div class="mb-2 w-full">
                                            <label for="variation_management_type" class="mb-1 text-md mr-8">Tipo de gestión del stock</label>
                                        </div>
                                    <div class="w-full">
                                        <select name="variation_management_type[]" id="variation_management_type" class="border border-gray-300 w-full py-1 px-3">
                                            <option value="1">Gestión por defecto de la empresa</option>
                                            <option value="1">No usar gestión de stock</option>
                                            <option value="1">No vender si no hay stock (Propio o del proveedor)</option>
                                            <option value="1">No vender si no hay stock (Propio)</option>
                                            <option value="1">El pedido se puede atrasar</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="Content__addVariation--bodies-body imagesVariation-${counter}">
                                <div class="w-full relative h-70px">
                                    <label for="variation_file-ip-image-${counter}" class="previewLabel-variation-${counter} relative z-20 p-4 box-border flex items-center justify-center h-70px w-full h-full border border-black bg-white cursor-pointer">
                                        <span class="plusIcon-variation w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
                                            <img class="w-30px" src="/images/plus.png" alt="">
                                        </span>
                                    </label>
                                </div>
                                <div class="addVariation__bodies--body-inputContainer w-full grid grid-cols-1">
                                    <input type="file" name="variation_gallery[]" id="variation_file-ip-image-${counter}" class="appearance-none opacity-0 invisible" multiple onchange="showPreviewGalleryVariation(event);">
                                </div>
                            </div>
                            <div class="Content__addVariation--bodies-body internalDataVariation-${counter}">
                                <div class="px-4 py-4 pb-8 internal_data">
                                    <div class="px-4 py-4 border-b border-gray-300 mb-4 flex items-center justify-between">
                                        <h4 class="text-xl font-normal">Datos Internos</h4>
                                        <button class="newFieldInternalDataVariations px-4 py-2 rounded mb-4 bg-gray-800 text-white text-md font-medium max-w-xs w-full" type="button">Agregar Campo</button>
                                    </div>
                                    <div class="internalData__fieldsContainerVariations mt-[50px]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="background: transparent; outline: none;" class="ContainerVariation selectContainerVariation-${counter}"> 
                    </div>
                    `
                    document.querySelector(".variationContainer").appendChild(createVariation);

                    document.querySelectorAll(".attributesVariations").forEach((variations)=>{

                        let selectorVariation = variations.children[2].classList[1];
                        let selectNode = variations.children[1].children[0].getAttribute("id");

                        let getSelectedIndex = document.querySelector(`#${selectNode}`).options.selectedIndex
                        let getSelectedOption = document.querySelector(`#${selectNode}`).options[getSelectedIndex];

                        let select2Options = document.querySelectorAll(`.${selectorVariation} .select2-selection__choice__display`);
                        let newSelect = document.createElement("select");
                        newSelect.classList.add("px-4", "variationName");
                        let firstOption = document.createElement('option');
                        firstOption.innerHTML = `Cualquier ${getSelectedOption.innerText.replace('×', '')}`;
                        newSelect.appendChild(firstOption);
                        select2Options.forEach((option)=>{
                            let createOptions = document.createElement("option");
                            createOptions.innerHTML = 
                            `${option.innerText.replace('×', '')}`;
                            newSelect.appendChild(createOptions);
                            document.querySelector(".selectContainerVariation-"+ counter).appendChild(newSelect);
                        })
                    });

                    let accordionVariation = document.querySelector("#accordion_variation_" + counter);

                    document.querySelector("#accordion_variation_" + counter).addEventListener("click", ()=>{
                        accordionVariation.classList.toggle("accordion_variation_active");
                        var panel = accordionVariation.nextElementSibling;
                        panel.classList.toggle("variationPanelActive");
                        console.log(accordionVariation);
                    })

                    let variationName = document.querySelectorAll(".variationName");
                    variationName.forEach((name)=>{
                        name.addEventListener("change", ()=>{
                            let productName = document.querySelector("#product_name").value;
                            let saveName = name.options[name.selectedIndex].innerText;
                            name.parentElement.parentElement.children[1].value = productName + " - " + saveName;
                        })
                    })

                    document.querySelector(".variation_count").value = document.querySelectorAll(".Content__addVariation--container").length;

                    counter = counter + 1;

                    function clearVariationsBodies(nav){
                    document.querySelectorAll(".Content__addVariation--bodies-body").forEach((body)=>{
                        body.classList.remove("variationBodyActive")
                    })
                    }
                    function clearVariationsNavs(){
                        document.querySelectorAll("[variationNavFor]").forEach((nav)=>{
                            nav.classList.remove("variationNavActive");
                        })
                    }
                    document.querySelectorAll("[variationNavFor]").forEach((nav)=>{
                        nav.addEventListener("click",()=>{
                            clearVariationsNavs();
                            clearVariationsBodies();
                            nav.classList.add("variationNavActive");
                            document.querySelector(`.${nav.getAttribute("variationNavFor")}`).classList.add("variationBodyActive");
                        })
                    })
                    
                } else {
                        alert("Seleccione un atributo para variacion")
                    }

            })

        function showPreview(event){
            if(event.target.files.length > 0){
                let src = URL.createObjectURL(event.target.files[0]);
                let preview = document.getElementById("file-ip-1-preview");
                preview.src = src;
                document.querySelector(".preview").style.display = "block";
                document.querySelector(".mainImageLabel").style.display = "none";
            } 
        }

        function showPreviewGallery(event){
            if(event.target.files.length > 0){
                let urls = event.target.files;
                for (let i = 0; i < urls.length; i++) {
                    let url = urls.item(i);

                    let src = URL.createObjectURL(url);

                    let navItem = document.createElement("div");
                    navItem.classList.add("preview-gallery", "relative", "w-1/4", "h-full");
                    navItem.innerHTML = 
                    `
                    <img src="${src}" id="file-ip-1-preview-gallery" class="w-full h-full">
                    <div class="deleteGalleryImage absolute top-10px right-10px cursor-pointer w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
                        X
                    </div>
                    `
                    document.querySelector(".previewContainerNav").appendChild(navItem);
                }

                document.querySelector(".previewLabel").classList.add("labelGalleryActive");    
                document.querySelector(".previewContainerNav").style.display='flex';
                document.querySelectorAll(".preview-gallery").forEach((galleryItem)=>{
                    galleryItem.style.display = "block";
                });
                
                document.querySelector(".plusIcon").style.display="none";

                document.querySelectorAll(".deleteGalleryImage").forEach((removeGalleryImage)=>{
                    removeGalleryImage.addEventListener("click",()=>{
                        removeGalleryImage.parentElement.remove();
                        let countImages = document.querySelectorAll(".preview-gallery");
                        if(countImages.length <= 0){
                            document.querySelector(".previewContainerNav").style.display="none";
                            document.querySelector(".previewLabel").classList.remove("labelGalleryActive");  
                            document.querySelector(".plusIcon").style.display="flex";

                        }
                    })
                })

            } else {
                document.querySelector(".previewLabel").classList.remove("border-black");
                document.querySelector(".previewContainerNav").style.display="flex";
            }
        }

   function showPreviewPDF(event){
      if(event.target.files.length > 0){
         let names = event.target.files;
         for (let i = 0; i < names.length; i++) {

            let navItem = document.createElement("div");
            navItem.classList.add("preview-pdf", "relative", "h-full");
            navItem.innerHTML = 
            `
            <div class="relative flex flex-col gap-5 p-4 bg-white rounded-md box-border w-full overflow-hidden whitespace-nowrap text-ellipsis">
               <div class="pdf-icon text-[40px] text-center text-gray-600">
                     <i class="fa-regular fa-file-pdf"></i>
               </div>
               <div class="pdf-name whitespace-nowrap text-ellipsis overflow-hidden text-center">
                     <span class="leading-none text-md text-gray-600 font-mediumr">${names.item(i).name}</span>
               </div>
               <div class="deletePDF absolute top-10px right-10px cursor-pointer w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
                     X
               </div>
            </div>
            `

            document.querySelector(".previewContainerNavPDF").appendChild(navItem);
         }

         document.querySelector(".previewLabelPDF").classList.add("labelGalleryActive");    
         document.querySelector(".previewContainerNavPDF").style.display='flex';
         document.querySelectorAll(".preview-pdf").forEach((galleryItem)=>{
            galleryItem.style.display = "block";
         });
         
         document.querySelector(".plusIconPDF").style.display="none";

         document.querySelectorAll(".deletePDF").forEach((removePDF)=>{
            removePDF.addEventListener("click",()=>{
               removePDF.parentElement.parentElement.remove();
               let countImages = document.querySelectorAll(".preview-pdf");
               if(countImages.length <= 0){
                  document.querySelector(".previewContainerNavPDF").style.display="none";
                  document.querySelector(".previewLabelPDF").classList.remove("labelGalleryActive");  
                  document.querySelector(".plusIconPDF").style.display="flex";
               }
            })
         })
      } else {
         document.querySelector(".previewLabel").classList.remove("border-black");
         document.querySelector(".previewContainerNav").style.display="flex";
      }
   }

   function showPreviewGalleryVariation(event){
      if(event.target.files.length > 0){
         let urls = event.target.files;
         for (let i = 0; i < urls.length; i++) {
            let url = urls.item(i);

            let src = URL.createObjectURL(url);

            let navItem = document.createElement("div");
            navItem.classList.add("preview-gallery-variation", "relative", "w-1/4", "h-full");
            navItem.innerHTML = `
            <img src="${src}" id="variation_file-ip-2_preview" class="w-full h-full">
            <div class="deleteGalleryImage absolute z-30 top-10px right-10px cursor-pointer w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
               X
            </div>`

            document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[1].classList[0]}`).appendChild(navItem);
         }

         document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[0].classList[0]}`).style.display='none';
         document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[1].classList[0]}`).style.display='flex';
         document.querySelectorAll(`.${event.target.parentElement.parentElement.children[0].children[1].children[0].classList[0]}`).forEach((galleryItem)=>{
            galleryItem.style.display = "block";
         });
         
         document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[0].children[0].classList[0]}`).style.display="none";

         document.querySelectorAll(".deleteGalleryImage").forEach((removeGalleryImage)=>{
            removeGalleryImage.addEventListener("click",()=>{
               removeGalleryImage.parentElement.remove();
               if(document.querySelectorAll(`.${event.target.parentElement.parentElement.children[0].children[1].children[0]}`) != null){
                  document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[1].classList[0]}`).style.display="none";
                  document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[0].classList[0]}`).style.display='flex';
                  document.querySelector(`.${event.target.parentElement.parentElement.children[0].children[0].children[0].classList[0]}`).style.display="flex";
               }
            })
         })
      } else {
         document.querySelector(".previewLabel-variation").classList.remove("border-black");
         document.querySelector(".previewContainerNav-variation").style.display="flex";
      }
   }

   document.querySelector(".deleteImage").addEventListener("click", ()=>{
      document.getElementById("file-ip-1-preview").removeAttribute("src");
      document.querySelector(".preview").style.display="none";
      document.querySelector(".mainImageLabel").style.display = "flex";
   })

   if(! document.querySelector("[name='stock_local']").value == '' &&  document.querySelector("[name='stock_local']").value > 0 ) {
      document.querySelector(".inStockButton").classList.replace("hidden", "flex");
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else if(! document.querySelector("[name='supplier_stock']").value == '' &&  document.querySelector("[name='supplier_stock']").value > 0) {
      document.querySelector(".inStockButton").classList.replace("hidden", "flex");
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else {
      document.querySelector(".agotedButton").classList.replace("hidden", "flex");
      document.querySelector(".inStockButton").classList.replace("flex", "hidden");
   }

   if(! document.querySelector("[name='supplier_stock']").value == '' &&  document.querySelector("[name='supplier_stock']").value > 0 ) {
      document.querySelector(".inStockButton").classList.replace("hidden", "flex");
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else if(! document.querySelector("[name='stock_local']").value == '' &&  document.querySelector("[name='stock_local']").value > 0 ) {
      document.querySelector(".inStockButton").classList.replace("hidden", "flex");
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else {
      document.querySelector(".agotedButton").classList.replace("hidden", "flex");
      document.querySelector(".inStockButton").classList.replace("flex", "hidden");
   }

   document.querySelector("[name='stock_local']").addEventListener("change", ()=>{
      if(! document.querySelector("[name='stock_local']").value == '' &&  document.querySelector("[name='stock_local']").value > 0 ) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else if(! document.querySelector("[name='supplier_stock']").value == '' &&  document.querySelector("[name='supplier_stock']").value > 0) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else {
         document.querySelector(".agotedButton").classList.replace("hidden", "flex");
         document.querySelector(".inStockButton").classList.replace("flex", "hidden");
      }
   })

   document.querySelector("[name='supplier_stock']").addEventListener("change", ()=>{
      if(! document.querySelector("[name='supplier_stock']").value == '' &&  document.querySelector("[name='supplier_stock']").value > 0 ) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else if(! document.querySelector("[name='stock_local']").value == '' &&  document.querySelector("[name='stock_local']").value > 0 ) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else {
         document.querySelector(".agotedButton").classList.replace("hidden", "flex");
         document.querySelector(".inStockButton").classList.replace("flex", "hidden");
      }
   })
</script>
<style>
   .preview-pdf {
      width: 47%;
   }
   .labelGalleryActive {
      background: transparent;
      border: none;
      z-index: 55;
   }
   .deletePDF {
      z-index: 555;
      pointer-events: auto;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }
   .deleteGalleryImage {
      z-index: 555;
      pointer-events: auto;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }
   .deleteImage {
      cursor: pointer;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }
   .previewContainerNav {
      z-index: 55;
      pointer-events: none;
   }
   .previewContainerNavPDF {
      z-index: 55;
      pointer-events: none;
   }
   .variation-group {
      position: relative;
   }
   .ContainerVariation {
      position: absolute;
      top: 8px;
      left: 20px;
   }
   .accordion_variation_active img {
      transform: rotate(180deg);
      transition: .3s ease-in-out;
   }
   .panelVariations {
      padding-top: 0 !important;
      padding-bottom: 0 !important;
      max-height: 0 !important;
      height: 100% !important;
      margin-bottom: 0 !important;
      overflow: hidden;
      transition: .3s ease-in-out;
   }
   .variationPanelActive {
      padding-top: 2rem !important;
      padding-bottom: 2rem !important;
      max-height: 1000px !important;
      height: 100% !important;
      margin-bottom: 0.5rem !important;
      overflow: initial;
      transition: .3s ease-in-out;
   }
   .variationNavActive {
      background-color: #3d9266;
      color: #fff;
   }
   .Content__addVariation--bodies-body {
      display: none;
   }
   .variationBodyActive {
      display: block !important; 
   }
   .select2 {
      width: 100% !important;
   }
   .select2-selection {
      border-color: #d1d5db !important;
   }
   input[type="date"]::-webkit-inner-spin-button,
   input[type="date"]::-webkit-calendar-picker-indicator {
      -webkit-appearance: none;
      opacity: 0
   }
   input[name="product_name"]::placeholder {
      color: #3d9266 !important; 
   }
   input[name="price"]::placeholder {
      color: #d64b4b !important; 
   }
   textarea[name="short_description"]::placeholder {
      color: #000 !important; 
   }
   .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
   }

   .switch input {
      opacity: 0;
      width: 0;
      height: 0;
   }

   .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
   }

   .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
   }

   input:checked + .slider {
      background-color: #2196F3;
   }

   input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
   }

   input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
   }

   .slider.round {
      border-radius: 34px;
   }

   .slider.round:before {
      border-radius: 50%;
   }
   #container {
      width: 1000px;
      margin: 20px auto;
   }
   .ck-editor__editable[role="textbox"] {
      min-height: 200px;
   }
   .ck-content .image {
      max-width: 80%;
      margin: 20px auto;
   }
   .ck-content > blockquote,
   .ck-content > dl,
   .ck-content > dd,
   .ck-content > h1,
   .ck-content > h2,
   .ck-content > h3,
   .ck-content > h4,
   .ck-content > h5,
   .ck-content > h6,
   .ck-content > hr,
   .ck-content > figure,
   .ck-content > p,
   .ck-content > pre {
      margin: revert;
   }

   .ck-content > ol,
   .ck-content > ul {
      list-style: revert;
      margin: revert;
      padding: revert;
   }

   .ck-content > table {
      border-collapse: revert;
   }

   .ck-content > h1,
   .ck-content > h2,
   .ck-content > h3,
   .ck-content > h4,
   .ck-content > h5,
   .ck-content > h6 {
      font-size: revert;
      font-weight: revert;
   }

   #q_short_description {
      height: 300px;
   }

   #q_description {
      height: 400px;
   }
</style>
<script>
   $('#product_type').on('change', function(e){
      if (this.value === 'simple') {
         $('#price').show();
         $('#label_price').show();
      }
      if (this.value === 'variable') {
         $('#price').hide();
         $('#label_price').hide();
      }
   });

   $('#guardar').submit(function() {   

      debugger;
      
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      let sku = $('#sku').val();

      if(sku === null || sku === '') {
         $('#dialog-modal .modal-body p').text('Debe introducir el Sku!');
         dialogModal.show();
         return false;
      }

      $.ajax({
         type: 'POST',
         url: "{{route('exist_product')}}",
         data: { 
            _token: '{{ csrf_token() }}',
            'sku': sku, 
            'name': name
         },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            if(response==='1') {
               $('#dialog-modal .modal-body p').text('El Sku ya existe!');
               dialogModal.show();
               return false;
            }

            $('#products_store').submit();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status) {
            console.log(xhr + ' ' + status);
         }
      });
   });

   const toolbarOptions = [
      ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
      ['blockquote', 'code-block'],
      ['link', 'image', 'video', 'formula'],

      [{ 'header': 1 }, { 'header': 2 }],               // custom button values
      [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
      [{ 'script': 'sub'}, { 'script': 'super' }],      // superscript/subscript
      [{ 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
      [{ 'direction': 'rtl' }],                         // text direction

      [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown
      [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

      [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
      [{ 'font': [] }],
      [{ 'align': [] }],

      ['clean']                                         // remove formatting button
   ];

   Quill.register({
      'modules/better-table': quillBetterTable
   }, true);

   const quill_sd = new Quill('#q_short_description', {
      modules: {
         toolbar: toolbarOptions,
         'better-table': {
            operationMenu: {
               items: {
                  unmergeCells: {
                     text: 'Otro nombre para separar celdas'
                  }
               },
               color: {
                  colors: ['green', 'red', 'yellow', 'blue', 'white'],
                  text: 'Background Colors:'
               }
            }
         },
      },
      theme: 'snow',
   });
   let tableModule_sd = quill_sd.getModule('better-table')
   document.body.querySelector('#insert-table-sd').onclick = () => {
      tableModule_sd.insertTable(2, 2)
   }
   document.body.querySelector('#get-table-sd').onclick = () => {
      console.log(tableModule_sd.getTable())
   }
   function updateDeltaView (quill_sd) {
      document.body.querySelector('#delta-view-sd').innerHTML = JSON.stringify(quill_sd.getContents())
   }

   const quill_d = new Quill('#q_description', {
      modules: {
         toolbar: toolbarOptions,
         'better-table': {
            operationMenu: {
               items: {
                  unmergeCells: {
                     text: 'Otro nombre para separar celdas'
                  }
               },
               color: {
                  colors: ['green', 'red', 'yellow', 'blue', 'white'],
                  text: 'Background Colors:'
               }
            }
         },
      },
      theme: 'snow',
   });
   let tableModule_d = quill_d.getModule('better-table')
   document.body.querySelector('#insert-table-d').onclick = () => {
      tableModule_d.insertTable(2, 2)
   }
   document.body.querySelector('#get-table-d').onclick = () => {
      console.log(tableModule_d.getTable())
   }
   function updateDeltaView (quill_d) {
      document.body.querySelector('#delta-view-d').innerHTML = JSON.stringify(quill_d.getContents())
   }  
   
   $('#guardar').on('click', function() {
      $("#short_description").val(quill_sd.container.firstChild.innerHTML);
      $("#description").val(quill_d.container.firstChild.innerHTML);

      $("#formProductEdit").trigger("submit");
   });
</script>
@endsection