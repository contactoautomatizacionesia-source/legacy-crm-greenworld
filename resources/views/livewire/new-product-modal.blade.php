<div class="modal fade" id="newProductModal" tabindex="-1" role="dialog" data-backdrop="static" aria-labelledby="newProductModalLabel" aria-labelledby="newProductModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg" role="document">
     <div class="modal-content pr-0">
       <div class="modal-header bg-success text-white lead py-2">
         <h5 class="modal-title" id="newProductModalLabel">Nuevo Producto</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
       </div>
       <div class="modal-body pr-0 text-muted">
          <div class="col-md-12 row pr-0">
             <div class="col-md-12 row mb-3">
                <label class="col-3 pl-0" for="categoria_id">Categoría</label>
                <div class="input-group col-8 input-group-sm">
                   <select name="categoria_id" class="form-select" id="categoria_id" value data-placeholder="Categorias" required>
                      <option class=" text-gray-300"><span class="text-gray-100">Seleccione</span></option>
                      @foreach ($categories as $row)
                         <option value="{{ $row['id'] }}">{{ $row['name'] }}</option>
                      @endforeach
                   </select>
                   <div class="invalid-feedback">Seleccione la categoría</div>
                </div>
             </div>
             <div class="col-md-6 input-group-sm mb-3">
                <div class="row">
                   <label class="col-3 pl-0" for="search-prod">Productos: </label>
                   <div class="col-9 mb-1 pr-0">
                      <input type="text" class="form-control text-sm" id="search-prod" placeholder="Buscar producto">
                   </div>
                   <div class="input-group border text-sm col-12 p-0" data-target="#tableProduct" data-offset="0" style="height: 300px; max-height: 300px; overflow-y: scroll; overflow-x: hidden;">
                      <table id="tableProduct" class="w-100 pl-0">
                         <tbody class="pl-0"></tbody>
                      </table>
                   </div>
                </div>
             </div>
             <div class="col-md-6 input-group-sm mb-3">
                <div class="row pl-3">
                   <label class="col-3 pl-0" for="search-var">Variaciones: </label>
                   <div class="col-9 mb-1 pr-0">
                      <input type="text" class="form-control text-sm" id="search-var" placeholder="Buscar variación">
                   </div>
                   <div class="input-group border text-sm p-0" data-target="#tableVariations" data-offset="0" style="height: 300px; max-height: 300px; overflow-y: scroll; overflow-x: hidden;">
                      <table id="tableVariations" class="w-100 pl-0">
                         <tbody class="pl-0"></tbody>
                      </table>
                   </div>
                </div>
             </div>
             <form action="{{ route('new-item-order-ecommerce') }}" method="POST" class="p-0">
                @csrf
                <div class="container p-0">
                   <div class="row p-0">
                      <div class="form-group row col-12">
                         <label for="name" class="col-form-label col-2">Nombre:</label>
                         <div class="col-10 p-0">
                            <input type="text" class="form-control input-group-sm" name="name" id="name" readonly>
                         </div>
                      </div>
                      <div class="form-group row col-6 pr-0">
                         <label for="var_sku" class="col-form-label col-4">Sku:</label>
                         <div class="col-8 p-0">
                            <input type="text" class="form-control" name="var_sku" id="var_sku" readonly>
                         </div>
                      </div>
                      <div class="form-group row col-3 pr-2">
                         <label for="qty" class="col-form-label col-7 px-6">Cantidad:</label>
                         <div class="col-5 p-0">
                            <input type="number" class="form-control" name="qty" id="qty">
                         </div>
                      </div>
                      <div class="form-group row col-3 pr-0">
                         <label for="price" class="col-form-label col-5">Precio:</label>
                         <div class="col-7 p-0">
                            <input type="text" class="form-control" name="price" id="price" min="0" step="1000000.05" readonly>
                         </div>
                      </div>
                   </div>
                </div>
                <hr class="mb-3">
                <input type="hidden" name="order_id" id="order_id" value="{{ $order->id }}">
                <input type="hidden" name="sku" id="sku">
                <input type="hidden" name="variations_id" id="variations_id">
                <input type="hidden" name="images" id="images">
                <button type="button" class="btn btn-secondary btn-sm btn-size" data-dismiss="modal">Cerrar <i class="fa fa-arrow-circle-left"></i></button>
                <button id="btnSave" type="submit" class="btn btn-outline-success btn-sm disabled btn-size">Guardar <i class="fa fa-save ml-1"></i></button>
             </form>
             <script type="text/javascript">
 
                $('#categoria_id').select2({
                   theme: "bootstrap-5",
                   containerCssClass: "select2--small",
                   dropdownCssClass: "select2--small"
                } );
 
                $('#categoria_id').on('change', function(event){
                   list_product_order_html(this);
                });
 
                function list_product_order_html(obj) {
                   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
                   var _token = $('meta[name="csrf-token"]').attr('content');
                   var category_id = obj.value;
                   $.ajax({
                      type: 'GET',
                      url: '/list-product-order-html',
                      data: { _token: _token, category_id: category_id },
                      beforeSend: function () {
                         loadingModal.show();
                      },
                      success: function (html) {
                        $('#tableVariations tbody').empty();
                        $('#tableProduct tbody').empty();
                        $('#tableProduct tbody').append(html);
                        $('#btnSave').addClass('disabled');
                      },
                      complete: function () {
                         loadingModal.hide();
                      },
                      error: function (xhr, status) {
                         console.log(xhr + ' ' + status);
                      }
                   });
                }
 
                function list_variations_product_order_html(parent_sku, variation_id) {
                   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
                   var _token = $('meta[name="csrf-token"]').attr('content');
                   $.ajax({
                      type: 'GET',
                      url: '/list-variations-product-order-html',
                      data: { _token: _token, variation_id: variation_id, parent_sku: parent_sku },
                      beforeSend: function () {
                         loadingModal.show();
                      },
                      success: function (html) {
                         $('#tableVariations tbody').empty();
                         $('#tableVariations tbody').append(html);
                      },
                      complete: function () {
                         loadingModal.hide();
                      },
                      error: function (xhr, status) {
                         console.log(xhr + ' ' + status);
                      }
                   });
                }
 
                function marcar(){
                   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
                   loadingModal.show();
 
                   var prod_sku = $('.prod_sku').html();
                   var prod_name = $('.prod_name').html();
                   var var_sku = $('.var_sku').html();
                   var var_name = $('.var_name').html();
                   var var_stock = $('.var_stock').html();
                   var var_price = $('.var_price').html();
                   var var_id = $('.variations_id').val();
                   var var_images = $('#var_images').attr('src');
 
                   $('#name').val(prod_name);
                   $('#var_sku').val(var_sku);
                   $('#qty').val(1);
                   $('#price').val(var_price);
                   $('#variations_id').val(var_id);
                   $('#sku').val(prod_sku);
                   $('#images').val(var_images);
                   $('#btnSave').removeClass('disabled');
 
                   loadingModal.hide();
                }
 
                $(document).ready(function(){
                   $("#search-prod").keyup(function(){
                      _this = this;
                      $.each($("#tableProduct tbody tr"), function() {
                         if($(this).text().toLowerCase().indexOf($(_this).val().toLowerCase()) === -1)
                            $(this).hide();
                         else
                            $(this).show();
                      });
                   });
                });
 
                $(document).ready(function(){
                   $("#search-var").keyup(function(){
                      _this = this;
                      $.each($("#tableVariations tbody tr"), function() {
                         if($(this).text().toLowerCase().indexOf($(_this).val().toLowerCase()) === -1)
                            $(this).hide();
                         else
                            $(this).show();
                      });
                   });
                });
             
             </script>
          </div>
       </div>
     </div>
   </div>
 </div>
 