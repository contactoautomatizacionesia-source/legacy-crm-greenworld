<table>
   <thead>
      <tr>
         @foreach ($export_config['product'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
         @foreach ($export_config['supplier'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
         @foreach ($export_config['brand'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
         @foreach ($export_config['variation'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
         @foreach ($export_config['inventory'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
         @foreach ($export_config['additionalFields'] as $item)
            <th>{{ $item['name'] }}</th>
         @endforeach
      </tr>
   </thead>
   <tbody>
      @foreach ($productsJoin as $product)
         <?php 
            $supplier = json_decode(App\Models\Supplier::where("id", $product['supplier_id'])->first(), true);
            $brand = json_decode(App\Models\Brand::where("id", $product['brand_id'])->first(), true);
         ?>
         <tr>
            @foreach( $export_config['product'] as $key => $item )
               @if( $key!==2 ) 
                  @if( is_array($product[$item['column']]) )
                     @if( count($product[$item['column']])>0 )
                        <td>{{ $product[$item['column']][0] ?? null  }}</td>   
                     @else
                        <td></td>
                     @endif
                  @else
                     @if( is_array(json_decode($product[$item['column']])) )
                        @if( json_decode($product[$item['column']])>0 )
                           <td>{{ $product[$item['column']][0] ?? null  }}</td>
                        @else
                           <td></td>
                        @endif
                     @else
                        <td>{{ $product[$item['column']] ?? null  }}</td>
                     @endif
                  @endif
               @else 
                  <td></td>
               @endif
            @endforeach
            @foreach ($export_config['supplier'] as $item)
               <td>{{ $supplier[$item['column']] ?? null }}</td>
            @endforeach
            @foreach ($export_config['brand'] as $item)
               <td>{{ $brand[$item['column']] ?? null }}</td>
            @endforeach
            @if ($product['product_type'] == "variable")
               <?php 
                  $variations = json_decode(App\Models\Variation::where("parent_sku", $product['sku'])->get(), true);
                  if( count($variations) > 0 ){
                     $var_inventory = json_decode(App\Models\Inventory::where("id", $variations[0]['inventory_id'])->first(), true);
                     $additionalField = json_decode(App\Models\AdditionalField::where("id", $variations[0]['additional_id'])->first(), true);
                  }
               ?>
            @endif
            @if ($product['product_type'] == "simple")
               <?php 
                  $inventory = json_decode(App\Models\Inventory::where("sku", $product['sku'])->first(), true);
                  $additionalField = json_decode(App\Models\AdditionalField::where("id", $product['additional_id'])->first(), true);
               ?>
            @endif
            @foreach ($export_config['additionalFields'] as $item)
               <td>{{ $additionalField[$item['column']] ?? null }}</td>
            @endforeach
            @foreach ($export_config['inventory'] as $item)
               <td>{{ $inventory[$item['column']] ?? null }}</td>
            @endforeach
         </tr>
         @if ($product['product_type'] == "variable")
            @foreach ($variations as $variation)
               <tr>
                  @foreach ($export_config['variation'] as $item)
                     @if( $key!==3 )
                        <td>{{ json_encode($variation[$item['column']]) ?? null  }}</td>
                     @else
                        <td>variation</td>
                     @endif
                  @endforeach
                  @foreach ($export_config['additionalFields'] as $item)
                     <td>{{ $additionalField[$item['column']] ?? null }}</td>
                  @endforeach
                  @foreach ($export_config['inventory'] as $item)
                     <td>{{ $var_inventory[$item['column']] ?? null }}</td>
                  @endforeach
                  <td></td>
               </tr>
            @endforeach
         @endif
      @endforeach
   </tbody>
</table>
