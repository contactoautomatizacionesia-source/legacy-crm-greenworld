@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
      <h1 class="lead">Crear Marca</h1>
      <a href="{{ route('brands.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form action="{{ route('brands.store') }}" method="POST">
         @csrf
         
         <div class="bg-white rounded shadow-sm px-3 py-3 mb-3">
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="brand_name">Nombre Público</label>
               <div class="col-sm-10">
                  <input type="text" name="name" id="name" class="form-control form-control-sm">
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="brand_slug">Slug</label>
               <div class="col-sm-10">
                  <input type="text" name="slug" id="slug" class="form-control form-control-sm">
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="logistic_group">Grupo logistico</label>
               <div class="col-sm-10">
                  <div class="form-group">
                     <select class="form-control" id="logistic_group" name="logistic_group">
                        @foreach($logistic_groups as $value)
                           <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                     </select>
                  </div>
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label">Visible</label>
               <div class="col-sm-10">
                  <label class="switch">
                     <input type="checkbox" name="publish" id="publish">
                     <span class="slider round"></span>
                  </label>
                  <script>
                     let publishTag = document.querySelector("#publish_brand").checked;
                     document.querySelector("#publish_brand").value = publishTag;
                     document.querySelector("#publish_brand").addEventListener("change", ()=>{
                        let publishTag = document.querySelector("#publish_brand").checked;
                        document.querySelector("#publish_brand").value = publishTag;
                     })
                  </script>
               </div>
            </div>
            <div class="d-flex">
               <button type="submit" class="btn btn-sm btn-outline-success btn-size mr-auto">Guardar</button>
            </div>
         </div>
         <div class="bg-white rounded shadow-sm pb-3">
            <div class="d-flex p-3">
               <button type="button" class="addCountryBrand btn btn-sm btn-outline-secondary btn-size ml-auto">Agregar País <i class="fa fa-plus"></i></button>
            </div>
            <table class="min-w-full brandsTableContries">
               <thead class="bg-success text-white">
                  <tr>
                     <th scope="col" class="py-2 text-center">#</th>
                     <th scope="col" class="py-2 col-2 text-center">Pais</th>
                     <th scope="col" class="py-2 col-1 text-center">Entrega</th>
                     <th scope="col" class="py-2 col-1 text-center">Final de entrega</th>
                     <th scope="col" class="py-2 col-1 text-center">Entrega 2</th>
                     <th scope="col" class="py-2 col-1 text-center">Final de entrega 2</th>
                     <th scope="col" class="py-2 col-1 text-center">Entrega 3</th>
                     <th scope="col" class="py-2 col-1 text-center">Final de Entrega 3</th>
                     <th scope="col" class="py-2 col-2 text-center">Información de envío</th>
                     <th scope="col" class="py-2 col-1 text-center">Restricción</th>
                     <th scope="col" class="py-2 text-center">...</th>
                  </tr>
               </thead>
               <tbody></tbody>
            </table>
         </div>
      </form>
   </div>
</div>

<script>

   document.querySelector(".addCountryBrand").addEventListener("click", ()=>{
      let newTR = document.createElement("tr");
      newTR.classList.add("border-b-8", "border-white", "relative");
      newTR.innerHTML = `
         <input type="hidden" name="countries[]" />
         <td class="whitespace-nowrap rounded-l-full py-3 text-sm">
            <span class="w-full"><i class="fa fa-minus"></i></span>
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <select name="brand_country_table[]" id="country_table" class="form-control form-control-sm">
               <option>Seleccione</option>
               @foreach(App\Models\Country::where('view_menu', 1)->get() as $country)
                  <option value="{{$country->code}}">{{$country->name}}</option>
               @endforeach
            </select>
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_2_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_2_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_3_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_3_table[]" id="delivery_day_table" class="form-control form-control-sm text-center"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="shipping_information_table[]" id="delivery_day_table" class="form-control form-control-sm"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="restriction[]" id="delivery_day_table" class="form-control form-control-sm"> 
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm text-center">
            <a class="text-xs text-red-600 cursor-pointer deleteTableCountriesRow"><i class="far fa-trash-alt"></i></a>
         </td>
      `;

      document.querySelector(".brandsTableContries tbody").appendChild(newTR);
      document.querySelectorAll(".deleteTableCountriesRow").forEach((removeRow)=>{
         removeRow.addEventListener("click", ()=>{
            removeRow.parentElement.parentElement.remove()
         })
      })

      sliders = document.querySelectorAll("#is_visible");
      sliderValue(sliders);
   })

   function sliderValue(sliders) {
      sliders.forEach((visible)=>{
         visible.addEventListener("change", ()=>{
            visible.value = visible.checked;
            console.log(visible.value);
         })
      })
   }

</script>
@endsection