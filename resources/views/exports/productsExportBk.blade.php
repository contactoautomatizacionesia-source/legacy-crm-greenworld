<table>
   <thead>
      <tr>
         <th>Nombre</th>
         <th>Sku</th>
         <th>Padre</th>
         <th>Tipo</th>
         <th>Imagenes</th>
         <th>Proveedor</th>
         <th>Marca</th>
         <th>Referencia</th>
         <th>Stock Proveedor</th>
         <th>Stock Local</th>
         <th>Regular Price</th>
         <th>Sale Price</th>
         <th>Precio Coste</th>
         <th>Precio Coste Oferta</th>
         <th>Precio transporte</th>
         <th>Precio Francia</th>
         <th>Precio Francia Oferta</th>
         <th>Precio Portugal</th>
         <th>Precio Portugal Oferta</th>
         <th>Precio Belgica</th>
         <th>Precio Belgica Oferta</th>
         <th>Precio Dinamarca</th>
         <th>Precio Dinamarca Oferta</th>
         <th>Precio Irlanda</th>
         <th>Precio Irlanda Oferta</th>
         <th>Publicado</th>
      </tr>
   </thead>
   <tbody>
      @foreach ($productsJoin as $product)
         <tr>
            <td>{{ $product->name ?? null  }}</td>
            <td>{{ $product->sku ?? null }}</td>
            <td></td>
            <td>{{ $product->product_type ?? null }}</td>
            <td>{{ $product->images ?? null }}</td>
            <td>{{ $product->supplier_name ?? null }}</td>
            <td>{{ $product->brand_name ?? null }}</td>
            <td>{{ $product->additional_reference ?? null }}</td>
            @if ($product->product_type == "variable")
               <?php 
                  $variations = App\Models\Variation::where("parent_sku", $product->sku)->get();
                  if( count($variations) > 0 ){
                     $var_inventory = App\Models\Inventory::where("id", $variations[0]->inventory_id)->first();
                     $additionalField = App\Models\AdditionalField::where("id", $variations[0]->additional_id)->first();
                  }
               ?>
            @endif
            @if ($product->product_type == "simple")
               <?php 
                  $inventory = App\Models\Inventory::where("sku", $product->sku)->first();
                  $additionalField = App\Models\AdditionalField::where("id", $product->additional_id)->first();
               ?>
            @endif
            <td>{{ $additionalField->supplier_stock ?? null }}</td>
            <td>{{ $additionalField->stock_local ?? null }}</td>
            <td>{{ $inventory->regular_price ?? null }}</td>
            <td>{{ $inventory->sale_price ?? null }}</td>
            <td>{{ $inventory->precio_de_costo ?? null }}</td>
            <td>{{ $inventory->precio_de_costo_oferta ?? null }}</td>
            <td>{{ $inventory->precio_de_transporte ?? null }}</td>
            <td>{{ $inventory->_fracia_regular_price ?? null }}</td>
            <td>{{ $inventory->_fracia_sale_price ?? null }}</td>
            <td>{{ $inventory->_portugal_regular_price ?? null }}</td>
            <td>{{ $inventory->_portugal_sale_price ?? null }}</td>
            <td>{{ $inventory->_belgica_regular_price ?? null }}</td>
            <td>{{ $inventory->_belgica_sale_price ?? null }}</td>
            <td>{{ $inventory->_dinamarca_regular_price ?? null }}</td>
            <td>{{ $inventory->_dinamarca_sale_price ?? null }}</td>
            <td>{{ $inventory->_irlanda_regular_price ?? null }}</td>
            <td>{{ $inventory->_irlanda_sale_price ?? null }}</td>
            <td>{{ $product->publish == 1 ? "Si" : "No" }}</td>
         </tr>
         @if ($product->product_type == "variable")
            @foreach ($variations as $variation)
               <tr>
                  <td>{{ $variation->name ?? null  }}</td>
                  <td>{{ $variation->sku ?? null }}</td>
                  <td>{{ $variation->parent_sku }}</td>
                  <td>variation</td>
                  <td>{{ $variation->images ?? null }}</td>
                  <td>{{ $product->supplier_name ?? null }}</td>
                  <td>{{ $product->brand_name ?? null }}</td>
                  <td>{{ $var_inventory->referencia ?? null }}</td>
                  <td>{{ $additionalField->supplier_stock ?? null }}</td>
                  <td>{{ $additionalField->stock_local ?? null }}</td>
                  <td>{{ $var_inventory->regular_price ?? null }}</td>
                  <td>{{ $var_inventory->sale_price ?? null }}</td>
                  <td>{{ $var_inventory->precio_de_costo ?? null }}</td>
                  <td>{{ $var_inventory->precio_de_costo_oferta ?? null }}</td>
                  <td>{{ $var_inventory->precio_de_transporte ?? null }}</td>
                  <td>{{ $var_inventory->_fracia_regular_price ?? null }}</td>
                  <td>{{ $var_inventory->_fracia_sale_price ?? null }}</td>
                  <td>{{ $var_inventory->_portugal_regular_price ?? null }}</td>
                  <td>{{ $var_inventory->_portugal_sale_price ?? null }}</td>
                  <td>{{ $var_inventory->_belgica_regular_price ?? null }}</td>
                  <td>{{ $var_inventory->_belgica_sale_price ?? null }}</td>
                  <td>{{ $var_inventory->_dinamarca_regular_price ?? null }}</td>
                  <td>{{ $var_inventory->_dinamarca_sale_price ?? null }}</td>
                  <td>{{ $var_inventory->_irlanda_regular_price ?? null }}</td>
                  <td>{{ $var_inventory->_irlanda_sale_price ?? null }}</td>
                  <td></td>
               </tr>
            @endforeach
         @endif
      @endforeach
   </tbody>
</table>