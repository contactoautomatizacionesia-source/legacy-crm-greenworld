{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
<div class="mt-3 mb-4 d-flex">
   <h5 class="lead">Atributos</h5>
   <button class="newAttribute btn btn-sm btn-outline-dark btn-size" type="button">Añadir Atributo</button>
</div>
<div>
    <div class="container">
        <div class="SelectAnidado"></div>
    </div>
</div>
<script>
   var selectProvincia =  document.querySelector("#provincia");
   var showMunicipios = document.querySelector("#municipios");
   
   document.querySelector(".newAttribute").addEventListener("click", ()=>{
      let divContainer = document.createElement('div');
      document.querySelector(".SelectAnidado").appendChild(divContainer);

      let parentAttributeCount = document.querySelectorAll('.selectContainer');
      console.log(parentAttributeCount.length);
      divContainer.innerHTML =
      `
      <div class="selectContainer flex items-center relative">

            <div class="text-xs text-red-500 py-2 cursor-pointer removeAttributeRow absolute -top-10 right-0">
               <span> Eliminar </span>
            </div>
            
            <div class="select-box">
               <select name="provincia[]" id="provincia-${parentAttributeCount.length}">
                  <option value="default">--- Seleccione una opción ---</option>
               </select>
            </div>

            <div class="select-box municipiosSelect-${parentAttributeCount.length}">
               <select name="municipios-${parentAttributeCount.length}[]" id="municipios-${parentAttributeCount.length}" multiple="multiple">
               </select>
            </div>

            <div class="px-6 flex-items-center usedForVariation">
               <input type="checkbox" name="usedForVariation" id="usedForVariation" class="w-5 h-5" />
               <label style="line-height: 1;" for="" class="text-md text-gray-700 ml-2"> Para Variacion </label>
            </div>

      </div>
      `;
      (async function getAttribute (){
            const res = await fetch('/api/attributes');
            const data = await res.json();
            console.log(data);
            data.forEach((attribute) => {
               let mainOptions = document.createElement("option");
               mainOptions.innerHTML = `${attribute.name}`;
               mainOptions.setAttribute("value", attribute.id);
               document.querySelector(`#provincia-${parentAttributeCount.length}`).appendChild(mainOptions);
            })
      })();
      
      $(`#provincia-${parentAttributeCount.length}`).select2();
      $(`#provincia-${parentAttributeCount.length}`).on('select2:select', function (e) {
            document.querySelector(`.municipiosSelect-${parentAttributeCount.length}`).classList.add("showSelect2");
               $(`select#municipios-${parentAttributeCount.length}`).empty();
               const getAttributesValues = async () => {
                  const res = await fetch(`/api/attributes/${document.querySelector(`select#provincia-${parentAttributeCount.length}`).value}`);
                  const dataValues = await res.json();
                  console.log(dataValues);
                  dataValues.attribute_values.forEach((attributeValues) => {
                        let municipiosOption = document.createElement("option");
                        municipiosOption.innerHTML = `${attributeValues.value}`;
                        municipiosOption.setAttribute("value", attributeValues.value);

                        document.querySelector(`#municipios-${parentAttributeCount.length}`).appendChild(municipiosOption);
                  })
               }
               getAttributesValues();
               $(`#municipios-${parentAttributeCount.length}`).select2();
      });

      let checkboxNode = document.querySelectorAll(".usedForVariation")
      checkboxNode.forEach((variation)=>{
            variation.addEventListener("click", ()=>{
               if(variation.children[0].checked) {
                  variation.parentElement.classList.add("attributesVariations");
               } else {
                  variation.parentElement.classList.remove("attributesVariations");
               }
            })
      })
   })
</script>
<style>
    * {
    margin: 0;
    padding: 0;
    }
    body {
        font-family: 'Poppins', sans-serif;
    }
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0px 15px;
    }
    .selectContainer .select-box select {
        height: 32px;
        overflow: hidden;
    }
    .removeAttributeRow {
        display: none;
    }
    .showRemoveRow {
        display: flex !important;
    }
    .section-title {
        text-align: center;
    }
    .section-title h1 {
        font-size: 32px;
        font-weight: 500;
    }
    .selectContainer {
        display: grid;
        grid-template-columns: 1fr 1fr 200px;
        gap: 30px;
        margin-top: 40px;
    }
    .select-box select {
        width: 100%;
        padding: 10px 15px;
        font-size: 18px;
        font-weight: 500;
    }
    .municipiosSelect {
        opacity: 0;
        visibility: hidden;
        transition: .3s ease-in-out;
    }
    .showSelect2 {
        opacity: 1;
        visibility: initial;
        transition: .3s ease-in-out;
    }
</style>