<div class="mb-3">
   <h5 class="lead">Ajustes</h5>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <div>
      <label for="IVA" class="mb-1 text-md mr-8">IVA</label>
   </div>
   <div>
      <select name="IVA" id="IVA" class="border border-gray-300 w-full py-1 px-3">
         <option value="21%" {{ str_replace("%", "", $product->tax_class) == '21' ? 'selected' : '' }}>General (21%)</option>
         <option value="10%" {{ str_replace("%", "", $product->tax_class) == '10' ? 'selected' : '' }}>Reducido (10%)</option>
         <option value="4%" {{ str_replace("%", "", $product->tax_class) == '4' ? 'selected' : '' }}>Superreducido (4.0%)</option>
         <option value="0%" {{ str_replace("%", "", $product->tax_class) == '0' ? 'selected' : '' }}>Sin IVA (0.0%)</option>
      </select>
   </div>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <div>
      <script>
         let initialPublishState = document.querySelector("#status").checked;
         
         document.querySelector("#status").addEventListener("change", () => {
            let publishProduct = document.querySelector("#status").checked;
            let statusField = document.querySelector("#status");

            if (publishProduct == true) {
               statusField.value = 1;
            } else {
               statusField.value = 0;
            }
         });
      </script>
   </div>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <label for="settings_brand" class="mb-1 text-md mr-8">Marca</label>
   <select name="settings_brand" id="settings_brand" class="border border-gray-300 w-full py-1 px-3">
      @foreach ($brands as $brand)
         <option value="{{ $brand->id }}" {{ $brand->id == $product->brand_id ? 'selected' : '' }}>{{ $brand->name }}</option>
      @endforeach
   </select>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <label for="seetings_supplier" class="mb-1 text-md mr-8">Proveedor</label>
   <select name="seetings_supplier" id="seetings_supplier" class="border border-gray-300 w-full py-1 px-3">
      @foreach ($suppliers as $supplier)
         <option value="{{ $supplier->id }}" {{ $supplier->id == $product->supplier_id ? 'selected' : '' }}>{{ $supplier->name }}</option>
      @endforeach
   </select>
</div>
<div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <label for="repetitive_purchase" class="mb-1 text-md mr-8">Producto de compra repetitiva</label>
   <select name="repetitive_purchase" id="repetitive_purchase" class="border border-gray-300 w-full py-1 px-3">
      <option value="1">No repetitivo</option>
      <option value="2">Mensual</option>
      <option value="3">Trimestral</option>
      <option value="4">Anual</option>
      <option value="5">Anual (Equivalente)</option>
   </select>
</div>
<div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <label for="product_variability" class="mb-1 text-md mr-8">Presentación de variedades de este producto</label>
   <select name="product_variability" id="product_variability" class="border border-gray-300 w-full py-1 px-3">
      <option value="1">Presentación por defecto</option>
      <option value="2">Presentación con desplegaables</option>
      <option value="3">Presentación en tabla</option>
      <option value="4">Presentación inteligente</option>
   </select>
</div>
<div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <div>
      <label for="new_to_date" class="mb-1 text-md mr-8">Novedad hasta</label>
   </div>
   <div>
      <input type="date" name="new_to_date" id="new_to_date" class="mb-4 w-full border border-gray-300 py-1 px-3" value="Prebonsái Pinus. Pino_MISTRAL">
   </div>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-2 gap-10 items-center mb-3 max-w-xl w-full">
   <div>
      <label for="cash_on_delivery" class="mb-1 text-md mr-8">Acepta pago contrareembolso</label>
   </div>
   <div>
      <label class="switch">
         <input type="checkbox" name="cash_on_delivery" id="cash_on_delivery" value="{{ $additional_field->cash_on_delivery }}"
               {{ $additional_field->cash_on_delivery == 1 ? 'checked' : '' }}>
         <span class="slider round"></span>
      </label>
      <script>
         if (document.querySelector("input[name='cash_on_delivery']").checked) {
            document.querySelector("input[name='cash_on_delivery']").value = 1
         } else {
            document.querySelector("input[name='cash_on_delivery']").value = 0
         }
         document.querySelector("input[name='cash_on_delivery']").addEventListener("change", () => {
            if (document.querySelector("input[name='cash_on_delivery']").checked) {
               document.querySelector("input[name='cash_on_delivery']").value = 1
            } else {
               document.querySelector("input[name='cash_on_delivery']").value = 0
            }
         })
      </script>
   </div>
</div>
<div class="bodyContainer__productData--table-inputs-input grid grid-cols-4 gap-10 items-center mb-3 w-full">
   <label for="categories" class="mb-1 text-md">Categorias</label>
   <div class="col-span-3">
      <select name="categories[]" id="categories" class="border border-gray-300 w-full py-1 px-3" multiple="multiple">
         <option value="default">Seleccione una opción</option>
         @foreach ($categories as $key => $category)
         <option value="{{ $category->id }}"
            @if ($product->categories_id != null) @if (is_array($product->categories_id))
               @foreach ($product->categories_id as $product_cat_id)
                  {{ $product_cat_id == $category->id ? 'selected' : '' }}
               @endforeach
            @else
               @foreach (json_decode($product->categories_id) as $product_cat_id)
                  {{ $product_cat_id == $category->id ? 'selected' : '' }}
               @endforeach @endif
            @endif>
            {{ $category->name }}
         </option>
         @endforeach
      </select>
   </div>
</div>
<div class="bodyContainer__productData--table-inputs-input hidden grid-cols-2 gap-10 items-center max-w-xl w-full">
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
@if ($product->product_type == 'simple')
   <div class="bodyContainer__productData--table-inputs-input grid grid-cols-4 gap-10 items-center mb-3 w-full">
      <label for="min_quantity" class="mb-1 text-md mr-8">Cantidad mínima de venta</label>
      <div class="col-span-3">
         <input type="number" name="min_quantity" id="min_quantity" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional_field->min_amount }}">
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input grid grid-cols-4 gap-10 items-center mb-3 w-full">
      <label for="multiplo" class="mb-1 text-md mr-8">Múltiplo</label>
      <div class="col-span-3">
         <input type="number" name="multiplo" id="multiplo" class="border border-labelFilterBorder w-full py-1 px-3" value="{{ $additional_field->multiple }}">
      </div>
   </div>
@endif
