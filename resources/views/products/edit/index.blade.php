@extends('template')
@section('content')
<?php
   $additional_field = App\Models\AdditionalField::where('id', $product->additional_id)->first();
   $inventory = App\Models\Inventory::where('sku', $product->sku)->first();
?>
<div class="mt-10 text-sm text-muted ms-10 me-6">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md my-3" style="margin-left: -17px; margin-right: -17px;">
      <h3 class="lead">Editar Producto</h3>
      <a href="{{route('products.index')}}" class="btn btn-light btn-sm btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
      <a href="{{ env('URL_STORE') }}/details/{{ Str::slug($product->id) }}?despublic=1" target="_blank" class="btn btn-sm btn-outline-warning btn-size ml-2">
         Ver en la página
      </a>
   </div>
   <div class="px-3 py-3 d-flex bg-white shadow-md rounded-md" style="margin-left: -16px; margin-right: -16px;">
      <h5 class="lead mr-auto ">Operaciones:</h5>
      <form action="/update_status" method="POST">
         @csrf
         
         <input name="product" type="hidden" value="{{ $product->id }}">
         @if ($product->publish === 0)
            <input name="published" type="hidden" value="1">
            <button type="submit" class="btn btn-sm btn-warning btn-size mr-1">
               Publicar <i class="fa fa-play-circle-o"></i>
            </button>
         @else
            <input name="published" type="hidden" value="0">
            <button type="submit" class="btn btn-sm btn-dark btn-size mr-1">
               Despublicar <i class="fa fa-stop-circle-o"></i>
            </button>
         @endif
      </form>
      <button id="guardar" type="button" class="btn btn-sm btn-success btn-size ml-auto mr-2">
         Guardar <i class="fa fa-save"></i>
      </button>
      <form action="{{ route('products.destroy', $product) }}" method="POST">
         @csrf
         @method('DELETE') 

         <button type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')" class="btn btn-sm btn-outline-danger btn-size">
            Eliminar <i class="fa fa-eraser"></i>
         </button>
      </form>
      @php
         $slug = \Illuminate\Support\Str::slug($product->name, '-');
         $link = 'https://mundoenverde.com/product/' . $slug;
      @endphp
   </div>
   <form id="formProductEdit" action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      
      @if($inventory->problem_price == 1)
         <div class="px-3 pt-3 pb-2 mx-6 my-3">
            <div class="alertPrices flex items-center gap-[10px]">
               <div class="alertIcon w-[25px] h-[25px] rounded-full bg-red-400 text-danger flex items-center justify-center">
                  <i class="fa-solid fa-xmark"></i>
               </div>
               <span class="text-danger">Hay errores en los precios</span>
            </div>
         </div>
      @endif

      <div class="pt-3 pb-0 bg-white mt-3 rounded-md shadow-md row px-3">

         <div class="form-row col-md-12 p-0">
            <div class="col-sm-6 text-center d-flex">
               <div id="product_type" role="alert" class="alert alert-success btn-size p-1 text-center text-uppercase mr-2">
                  {{ $product->product_type }}
               </div>
               @if ($product->product_type == 'simple')
                  @if ($additional_field->stock_local > 0 || $additional_field->supplier_stock > 0)
                     <div role="alert" class="alert alert-warning btn-size p-1 text-center text-uppercase mr-6">En Stock</div>
                  @else
                     <div role="alert" class="alert alert-danger btn-size p-1 text-center text-uppercase mr-6">Agotado</div>
                  @endif
               @endif
            </div>
            <div class="form-group col-sm-3 row text-center">
               <label for="sku" class="col-sm-2 col-form-label">SKU: </label>
               <div class="col-sm-10">
                  <input type="text" name="sku" id="sku" class="form-control-plaintext text-muted" value="{{ $product->sku }}">
               </div>
            </div>
            @if ($product->product_type === 'simple')
               <div class="form-group col-sm-3 row text-center">
                  <label for="regular_price" class="col-sm-5 col-form-label">PRECIO: </label>
                  <div class="col-sm-7">
                     <input type="text" name="regular_price" id="regular_price" class="form-control-plaintext text-muted" value="{{ old('regular_price', $product->inventory->regular_price) }}" placeholder="Precio">
                  </div>
               </div>
            @endif
         </div>

         <div class="form-row col-md-12 p-0">
            <div class="form-group col-sm-6 row">
               <label for="product_name" class="col-sm-2 col-form-label">Nombre: </label>
               <div class="col-sm-10 h-2 text-muted">
                  <input value="{{ $product->name }}" type="text" name="product_name" id="product_name" class="form-control-plaintext text-muted">
               </div>
            </div>
            <div class="form-group col-sm-6 row">
               <label for="seo" class="col-sm-1 col-form-label">SEO: </label>
               <div class="input-group col-sm-11 text-muted">
                  <div class="input-group-prepend">
                     <button class="btn btn-outline-secondary border" type="button" onclick="process_seo('{{$product->sku}}', '{{$product->name}}')" data-toggle="tooltip" data-placement="top" title="Procesar SEO">
                        <i class="fa fa-eercast"></i>
                     </button>
                  </div>                     
                  <input value="{{ $product->seo }}" type="text" name="seo" id="seo" class="form-control text-muted" aria-describedby="seoHelp">
               </div>
               <small id="seoHelp" class="form-text text-muted">Store URL: {{env('URL_STORE')}}</small>
            </div>
         </div>

         <div class="col-md-12 p-0">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
               <li class="nav-item">
                  <a class="nav-link active" id="general-tab" data-toggle="pill" href="#general" role="tab" aria-controls="home" aria-selected="true">General</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" id="settings-tab" data-toggle="pill" href="#settings" role="tab" aria-controls="settings" aria-selected="false">Ajustes</a>
               </li>
               @if ($product->product_type === 'simple')
                  <li class="nav-item">
                     <a class="nav-link" id="prices-tab" data-toggle="pill" href="#prices" role="tab" aria-controls="prices" aria-selected="false">Precios</a>
                  </li>
               @endif
               @if ($product->product_type === 'simple')
                  <li class="nav-item">
                     <a class="nav-link" id="inventory-tab" data-toggle="pill" href="#inventory" role="tab" aria-controls="inventory" aria-selected="false">Inventario</a>
                  </li>
               @endif
               @if ($product->product_type === 'variable')
                  <li class="nav-item">
                     <a class="nav-link" id="variations-tab" data-toggle="pill" href="#variations" role="tab" aria-controls="variations" aria-selected="false">Variaciones</a>
                  </li>
               @endif
               <li class="nav-item">
                  <a class="nav-link" id="tags-tab" data-toggle="pill" href="#tags" role="tab" aria-controls="tags" aria-selected="false">Etiquetas</a>
               </li>
               @if ($product->product_type === 'variable')
                  <li class="nav-item">
                     <a class="nav-link" id="attributes-tab" data-toggle="pill" href="#attributes" role="tab" aria-controls="attributes" aria-selected="false">Atributos</a>
                  </li>
               @endif
               <li class="nav-item">
                  <a class="nav-link" id="internal-data-tab" data-toggle="pill" href="#internal-data" role="tab" aria-controls="internal-data" aria-selected="false">Datos Internos</a>
               </li>
            </ul>
            <div class="tab-content border-left border-right border-bottom border-gray-100 mb-3" id="myTabContent">
               <div class="tab-pane fade show active p-3" id="general" role="tabpanel" aria-labelledby="general-tab">
                  <div class="row p-0">@include("products.edit.general")</div>
               </div>
               <div class="tab-pane fade p-3" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                  <div class="row">
                     <div class="col-md-12">@include("products.edit.settings")</div>
                  </div>
               </div>
               @if ($product->product_type === 'simple')
                  <div class="tab-pane fade p-3" id="prices" role="tabpanel" aria-labelledby="prices-tab">
                     <div class="row">
                        <div class="col-md-12">@include("products.edit.prices")</div>
                     </div>
                  </div>
               @endif
               @if ($product->product_type === 'simple')
                  <div class="tab-pane fade p-3" id="inventory" role="tabpanel" aria-labelledby="inventory-tab">
                     <div class="row">
                        <div class="col-md-12">@include("products.edit.inventory")</div>
                     </div>
                  </div>
               @endif
               @if ($product->product_type === 'variable')
                  <div class="tab-pane fade" id="variations" role="tabpanel" aria-labelledby="variations-tab">
                     <div class="row">
                        <div class="col-md-12">@include("products.edit.variations")</div>
                     </div>
                  </div>
               @endif
               <div class="tab-pane fade p-3" id="tags" role="tabpanel" aria-labelledby="tags-tab">
                  <div class="row">
                     <div class="col-md-12">@include("products.edit.tags")</div>
                  </div>
               </div>
               @if ($product->product_type === 'variable')
                  <div class="tab-pane fade p-3" id="attributes" role="tabpanel" aria-labelledby="attributes-tab">
                     <div class="row">
                        <div class="col-md-12">@include('livewire.edit-attribute-component')</div>
                     </div>
                  </div>
               @endif
               <div class="tab-pane fade p-3" id="internal-data" role="tabpanel" aria-labelledby="internal-data-tab">
                  <div class="row">
                     <div class="col-md-12">@include("products.edit.internal-data")</div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </form>
