<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
    .create {
        display: flex;
        justify-content: end;
    }
    .create button {
        max-width: 150px; 
    }
</style>
<div>
    {{-- Because she competes with no one, no one can compete with her. --}}
    <div class="create">
        <button class="newAttribute px-4 py-2 rounded mb-4 bg-gray-800 text-white text-md font-medium max-w-xs w-full" type="button">Crear Attributo</button>
    </div>
    <div class="createSelects_container">

        <div class="parentNewAttribute"> 
            <div class="flex items-center justify-end text-md text-gray-700 py-2 cursor-pointer removeAttributeRow">
                <span> x </span>
            </div>
            <div class="grid grid-cols-2 gap-3 attribute"> 

                <div class="flex flex-col mb-4">
                    <label for="attribute" class="mb-1 text-md">Atributo</label>
                    <select wire:model="selectedAttribute" name="attribute" id="attribute" class="border border-gray-300 py-1 px-3 text-md">
                        <option value="">Seleccionar</option>
                        @foreach ($attributes as $attribute)
                            <option value="{{$attribute->id}}">{{$attribute->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col mb-4">
                    <label for="attribute_value" class="mb-1 text-md">Opciones</label>
                    <select wire:model="attribute_value" name="attribute_values[]" id="attribute_value" multiple="multiple"  class="border border-gray-300 py-1 px-3 text-md">
                        <option selected="selected" value="">Debes selecionar un attributo</option>
                    </select>
                </div>

            </div>
        </div>
        
    </div>
</div>
<input type="hidden" name="attribues" id="attribues" value="">
<script>
    document.querySelector(".newAttribute").addEventListener("click", ()=>{
        let divContainer = document.createElement('div');
        divContainer.classList.add("parentNewAttribute")
        divContainer.innerHTML =
        `
        <div class="flex items-center justify-end text-md text-gray-700 py-2 cursor-pointer removeAttributeRow">
            <span> x </span>
        </div>
        <div class="grid grid-cols-2 gap-3 attribute"> 

            <div class="flex flex-col mb-4">
                <label for="attribute" class="mb-1 text-md">Atributo</label>
                <select wire:model="selectedAttribute" name="attribute" id="attribute" class="border border-gray-300 py-1 px-3 text-md">
                    <option value="">Seleccionar</option>
                    @foreach ($attributes as $attribute)
                        <option value="{{$attribute->id}}">{{$attribute->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col mb-4">
                <label for="attribute_value" class="mb-1 text-md">Opciones</label>
                <select wire:model="attribute_value" name="attribute_values[]" id="attribute_value" multiple="multiple"  class="border border-gray-300 py-1 px-3 text-md">
                    <option selected="selected" value="">Debes selecionar un attributo</option>
                </select>
            </div>

        </div>
        `
        document.querySelector(".createSelects_container").appendChild(divContainer);

        let parentAttributeCount = document.querySelectorAll('.parentNewAttribute');
        console.log(parentAttributeCount.length)
        
        parentAttributeCount.forEach((parentAttribute)=>{
            let removeRow = parentAttribute.firstChild.nextSibling;
            removeRow.addEventListener("click", ()=>{
                removeRow.parentElement.remove();

                let parentAttributeCount = document.querySelectorAll('.parentNewAttribute');

                if(parentAttributeCount.length > 1) {
                    document.querySelectorAll(".removeAttributeRow").forEach((removeAttributeRow)=>{
                        removeAttributeRow.addEventListener("click", ()=>{
                        })
                        removeAttributeRow.classList.add("showRemoveRow");
                    })
                } else {
                    document.querySelectorAll(".removeAttributeRow").forEach((removeAttributeRow)=>{
                        removeAttributeRow.classList.remove("showRemoveRow");
                    })
                }

                console.log(parentAttributeCount.length)
            })
        })
            if(parentAttributeCount.length > 1) {
                document.querySelectorAll(".removeAttributeRow").forEach((removeAttributeRow)=>{
                    removeAttributeRow.addEventListener("click", ()=>{
                    })
                    removeAttributeRow.classList.add("showRemoveRow");
                })
            } else {
                document.querySelectorAll(".removeAttributeRow").forEach((removeAttributeRow)=>{
                    removeAttributeRow.classList.remove("showRemoveRow");
                })
            }

    })
    $(document).ready(function() {
        $('#attribute').select2();
        $('#attribute_value').select2({
            // tags: true,
        });
    });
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
    
    // document.querySelector("#attribute_value").value = "davison";
</script>
<style>
    .removeAttributeRow {
        display: none;
    }
    .showRemoveRow {
        display: flex !important;
    }
</style>
