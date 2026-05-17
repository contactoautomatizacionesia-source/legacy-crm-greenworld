<div class="mt-3 mb-4 d-flex">
   <h5 class="lead">Datos Internos</h5>
   <button class="newFieldInternalData btn btn-sm btn-outline-dark btn-size ml-auto" type="button">Agregar Campo</button>
</div>
<div class="internalData__fieldsContainer mt-[50px]">
   @if ($product->internal_data)
      @foreach (json_decode($product->internal_data)[0]->internal_data as $key => $item)
         <div class="internalData__fieldsContainer--field flex items-center gap-4 mt-[40px] w-full relative">
            <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
            <div class="internalData__fieldsContainer--field-label w-[35%]">
               <input type="text" name="internal_data_input_label[]" id="internal_data_input_label" class="border w-full border-gray-300 py-1 px-3" value="{{ $key }}">
            </div>
            <div class="internalData__fieldsContainer--field-input w-[65%]">
               <input type="text" name="internal_data_input_input[]" id="internal_data_input_input" class="border w-full border-gray-300 py-1 px-3" value="{{ $item }}">
            </div>
         </div>
      @endforeach
   @endif
</div>
<script>
   let removeRowsInternalData1 = document.querySelectorAll(".removeItem");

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

      $('.internalData__fieldsContainer').append(newLine);
      removeRowsIntDat(document.querySelectorAll(".removeItem"));
   })

   function newFieldInternalDataVariation(variation_id)
   {
      let newLine = document.createElement("div");
      newLine.classList.add("internalData__fieldsContainer--field", "flex", "items-center", "gap-4", "mt-[40px]", "w-full", "relative");
      newLine.innerHTML = `
         <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
         <div class="internalData__fieldsContainer--field-label w-[35%]">
            <input type="text" name="internal_data_input_label_` + variation_id + `[]" id="internal_data_input_label_var" class="border w-full border-gray-300 py-1 px-3">
         </div>
         <div class="internalData__fieldsContainer--field-input w-[65%]">
            <input type="text" name="internal_data_input_input_` + variation_id + `[]" id="internal_data_input_input_var" class="border w-full border-gray-300 py-1 px-3">
         </div>
      `;
      $('.internalData__fieldsContainer-' + variation_id).append(newLine);
      removeRowsIntDat(document.querySelectorAll(".removeItem"));
   }

   removeRowsIntDat(document.querySelectorAll(".removeItem"))

   function removeRowsIntDat(removeRowsInternalData1) {
      removeRowsInternalData1.forEach((internalData)=>{
         internalData.addEventListener("click", ()=>{
            internalData.parentElement.remove();
         })
      })
   }

</script>