</div>
<div class="loading">
   <img src="{{ config('app.url') }}/images/loading.png" alt="">
   <span>Cargando...</span>
   <p>Esto puede demorar un poco</p>
</div>
<script>
   var removeRowsInternalData = document.querySelectorAll(".removeItem");

   document.querySelectorAll(".newFieldInternalData_variation").forEach((button) => {
      button.addEventListener("click", () => {
         let newLine = document.createElement("div");
         let variation_id = button.getAttribute("variation_id");
         newLine.classList.add("internalData__fieldsContainer--field", "flex", "items-center", "gap-4", "mt-[40px]", "w-full", "relative");
         newLine.innerHTML = `
            <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
            <div class="internalData__fieldsContainer--field-label w-[35%]">
               <input type="text" name="internal_data_input_label_var_${variation_id}[]" id="internal_data_input_label" class="border w-full border-gray-300 py-1 px-3">
            </div>
            <div class="internalData__fieldsContainer--field-input w-[65%]">
               <input type="text" name="internal_data_input_input_var_${variation_id}[]" id="internal_data_input_input" class="border w-full border-gray-300 py-1 px-3">
            </div>`;
         button.parentElement.parentElement.children[1].appendChild(newLine);

         removeRowsIntDat(document.querySelectorAll(".removeItem"));
      })
   })

   document.querySelectorAll(".newFieldInternalData").forEach((button_single) => {
      button_single.addEventListener("click", () => {
         let newLine = document.createElement("div");
         newLine.classList.add("internalData__fieldsContainer--field", "flex", "items-center", "gap-4", "mt-[40px]", "w-full", "relative");
         newLine.innerHTML = `
            <span class="removeItem text-red-500 text-[12px] absolute right-0 -top-[30px] cursor-pointer">Eliminar</span>
            <div class="internalData__fieldsContainer--field-label w-[35%]">
               <input type="text" name="internal_data_input_label[]" id="internal_data_input_label" class="border w-full border-gray-300 py-1 px-3">
            </div>
            <div class="internalData__fieldsContainer--field-input w-[65%]">
               <input type="text" name="internal_data_input_input[]" id="internal_data_input_input" class="border w-full border-gray-300 py-1 px-3">
            </div>`;
         button_single.parentElement.parentElement.children[1].appendChild(newLine);

         removeRowsIntDat(document.querySelectorAll(".removeItem"));
      })
   })

   removeRowsIntDat(document.querySelectorAll(".removeItem"))

   function removeRowsIntDat(removeRowsInternalData) {
      removeRowsInternalData.forEach((internalData) => {
         internalData.addEventListener("click", () => {
            internalData.parentElement.remove();
         })
      })
   }
