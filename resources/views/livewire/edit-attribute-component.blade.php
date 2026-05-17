<?php 
   $attributes_product = App\Models\Product::find($product->id)->attributes;
   $attributes = App\Models\Attribute::all();

   $attributes_names = [];
   $product = App\Models\Product::find($product->id);
   $attributes_values_arrays = [];
?>
<div class="mt-3 mb-3 d-flex">
   <h5 class="lead">Atributos</h5>
</div>
<div>
   @if ($product->product_type = 'variable')
      @php
         $variation_attrs = App\Models\Variation::where('parent_sku', $product->sku)->get(); 
      @endphp
      <div class="container" id="selectContainer">
         @foreach ($variation_attrs as $key_2 => $product_variation) 
            <div id="pv_{{$product_variation->sku}}" class="px-0">
               @php
                  $product_variation_attributes = json_decode($product_variation->variations, true);
               @endphp
               @if(isset($product_variation_attributes))
                  <hr class="mt-3 mb-3">
                  <div class="d-flex">
                     <h6 class="bold text-muted">
                        <i class="fa fa-minus"></i> Sku: <strong>{{$product_variation->sku}}</strong>  -  Nombre: <strong>{{$product_variation->name}}</strong>
                     </h6>
                     <button id="add_attr" type="button" onclick="addAttribute('{{$product_variation->sku}}')" class="btn btn-outline-primary btn-sm mr-9 border-0 ml-auto">
                        Agregar <i class="fa fa-plus"></i>
                     </button>
                  </div>
                  @foreach ($product_variation_attributes[0]["variation"] as $key => $atribute_array)
                     <div class="row mt-1" id="attr_{{$key}}">
                        <div class="col-md-3">
                           <select name="name_attr[]" id="name-{{$key_2}}" class="form-control form-control-sm">
                              @foreach ($attributes as $attrib)
                                 @if(trim($attrib['name']) === trim($atribute_array['name']))
                                    <option selected value="{{$attrib['id']}}">{{$attrib['name']}}</option>    
                                 @else
                                    <option value="{{$attrib['id']}}">{{$attrib['name']}}</option> 
                                 @endif
                              @endforeach
                           </select>
                        </div>
                        <div class="col-md-6">
                           <input type="text" name="value_attr[]" id="value-{{$key_2}}" value="{{$atribute_array['value']}}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2">
                           <input readonly type="text" name="var_sku[]" id="varSku-{{$key_2}}" value="{{$product_variation->sku}}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-1 d-flex">
                           <button type="button" onclick="delAttribute('{{$product_variation->sku}}', {{$key}})" class="btn btn-outline-danger btn-sm ml-auto border-0">
                              <i class="fa fa-trash"></i>
                           </button>
                        </div>
                     </div> 
                  @endforeach
               @endif
            </div>
         @endforeach
      </div>
   @endif
</div>
<script>

   function addAttribute(sku) {
      let key = document.querySelectorAll('#pv_'+sku.toString());

      $('#pv_'+sku.toString()).append(`
         <div class="row mt-1" id="attr_`+key.length+`">
            <div class="col-md-3">
               <select name="name_attr[]" id="name-`+key.length+`" class="form-control form-control-sm">
                  @foreach ($attributes as $attrib)
                     <option value="{{$attrib['id']}}">{{$attrib['name']}}</option> 
                  @endforeach
               </select>
            </div>
            <div class="col-md-6">
               <input type="text" name="value_attr[]" id="value-`+key.length+`" value="" class="form-control form-control-sm">
            </div>
            <div class="col-md-2">
               <input readonly type="text" name="var_sku[]" id="varSku-`+key.length+`" value="`+sku+`" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 text-right">
               <button type="button" onclick="delAttribute('`+sku+`',`+key.length+`)" class="btn btn-outline-danger btn-sm border">
                  <i class="fa fa-trash"></i>
               </button>
            </div>
         </div>
      `);
   }

   function delAttribute(sku, id) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

      if (confirm("Desea eliminar el atributo?") == true) {
         loadingModal.show();
         $('#pv_'+sku.toString()+' #attr_'+id.toString()).remove();
         loadingModal.hide();
      }
   }

</script>
