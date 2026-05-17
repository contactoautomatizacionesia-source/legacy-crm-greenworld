<div class="mt-0 mb-3">
   <h5 class="lead">Etiquetas de Visualización</h5>
</div>
<div style="display: none;" class="grid grid-cols-2 gap-3 mb-4">
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="product_coupon" class="mb-1 text-md">Cupón de Producto</label>
      <input type="text" wire:model="product_coupon" name="product_coupon" id="product_coupon" class="border border-gray-300 py-1 px-3" value="">
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="aditional_pricing" class="mb-1 text-md">Precios Adicionales</label>
      <input type="text" wire:model="aditional_pricing" name="aditional_pricing" id="aditional_pricing" class="border border-gray-300 py-1 px-3" value="">
   </div>
</div>
<div class="grid grid-cols-1 gap-3 mb-4">
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="labels" class="mb-1 text-md">Etiquetas</label>
      <select name="labels[]" id="labels" class="border border-gray-300 w-full py-1 px-3" multiple="multiple">
         <option value="default">Seleccione una opción</option>
         @foreach ($tags as $key => $tag)
            <option value="{{ $tag->id }}" 
               @if ($product->tags_id != null) 
                  @if (is_array($product->tags_id))
                     @foreach ($product->tags_id as $product_tag_id)
                        {{ $product_tag_id == $tag->id ? 'selected' : '' }}
                     @endforeach
                  @else
                     @foreach (json_decode($product->tags_id) as $product_tag_id)
                        {{ $product_tag_id == $tag->id ? 'selected' : '' }}
                     @endforeach @endif
               @endif>
               {{ $tag->name }}
            </option>
         @endforeach
      </select>
   </div>
</div>