</script>
<script>
   $(document).on('click', '#delete-variation', function() {
      var fila_id = $(this).data('id');
      if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
         $.ajax({
            type: "DELETE",
            url: "{{ route('delete_variation', '') }}/" + fila_id,
            data: {
               "_token": "{{ csrf_token() }}"
            },
            success: function(data) {
               window.location.reload();
            },
            error: function(data) {
               console.log('Error:', data);
            }
         });
      }
   });
   $(document).on('click', '#save_order', function() {   
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      var product_type = $('#product_type').text();
      var utilidad = 20;
      var message = '';

      if (product_type==='simple')
      {
         if (isset(cost_price_prod))
         {
            var cost_price_prod = isset($('#cost_price_prod').val()) ? $('#cost_price_prod').val() : 0;
            if (cost_price_prod > 0)
            {
               var regular_price_prod = isset($('#regular_price_prod').val()) ? $('#regular_price_prod').val() : 0;
               var sale_price_prod = isset($('#sale_price_prod').val()) ? $('#sale_price_prod').val() : 0;

               var _francia_regular_price_prod = isset($('#_francia_regular_price_prod').val()) ? $('#_francia_regular_price_prod').val() : 0;
               var _francia_sale_price_prod = isset($('#_francia_sale_price_prod').val()) ? $('#_francia_sale_price_prod').val() : 0;
               var _portugal_regular_price_prod = isset($('#_portugal_regular_price_prod').val()) ? $('#_portugal_regular_price_prod').val() : 0;
               var _portugal_sale_price_prod = isset($('#_portugal_sale_price_prod').val()) ? $('#_portugal_sale_price_prod').val() : 0;
               var _belgica_regular_price_prod = isset($('#_belgica_regular_price_prod').val()) ? $('#_belgica_regular_price_prod').val() : 0;
               var _belgica_sale_price_prod = isset($('#_belgica_sale_price_prod').val()) ? $('#_belgica_sale_price_prod').val() : 0;
               var _dinamarca_regular_price_prod = isset($('#_dinamarca_regular_price_prod').val()) ? $('#_dinamarca_regular_price_prod').val() : 0;
               var _dinamarca_sale_price_prod = isset($('#_dinamarca_sale_price_prod').val()) ? $('#_dinamarca_sale_price_prod').val() : 0;
               var _irlanda_regular_price_prod = isset($('#_irlanda_regular_price_prod').val()) ? $('#_irlanda_regular_price_prod').val() : 0;
               var _irlanda_sale_price_prod = isset($('#_irlanda_sale_price_prod').val()) ? $('#_irlanda_sale_price_prod').val() : 0;

               var precio_de_costo_oferta_prod = isset($('#precio_de_costo_oferta_prod').val()) ? $('#precio_de_costo_oferta_prod').val() : 0;
               if (precio_de_costo_oferta_prod > 0)
               {
                  precio_de_costo_oferta_prod += precio_de_costo_oferta_prod * (utilidad/100);
                  
                  if (precio_de_costo_oferta_prod > (
                     regular_price_prod || sale_price_prod || 
                     _francia_regular_price_prod || _francia_sale_price_prod ||
                     _portugal_regular_price_prod || _portugal_sale_price_prod ||
                     _belgica_regular_price_prod || _belgica_sale_price_prod ||
                     _dinamarca_regular_price_prod || _dinamarca_sale_price_prod ||
                     _irlanda_regular_price_prod || _irlanda_sale_price_prod
                  )){
                     message = 'Los precios no pueden ser menores al costo mas la utilidad!';
                  }
               } 
               else 
               {
                  cost_price_prod += cost_price_prod * (utilidad/100);

                  if (cost_price_prod > (
                     regular_price_prod || sale_price_prod ||
                     _francia_regular_price_prod || _francia_sale_price_prod ||
                     _portugal_regular_price_prod || _portugal_sale_price_prod ||
                     _belgica_regular_price_prod || _belgica_sale_price_prod || 
                     _dinamarca_regular_price_prod || _dinamarca_sale_price_prod ||
                     _irlanda_regular_price_prod || _irlanda_sale_price_prod
                  )){
                     message = 'Los precios no pueden ser menor al costo del producto mas la utilidad!';
                  }
               }

               if ((regular_price_prod || sale_price_prod) > (
                  _francia_regular_price_prod || _francia_sale_price_prod ||
                  _portugal_regular_price_prod || _portugal_sale_price_prod ||
                  _belgica_regular_price_prod || _belgica_sale_price_prod ||
                  _dinamarca_regular_price_prod || _dinamarca_sale_price_prod ||
                  _irlanda_regular_price_prod || _irlanda_sale_price_prod
               )){
                  message = 'Los precios internacionales no pueden ser menores a los precios de España!';
               }
            } else {
               message = 'El costo del producto debe ser mayor a cero!';
            }
         } else {
            message = 'Producto sin costo!';
         }
      }

      if (product_type==='variable'){
         message = 'Producto ' + product_type;
      }

      $('#dialog-modal .modal-body p').text(message);
      dialogModal.show();
   });

