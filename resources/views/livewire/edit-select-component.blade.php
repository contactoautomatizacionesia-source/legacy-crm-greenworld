<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php 
// $product = App\Models\Product::find($_GET['product_id']);
?>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <button class="px-4 py-2 rounded mb-4 bg-gray-800 text-white text-md font-medium max-w-xs w-full" type="button">Añadir Atributo</button>
    {{-- @if ($product->attributes[0] != "")
    @foreach ($product->attributes as $key => $product_attribute)
        
        <div class="attributes_container">
            <div class="grid grid-cols-2 gap-3">
                <div class="flex flex-col mb-4">
                    <label for="attribute" class="mb-1 text-md">Atributo</label>
                    <select wire:model="selectedAttribute" name="attribute[]" id="{{$product_attribute['name']}}" class="select-attributes border border-gray-300 py-1 px-3 text-md">
                        <option value="">Seleccionar</option>
                        @foreach ($attributes as $attribute)
                            <option @if ($product_attribute['name'] == $attribute->name)
                            selected="selected"
                            @endif 
                            value="{{$attribute->id}}">{{$attribute->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col mb-4">
                    <label for="attribute_value" class="mb-1 text-md">Opciones</label>
                    <select wire:model="attribute_value" name="attribute_values[]" id="{{$product_attribute['name']}}-value" multiple="multiple"  class="select-attributes border border-gray-300 py-1 px-3 text-md">
                        @foreach ($attributes as $attribute)
                            @if ($product_attribute['name'] == $attribute->name)
                                @foreach ($attribute->attribute_values as $values)
                                    @foreach ($product_attribute['values'] as $value)
                                        @if ($value == $values->value)
                                            <option selected="selected" value="">{{$values->value}}</option>
                                        @endif
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>
        </div> --}}
    {{-- @endif --}}
    {{-- @endforeach
    @endif --}}

    
<input type="hidden" name="attribues" id="attribues" value="">
<script>
      document.querySelectorAll(".select-attributes").forEach((selectName) => {
            $(`#${selectName.id}`).select2();
            if (selectName.id == "color-value") {
                window.colors = {!! json_encode($attribute_values) !!};
                for (let index = 0; index < selectName.options.length; index++) {
                    console.log(selectName.options[index].text)   
                }
               
            }
        })
    $('#attribute').on('select2:select', function (e) {
        console.log("Attribute");
        document.querySelector("#attribute_value").innerHTML = "";
        window.data = {!! json_encode($attribute_values) !!};
        data.forEach((attribute) => {
            console.log(attribute);
            if (attribute.attribute_id == this.value) {
                let option = document.createElement("option");
                option.classList.add("attribute_class");
                option.innerText = attribute.value;
                document.querySelector("#attribute_value").appendChild(option);
            }
        })
    })
   
</script>
