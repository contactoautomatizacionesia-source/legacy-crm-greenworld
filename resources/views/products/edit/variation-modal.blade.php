<div class="modal fade" id="addVariationModal" tabindex="-1" aria-labelledby="addVariationModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header bg-mundoVerdeGreen text-white lead">
            <h5 class="modal-title" id="addVariationModalLabel">Nueva variación</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <form>
               <nav>
                  <div class="nav nav-tabs" id="nav-tab" role="tablist">
                     <button class="nav-link active" id="nav-name-tab" data-toggle="tab" data-target="#nav-name" type="button" role="tab" aria-controls="nav-name" aria-selected="true">Descripción</button>
                     <button class="nav-link" id="nav-prices-tab" data-toggle="tab" data-target="#nav-prices" type="button" role="tab" aria-controls="nav-prices" aria-selected="false">Precios</button>
                     <button class="nav-link" id="nav-inventary-tab" data-toggle="tab" data-target="#nav-inventary" type="button" role="tab" aria-controls="nav-inventary" aria-selected="false">Inventario</button>
                     <button class="nav-link" id="nav-images-tab" data-toggle="tab" data-target="#nav-images" type="button" role="tab" aria-controls="nav-images" aria-selected="false">Imagenes</button>
                  </div>
               </nav>
               <div class="tab-content border-left border-right border-bottom" id="nav-tabContent">

                  <div class="tab-pane fade p-3 show active" id="nav-name" role="tabpanel" aria-labelledby="nav-name-tab">
                     <div class="bodyContainer__productData--item flex flex-col mb-3">
                        <input type="text" name="variation_product_name[]" id="variation_product_name" class="form-control" placeholder="Ingrese el nombre para el producto">
                     </div>
                     <div class="bodyContainer__productData--table-inputs-input flex flex-col">
                        <textarea name="short_description_variation[]" id="short_description_variation" rows="5" class="form-control" placeholder="Descripción corta"></textarea>
                     </div>
                  </div>                  

                  <div class="tab-pane fade p-3" id="nav-prices" role="tabpanel" aria-labelledby="nav-prices-tab">
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="cost_price">Precio Coste</label>
                           <input type="text" name="variation_cost_price[]" id="cost_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="precio_de_costo_oferta">Precio Coste Oferta</label>
                           <input type="text" name="variation_precio_de_costo_oferta[]" id="precio_de_costo_oferta" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="cost_price">Gastos Gestion</label>
                           <input type="text" name="variation_gestion_cost[]" id="gestion_cost" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="transport_price">Precio Transporte</label>
                           <input type="text" name="variation_transport_price[]" id="transport_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="regular_price">Precio Regular</label>
                           <input type="text" name="variation_regular_price[]" id="regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="sale_price">Precio Oferta</label>
                           <input type="text" name="variation_sale_price[]" id="sale_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="_francia_regular_price">Francia Precio</label>
                           <input type="text" name="variation_francia_regular_price[]" id="_francia_regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="_francia_sale_price">Francia Precio Oferta</label>
                           <input type="text" name="variation_francia_sale_price[]" id="_francia_sale_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="_portugal_regular_price">Portugal Precio</label>
                           <input type="text" name="variation_portugal_regular_price[]" id="_portugal_regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="_portugal_sale_price">Portugal Precio Oferta</label>
                           <input type="text" name="variation_portugal_sale_price[]" id="_portugal_sale_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="_belgica_regular_price">Belgica Precio</label>
                           <input type="text" name="variation_belgica_regular_price[]" id="_belgica_regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="_belgica_sale_price">Belgica Precio Oferta</label>
                           <input type="text" name="variation_belgica_sale_price[]" id="_belgica_sale_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="_dinamarca_regular_price">Dinamarca Precio</label>
                           <input type="text" name="variation_dinamarca_regular_price[]" id="_dinamarca_regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="_dinamarca_sale_price">Dinamarca Precio Oferta</label>
                           <input type="text" name="variation_dinamarca_sale_price[]" id="_dinamarca_sale_price" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="_irlanda_regular_price">Irlanda Precio</label>
                           <input type="text" name="variation_irlanda_regular_price[]" id="_irlanda_regular_price" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="_irlanda_sale_price">Irlanda Precio Oferta</label>
                           <input type="text" name="variation_irlanda_sale_price[]" id="_irlanda_sale_price" class="form-control">
                        </div>
                     </div>
                  </div>

                  <div class="tab-pane fade p-3" id="nav-inventary" role="tabpanel" aria-labelledby="nav-inventary-tab">
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_sku">SKU</label>
                           <input type="text" name="variation_sku[]" id="variation_sku" class="border border-labelFilterBorder w-full py-1 px-3 mt-1 rounded-md">
                        </div>
                        <div class="form-group col">
                           <label for="variation_weight">Peso</label>
                           <div class="input-group mb-3">
                              <input type="number" name="variation_weight[]" id="variation_weight" class="form-control" aria-describedby="variation-weight">
                              <div class="input-group-append">
                                 <span class="input-group-text" id="variation-weight">Kg</span>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_length">Longitud</label>
                           <input type="text" name="variation_length[]" id="variation_length" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="variation_width">Anchura</label>
                           <input type="text" name="variation_width[]" id="variation_width" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_height" class="mb-1 text-md">Altura</label>
                           <input type="text" name="variation_height[]" id="variation_height" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="variation_volumen">Volumen</label>
                           <div class="input-group mb-3">
                              <input type="number" name="variation_volumen[]" id="variation_volumen" class="form-control">
                              <div class="input-group-append">
                                 <span class="input-group-text">m³</span>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_barcode">Código de barra</label>
                           <input type="text" name="variation_barcode[]" id="variation_barcode" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="variation_reference">Referencia</label>
                           <input type="text" name="variation_reference[]" id="variation_reference" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_supplier_units">Unidades de compra proveedor</label>
                           <input type="number" name="variation_supplier_units[]" id="variation_supplier_units" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="variation_shipping_class">Clase de envio</label>
                           <input type="text" name="variation_shipping_class[]" id="variation_shipping_class" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_management_type">Tipo de gestión del stock</label>
                           <select name="variation_management_type[]" id="variation_management_type" class="form-control">
                              <option value="1">Gestión por defecto de la empresa</option>
                              <option value="1">No usar gestión de stock</option>
                              <option value="1">No vender si no hay stock (Propio o del proveedor)</option>
                              <option value="1">No vender si no hay stock (Propio)</option>
                              <option value="1">El pedido se puede atrasar</option>
                           </select>
                        </div>
                        <div class="form-group col">
                           <label for="variation_days_without_stock">Plazo de entrega sin stock</label>
                           <div class="input-group mb-3">
                              <input type="number" name="variation_days_without_stock[]" id="variation_days_without_stock" class="form-control">
                              <div class="input-group-append">
                                 <span class="input-group-text">Días</span>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_supplier_stock">Stock del Proveedor</label>
                           <input type="number" name="variation_supplier_stock[]" id="variation_supplier_stock" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="stock_local">Stock</label>
                           <input type="text" name="variation_stock[]" id="variation_stock" class="form-control">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="form-group col">
                           <label for="variation_proxima_entrada_de_stock">Proxima entrada de stock</label>
                           <input type="text" name="variation_proxima_entrada_de_stock[]" id="variation_proxima_entrada_de_stock" class="form-control">
                        </div>
                        <div class="form-group col">
                           <label for="variation_date_next_stock">Fecha próxima entrada stock</label>
                           <input type="number" name="variation_date_next_stock[]" id="variation_date_next_stock" class="form-control">
                        </div>
                     </div>
                  </div>

                  <div class="tab-pane fade p-3" id="nav-images" role="tabpanel" aria-labelledby="nav-images-tab">
                     <div class="w-full relative h-70px">
                        <label for="variation_file-ip-image-${counter}" class="previewLabel-variation-${counter} relative z-20 p-4 box-border flex items-center justify-center h-70px w-full h-full border border-black bg-white cursor-pointer">
                           <span class="plusIcon-variation w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
                              <img class="w-30px" src="/images/plus.png" alt="">
                           </span>
                        </label>
                     </div>
                     <div class="addVariation__bodies--body-inputContainer w-full grid grid-cols-1">
                        <input type="file" name="variation_gallery[]" id="variation_file-ip-image-${counter}" class="appearance-none opacity-0 invisible" multiple onchange="showPreviewGalleryVariation(event);">
                     </div>
                  </div>

               </div>
            </form>
            <script>
               function showPreview(event) {
                     if(event.target.files.length > 0){
                        let src = URL.createObjectURL(event.target.files[0]);
                        let preview = document.getElementById("file-ip-1-preview");
                        preview.src = src;
                        document.querySelector(".preview").style.display = "block";
                        document.querySelector(".mainImageLabel").style.display = "none";
                     } 
               }

               function showPreviewGallery(event) {
                  if(event.target.files.length > 0){
                     let urls = event.target.files;
                     for (let i = 0; i < urls.length; i++) {
                        let url = urls.item(i);
                        let src = URL.createObjectURL(url);

                        let navItem = document.createElement("div");
                        navItem.classList.add("preview-gallery", "relative", "w-1/4", "h-full");
                        navItem.innerHTML = `
                           <img src="${src}" id="file-ip-1-preview-gallery" class="w-full h-full">
                           <div class="deleteGalleryImage absolute top-10px right-10px cursor-pointer w-25px h-25px flex items-center font-bold justify-center border border-gray-600 text-gray-600 rounded-full">
                              X
                           </div>
                        `
                        document.querySelector(".previewContainerNav").appendChild(navItem);
                     }

                     document.querySelector(".previewLabel").classList.add("labelGalleryActive");    
                     document.querySelector(".previewContainerNav").style.display='flex';
                     document.querySelectorAll(".preview-gallery").forEach((galleryItem)=>{
                        galleryItem.style.display = "block";
                     });
                     
                     document.querySelector(".plusIcon").style.display="none";

                     document.querySelectorAll(".deleteGalleryImage").forEach((removeGalleryImage)=>{
                        removeGalleryImage.addEventListener("click",()=>{
                           removeGalleryImage.parentElement.remove();
                           let countImages = document.querySelectorAll(".preview-gallery");
                           if(countImages.length <= 0){
                              document.querySelector(".previewContainerNav").style.display="none";
                              document.querySelector(".previewLabel").classList.remove("labelGalleryActive");  
                              document.querySelector(".plusIcon").style.display="flex";

                           }
                        })
                     })

                  } else {
                     document.querySelector(".previewLabel").classList.remove("border-black");
                     document.querySelector(".previewContainerNav").style.display="flex";
                  }
               }
            </script>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary btn-sm btn-size" data-dismiss="modal">
               Cerrar <i class="fa fa-window-close"></i> 
            </button>
            <button type="button" class="btn btn-success btn-sm btn-size">
               Guardar <i class="fa fa-save"></i> 
            </button>
         </div>
      </div>
   </div>
</div>