</script>
<script>

   $(document).ready(function() {
      $('#labels').select2();
      $('#categories').select2();
      $('#seetings_supplier').select2();
      $('#settings_brand').select2();
   });

   function showPreview(event) {
      if (event.target.files.length > 0) {
         let src = URL.createObjectURL(event.target.files[0]);
         let preview = document.getElementById("file-ip-1-preview");
         preview.src = src;
         document.querySelector(".preview").style.display = "block";
         document.querySelector(".mainImageLabel").style.display = "none";
      }
   }

   function showPreviewGallery(event) {
      if (event.target.files.length > 0) {
         let urls = event.target.files;
         for (let i = 0; i < urls.length; i++) {
            let url = urls.item(i);
            let src = URL.createObjectURL(url);
            let navItem = document.createElement("div");

            navItem.classList.add("preview-gallery", "relative", "w-1/4", "h-full");
            navItem.innerHTML =`
               <img src="${src}" id="file-ip-1-preview-gallery" class="w-full h-full">
               <div class="deleteGalleryImage absolute z-30 top-10px right-10px cursor-pointer w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
                  X
               </div>`;

            document.querySelector(".previewContainerNav").appendChild(navItem);
         }

         document.querySelector(".previewLabel").classList.add("labelGalleryActive");
         document.querySelector(".previewContainerNav").style.display = 'flex';
         document.querySelectorAll(".preview-gallery").forEach((galleryItem) => {
            galleryItem.style.display = "block";
         });

         document.querySelector(".plusIcon").style.display = "none";

         document.querySelectorAll(".deleteGalleryImage").forEach((removeGalleryImage) => {
            removeGalleryImage.addEventListener("click", () => {
               removeGalleryImage.parentElement.remove();
               let countImages = document.querySelectorAll(".preview-gallery");
               if (countImages.length <= 0) {
                  document.querySelector(".previewLabel").classList.remove("labelGalleryActive");
                  document.querySelector(".previewLabel").style.display = 'flex';
                  document.querySelector(".plusIcon").style.display = "flex";

               }
            })
         })

      } else {
         document.querySelector(".previewLabel").classList.remove("border-black");
         document.querySelector(".previewContainerNav").style.display = "flex";
      }
   }

   function clearVariationsBodies(nav) {
      document.querySelectorAll(".Content__addVariation--bodies-body").forEach((body) => {
         body.classList.remove("variationBodyActive")
      })
   }

   function clearVariationsNavs() {
      document.querySelectorAll("[variationNavFor]").forEach((nav) => {
         nav.classList.remove("variationNavActive");
      })
   }

   document.querySelectorAll("[variationNavFor]").forEach((nav) => {
      nav.addEventListener("click", () => {
         clearVariationsNavs();
         clearVariationsBodies();
         nav.classList.add("variationNavActive");
         document.querySelector(`.${nav.getAttribute("variationNavFor")}`).classList.add("variationBodyActive");
      })
   })

   if (!document.querySelector("[name='stock_local']").value == '' && document.querySelector("[name='stock_local']").value > 0) {
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else if (!document.querySelector("[name='supplier_stock']").value == '' && document.querySelector("[name='supplier_stock']").value > 0) {
      ///
   } else {
      document.querySelector(".agotedButton").classList.replace("hidden", "flex");
      document.querySelector(".inStockButton").classList.replace("flex", "hidden");
   }

   if (!document.querySelector("[name='supplier_stock']").value == '' && document.querySelector("[name='supplier_stock']").value > 0) {
      ///
   } else if (!document.querySelector("[name='stock_local']").value == '' && document.querySelector("[name='stock_local']").value > 0) {
      document.querySelector(".inStockButton").classList.replace("hidden", "flex");
      document.querySelector(".agotedButton").classList.replace("flex", "hidden");
   } else {
      document.querySelector(".agotedButton").classList.replace("hidden", "flex");
      document.querySelector(".inStockButton").classList.replace("flex", "hidden");
   }

   document.querySelector("[name='stock_local']").addEventListener("change", () => {
      if (!document.querySelector("[name='stock_local']").value == '' && document.querySelector("[name='stock_local']").value > 0) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else if (!document.querySelector("[name='supplier_stock']").value == '' && document.querySelector("[name='supplier_stock']").value > 0) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else {
         document.querySelector(".agotedButton").classList.replace("hidden", "flex");
         document.querySelector(".inStockButton").classList.replace("flex", "hidden");
      }
   })

   document.querySelector("[name='supplier_stock']").addEventListener("change", () => {
      if (!document.querySelector("[name='supplier_stock']").value == '' && document.querySelector("[name='supplier_stock']").value > 0) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else if (!document.querySelector("[name='stock_local']").value == '' && document.querySelector("[name='stock_local']").value > 0) {
         document.querySelector(".inStockButton").classList.replace("hidden", "flex");
         document.querySelector(".agotedButton").classList.replace("flex", "hidden");
      } else {
         document.querySelector(".agotedButton").classList.replace("hidden", "flex");
         document.querySelector(".inStockButton").classList.replace("flex", "hidden");
      }
   })
</script>
<style>
   .editRemoveImageGallery {
      cursor: pointer;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }

   .labelGalleryActive {
      background: transparent;
      border: none;
      z-index: 55;
   }

   .deleteGalleryImage {
      z-index: 555;
      pointer-events: auto;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }

   .deleteImage {
      cursor: pointer;
      background: #e10606;
      color: #fff;
      font-size: 14px;
      border: none;
   }

   .previewContainerNav {
      z-index: 55;
      pointer-events: none;
   }

   .variation-group {
      position: relative;
   }

   .ContainerVariation {
      position: absolute;
      top: 8px;
      left: 20px;
   }

   .accordion_variation_active img {
      transform: rotate(180deg);
      transition: .3s ease-in-out;
   }

   .panelVariations {
      padding-top: 0 !important;
      padding-bottom: 0 !important;
      max-height: 0 !important;
      height: 100% !important;
      margin-bottom: 0 !important;
      overflow: hidden;
      transition: .3s ease-in-out;
   }

   .variationPanelActive {
      padding-top: 2rem !important;
      padding-bottom: 2rem !important;
      max-height: 1000px !important;
      height: 100% !important;
      margin-bottom: 0.5rem !important;
      overflow: initial;
      transition: .3s ease-in-out;
   }

   .variationNavActive {
      background-color: #3d9266;
      color: #fff;
   }

   .Content__addVariation--bodies-body {
      display: none;
   }

   .variationBodyActive {
      display: block !important;
   }

   .select2 {
      width: 100% !important;
   }

   .select2-selection {
      border-color: #d1d5db !important;
   }

   input[type="date"]::-webkit-inner-spin-button,
   input[type="date"]::-webkit-calendar-picker-indicator {
      -webkit-appearance: none;
      opacity: 0
   }

   input[name="product_name"]::placeholder {
      color: #3d9266 !important;
   }

   input[name="price"]::placeholder {
      color: #d64b4b !important;
   }

   textarea[name="short_description"]::placeholder {
      color: #000 !important;
   }

   .switch {
      position: relative;
      display: inline-block;
      width: 60px;
      height: 34px;
   }

   /* Hide default HTML checkbox */
   .switch input {
      opacity: 0;
      width: 0;
      height: 0;
   }

   /* The slider */
   .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
   }

   .slider:before {
      position: absolute;
      content: "";
      height: 26px;
      width: 26px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
   }

   input:checked+.slider {
      background-color: #2196F3;
   }

   input:focus+.slider {
      box-shadow: 0 0 1px #2196F3;
   }

   input:checked+.slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
   }

   /* Rounded sliders */
   .slider.round {
      border-radius: 34px;
   }

   .slider.round:before {
      border-radius: 50%;
   }

   .ck-editor__editable[role="textbox"] {
      /* editing area */
      min-height: 200px;
   }

   .ck-content .image {
      /* block images */
      max-width: 80%;
      margin: 20px auto;
   }

   .ck-content>blockquote,
   .ck-content>dl,
   .ck-content>dd,
   .ck-content>h1,
   .ck-content>h2,
   .ck-content>h3,
   .ck-content>h4,
   .ck-content>h5,
   .ck-content>h6,
   .ck-content>hr,
   .ck-content>figure,
   .ck-content>p,
   .ck-content>pre {
      margin: revert;
   }

   .ck-content>ol,
   .ck-content>ul {
      list-style: revert;
      margin: revert;
      padding: revert;
   }

   .ck-content>table {
      border-collapse: revert;
   }

   .ck-content>h1,
   .ck-content>h2,
   .ck-content>h3,
   .ck-content>h4,
   .ck-content>h5,
   .ck-content>h6 {
      font-size: revert;
      font-weight: revert;
   }

   .dropzone {
      border: 2px dashed rgba(0, 0, 0, 0.3);
      background-color: transparent;
      min-height: 15vh;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      justify-content: center;
   }

   .dropzone .dz-preview.dz-image-preview {
      background: transparent !important;
   }

   .galeria-imagenes-variaciones,
   .galeria-imagenes-product {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      padding-bottom: 15px;
   }

   .galeria-imagenes-variaciones img {
      max-width: 100px;
   }

   .galeria-imagenes-product img {
      max-width: 100px;
      object-fit: cover;
      width: 75px;
      height: 65px;
      object-position: center;
   }

   .loading {
      position: fixed;
      bottom: 0;
      left: 0;
      z-index: 555;
      width: 100%;
      height: 100vh;
      overflow: hidden;
      background-color: #000;
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 25px;
      transition: .6s ease-in-out;
   }

   .loadingActive {
      display: flex;
      transition: .6s ease-in-out;
   }

   .loading img {
      max-width: 64px;
      animation-name: loading;
      animation-duration: 2s;
      animation-iteration-count: infinite;
   }

   .loading span {
      font-size: 18px;
      color: #fff;
   }

   .loading p {
      font-size: 16px;
      color: #fff;
   }

   @keyframes loading {
      0% {
         transform: rotate(360deg);
      }

      100% {
         transform: rotate(720deg);
      }
   }
