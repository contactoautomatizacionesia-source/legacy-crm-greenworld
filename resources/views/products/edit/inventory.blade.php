<div class="mt-3 mb-4">
   <h5 class="lead">Inventario</h5>
</div>
<div class="grid grid-cols-2 gap-6 pb-3">
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="weight" class="mb-1 text-md mr-8">Peso</label>
      </div>
      <div class="flex items-center w-full">
         <input type="text" step="0,01" name="weight" id="weight" placeholder="0,00" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $product->weight }}">
         <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Kg</span>
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="length" class="mb-1 text-md">Longitud</label>
      <?php
         $decodedDimensions = null;                                 
         if ($decoded = json_decode($dimensions)) {
            if (is_array($decoded)) {
               $decodedDimensions = $decoded[0];
            }
         }
      ?>
      <input type="text" name="length" id="length" class="border border-labelFilterBorder w-full py-1 px-3"
         value="{{ isset($decodedDimensions->longitud) ? $decodedDimensions->longitud : '' }}">
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="width" class="mb-1 text-md">Anchura</label>
      <input type="text" name="width" id="width" class="border border-labelFilterBorder w-full py-1 px-3"
         value="{{ isset($decodedDimensions->anchura) ? $decodedDimensions->anchura : '' }}">
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="height" class="mb-1 text-md">Altura</label>
      <input type="text" name="height" id="height" class="border border-labelFilterBorder w-full py-1 px-3"
         value="{{ isset($decodedDimensions->altura) ? $decodedDimensions->altura : '' }}">
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="volumen" class="mb-1 text-md mr-8">Volumen</label>
      </div>
      <div class="flex items-center w-full">
         <input type="number" name="volumen" id="volumen" class="border border-labelFilterBorder w-full py-1 px-3"
               value="{{ $additional_field->volume }}">
         <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">m³</span>
      </div>
   </div>
   <div
      class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2 w-full">
         <label for="barcode" class="mb-1 text-md mr-8">Código de barra</label>
      </div>
      <div class="w-full">
         <input type="number" name="barcode" id="barcode" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional_field->barcode }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="referencia" class="mb-1 text-md mr-8">Referencia</label>
      </div>
      <div class="flex items-center w-full">
         <input type="text" name="referencia" id="referencia" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $product->inventory->referencia }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start max-w-xl w-full">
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
   <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start max-w-xl w-full">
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
   <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="shipping_group_free" class="mb-1 text-md mr-8">Grupos de zonas de envíos gratis</label>
      </div>
      <div class="w-full">
         <select name="shipping_group_free" id="shipping_group_free"
               class="border border-gray-300 w-full py-1 px-3">
               <option value="1">------</option>
               <option value="2">Grupo básico</option>
               <option value="3">Grupo extendido 1</option>
               <option value="4">Grupo extendido 2</option>
         </select>
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="supplier_units" class="mb-1 text-md mr-8">Unidades de compra proveedor</label>
      </div>
      <div class="w-full">
         <input type="number" name="supplier_units" id="supplier_units" class="border border-labelFilterBorder w-full py-1 px-3"
            value="{{ $additional_field->supplier_purchase_units }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="shipping_class" class="mb-1 text-md mr-8">Clase de envio</label>
      </div>
      <div class="flex items-center w-full">
         <input type="text" name="shipping_class" id="shipping_class" class="border border-labelFilterBorder w-full py-1 px-3"
               value="{{ $product->shipping_class }}">
      </div>
   </div>
</div>

<div class="mt-3 mb-4"><h6 class="lead">Gestión de Stock</h6></div>

<div class="grid grid-cols-2 gap-6 pb-3">
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start w-full mb-3">
      <div class="mb-2 w-full">
         <label for="management_type" class="mb-1 text-md mr-8">Tipo de gestión del stock</label>
      </div>
      <div class="w-full">
         <select name="management_type" id="management_type" class="border border-gray-300 w-full py-1 px-3">
            <option value="1" {{ $additional_field->type_management_stock == '1' ? 'selected' : '' }}>Gestión por defecto de la empresa</option>
            <option value="2" {{ $additional_field->type_management_stock == '2' ? 'selected' : '' }}>No usar gestión de stock</option>
            <option value="3" {{ $additional_field->type_management_stock == '3' ? 'selected' : '' }}>No vender si no hay stock (Propio o del proveedor)</option>
            <option value="4" {{ $additional_field->type_management_stock == '4' ? 'selected' : '' }}>No vender si no hay stock (Propio)</option>
            <option value="5" {{ $additional_field->type_management_stock == '5' ? 'selected' : '' }}>El pedido se puede atrasar</option>
         </select>
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="days_without_stock" class="mb-1 text-md mr-8">Plazo de entrega sin stock</label>
      </div>
      <div class="flex items-center w-full">
         <input type="number" name="days_without_stock" id="days_without_stock" class="border border-labelFilterBorder w-full py-1 px-3"
               value="{{ $additional_field->delivery_place_out_stock }}">
         <span class="border border-labelFilterBorder w-full py-1 px-3 bg-labelFilterBG w-fit border-l-0">Días</span>
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="supplier_stock" class="mb-1 text-md">Stock del Proveedor</label>
      </div>
      <div class="w-full">
         <input type="number" name="supplier_stock" id="supplier_stock" class="border border-labelFilterBorder w-full py-1 px-3" 
         value="{{ $additional_field->supplier_stock }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="ubication" class="mb-1 text-md">Ubicación</label>
      </div>
      <div class="w-full">
         <input type="text" name="ubication" id="ubication" class="border border-labelFilterBorder w-full py-1 px-3">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input hidden flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="internal_id" class="mb-1 text-md mr-8">ID Interno</label>
      </div>
      <div class="w-full">
         <input type="number" name="internal_id" id="internal_id" class="border border-labelFilterBorder w-full py-1 px-3">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="stock_local" class="mb-1 text-md">Stock en Tienda</label>
      </div>
      <div class="w-full">
         <input type="number" name="stock_local" id="stock_local" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional_field->stock_local ?? 0 }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-6">
      <label for="proxima_entrada_de_stock" class="mb-1 text-md">Proxima entrada de stock</label>
      <input type="number" name="proxima_entrada_de_stock" id="proxima_entrada_de_stock" class="border border-gray-300 py-1 px-3"
         value="{{ $additional_field->prox_stock }}">
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="date_next_stock" class="mb-1 text-md mr-8">Fecha próxima entrada stock</label>
      </div>
      <div class="flex items-center w-full">
         <input type="number" name="date_next_stock" id="date_next_stock" class="border border-labelFilterBorder w-full py-1 px-3"
               value="{{ $additional_field->date_prox_stock }}">
      </div>
   </div>
   {{-- <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="min_quantity" class="mb-1 text-md mr-8">Cantidad mínima</label>
      </div>
      <div class="flex items-center w-full">
         <input type="number" name="min_quantity" id="min_quantity" class="border border-labelFilterBorder w-full py-1 px-3"
            value="{{ $additional_field->min_amount }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col justify-start items-start max-w-xl w-full">
      <div class="mb-2">
         <label for="max_quantity" class="mb-1 text-md mr-8">Cantidad máxima</label>
      </div>
      <div class="flex items-center w-full">
         <input type="number" name="min_quantity" id="min_quantity" class="border border-labelFilterBorder w-full py-1 px-3"
            value="{{ $additional_field->max_quantity }}">
      </div>
   </div> --}}
</div>