</style>
<script>
   $(document).ready(function() {
      $('#guardar').on('click', function() {
         let short_description = $('#iframe_editor_sd').contents().find('.editor').val();
         let description = $('#iframe_editor_d').contents().find('.editor').val();
         $("#short_description").val(short_description);
         $("#description").val(description);
         $("#formProductEdit").trigger("submit");
      });
      $(document).on('click', '#up-position', function(){
         var variation_id = $(this).data('id');
         var position = $(this).data('position');
         var new_position = $(this).data('position-new');
         update_position(variation_id, position, new_position, 'up');
      });
      $(document).on('click', '#down-position', function(){
         var variation_id = $(this).data('id');
         var position = $(this).data('position');
         var new_position = $(this).data('position-new');
         update_position(variation_id, position, new_position, 'down');
      });
   });
   function eliminarImagen(array_key, product_id) {
      $('.loading').addClass('loadingActive');
      $.ajax({
         url: "{{ route('delete-gallery-images') }}",
         type: 'POST',
         data: {
            array_key: array_key,
            product_id: product_id,
            _token: '{{ csrf_token() }}'
         },
         success: function(response) {
            console.log('Registros borrados correctamente');
            location.reload();
         },
         error: function(jqXHR, textStatus, errorThrown) {
            alert('Error al actualizar registros');
         }
      });
   }
   function eliminarPrimaryImage(product_id) {
      $.ajax({
         url: "{{ route('delete-primary-images') }}",
         type: 'POST',
         data: {
            product_id: product_id,
            _token: '{{ csrf_token() }}'
         },
         success: function(response) {
            console.log('Registros borrados correctamente');
         },
         error: function(jqXHR, textStatus, errorThrown) {
            alert('Error al actualizar registros');
         }
      });
   }
   function eliminarPDF(array_key, product_id) {
      $('.loading').addClass('loadingActive');
      $.ajax({
         url: "{{ route('delete-gallery-pdf') }}",
         type: 'POST',
         data: {
            array_key: array_key,
            product_id: product_id,
            _token: '{{ csrf_token() }}'
         },
         success: function(response) {
            console.log('Registros borrados correctamente');
            location.reload();
         },
         error: function(jqXHR, textStatus, errorThrown) {
            alert('Error al actualizar registros');
         }
      });
   }
   function eliminarImagenVariation(array_key_var, var_id) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         url: "{{ route('delete-gallery-images-variation') }}",
         type: 'POST',
         data: {
            array_key_var: array_key_var,
            var_id: var_id,
            _token: '{{ csrf_token() }}'
         },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            console.log('Registros borrados correctamente');
            $('#img-'+array_key_var).remove();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(jqXHR, textStatus, errorThrown) {
            alert('Error al actualizar registros');
         }
      });
   }
   function process_seo(sku, name) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         type: 'POST',
         url: "{{route('process_seo')}}",
         data: { 
            'sku': sku, 
            'name': name, 
            _token: '{{ csrf_token() }}' 
         },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            $('#seo').val(response.data.url);
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status) {
            console.log(xhr + ' ' + status);
         }
      });
   }
   function update_position(variation_id, position, new_position, action){
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      $.ajax({
         type: "POST",
         url: "{{ route('variation.update.position') }}",
         data: {
            "_token": "{{ csrf_token() }}",
            "variation_id": variation_id,
            "position": position,
            "new_position": new_position,
            "action": action
         },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(data) {
            $('#variations div div').empty();
            $('#variations div div').html(data.html);
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(data) {
            console.log('Error:', data);
         }
      });
   }
</script>
@endsection
