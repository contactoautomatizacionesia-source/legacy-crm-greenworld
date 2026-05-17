@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h1 class="lead">Envío de Promociones</h1>
      <a href="{{ route('shipping_promotions.index') }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Volver al listado <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>

   @if ($operation==='edit')
      <div class="px-3 pt-3 pb-3 bg-white shadow-md rounded-md mx-6 my-3">
         <div class="d-flex">
            <h4 class="text-lg font-normal">Testeo:</h4>
            <div class="input-group input-group-sm col-7 ml-auto pr-0">
               <input id="test_email" type="email" class="form-control border border-gray-600" placeholder="Email testing" aria-label="Email testing" aria-describedby="btn-test">
               <div class="input-group-append">
                  <button id="btn-test" type="button" class="btn btn-outline-secondary px-5" data-toggle="tooltip" data-placement="top" title="Email Testing">
                     Testear <i class="fas fa-envelope-open"></i>
                  </button>
               </div>
            </div>
         </div>
      </div>
      <div class="px-3 pt-3 pb-3 bg-white shadow-md rounded-md mx-6 my-3 hidden">
         <div class="d-flex">
            <h4 class="text-lg font-normal mr-3">Publicación:</h4>
            <div class="row col-4 mr-3">
               <label class="col-form-label col-7" for="date_brevo">Fecha de publicación:</label>
               <div class="col-5">
                  <input type="text" id="date_brevo" name="date_brevo" value="{{ date_format(date_create($shipping_promotion->date_brevo), 'd/m/Y') }}" readonly class="form-control form-control-sm text-center bg-white" aria-describedby="date_brevo">
               </div>
            </div>
            <div class="row col-4 mr-3">
               <label for="col-form-label col-6" for="status_brevo">Estatus de publicación:</label>
               <div class="col-6">
                  <label class="switch">
                     <input type="checkbox" data-id="{{$shipping_promotion->id}}" data-status="{{$shipping_promotion->status_brevo}}" class="publish_brand" name="status_brevo" id="status_brevo" {{ intval($shipping_promotion->status_brevo) === 1  ? 'checked' : '' }}>
                     <span class="slider round"></span>
                  </label>
               </div>
            </div>
            <button id="btn-public-brevo" type="button" class="btn btn-size btn-outline-dark ml-auto" data-toggle="tooltip" data-placement="top" title="Enviar a Brevo">
               Publicar Brevo <i class='fas fa-bold'></i>
            </button>
         </div>
      </div>
   @endif

   <div class="px-3 pt-3 pb-2 bg-white shadow-md rounded-md mx-6 my-3">
      <form action="/shipping_promotions{{ $operation==='edit' ? '/'.$shipping_promotion->id:'' }}" method="POST">
         @csrf
         @if ($operation==='edit')
            @method('PUT')
            <input type="hidden" name="id" id="id" value="{{$shipping_promotion->id ?? ''}}">    
         @endif
         <div class="form-group d-flex mb-6">
            <h4 class="text-lg font-normal lead">Crear promoción.</h4>
            <button type="submit" class="btn btn-sm btn-size btn-success ml-auto" data-toggle="tooltip" data-placement="top" title="Guardar">
               Guardar <i class="fa fa-save"></i>
            </button>
         </div>
         <hr class="mb-6">
         <div class="form-row mb-6">
            <label for="status_brevo" class="col-sm-3 col-form-label text-right">Activada: </label>
            <div class="col-sm-3">
               <label class="switch">
                  <input type="checkbox" data-id="{{$shipping_promotion->id ?? ''}}" data-status="{{$shipping_promotion->status_brevo ?? ''}}" class="publish_brand" name="status_brevo" id="status_brevo" {{ isset($shipping_promotion->status_brevo) ? ($shipping_promotion->status_brevo===1  ? 'checked':'') :'' }}>
                  <span class="slider round"></span>
               </label>
            </div>
         </div>
         @if ($operation==='edit')
            <div class="form-row mb-6">
               <label for="created_at" class="col-sm-3 col-form-label text-right">Creada: </label>
               <div class="col-sm-2">
                  <input type="date" id="created_at" value="{{Illuminate\Support\Carbon::parse($shipping_promotion->created_at)->format('Y-m-d')}}" class="form-control" readonly>
               </div>
            </div>
         @endif
         <div class="form-row mb-6">
            <label for="date_scheduled" class="col-sm-3 col-form-label text-right">Programada: </label>
            <div class="col-sm-2">
               <input type="date" name="date_scheduled" id="date_scheduled" value="{{$shipping_promotion->scheduled_date ?? ''}}" class="form-control">
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="flash_product" class="col-sm-3 col-form-label text-right">Asunto: </label>
            <div class="col-sm-9">
               <textarea class="form-control" name="subject" id="subject" rows="2">{{$shipping_promotion->subject ?? ''}}</textarea>
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="template" class="col-sm-3 col-form-label text-right">Plantilla: </label>
            <div class="col-sm-9">
               <select id="template" name="template" class="form-control text-muted" required>
                  <option value="null">Seleccione plantilla</option>
                  @foreach ($templates as $template)
                     @if (isset($shipping_promotion))
                        @if ($template->id===intval($shipping_promotion->template))
                           <option selected value="{{$template->id}}">{{$template->name}}</option>
                        @else
                           <option value="{{$template->id}}">{{$template->name}}</option>
                        @endif
                     @else
                        <option value="{{$template->id}}">{{$template->name}}</option>
                     @endif
                  @endforeach
               </select>
            </div>
         </div>
         <div class="form-row mb-3">
            <label for="promotional_code" class="col-sm-3 col-form-label text-right">Cupones: </label>
            <div class="col-sm-9">
               <select name="promotionalCode[]" id="promotional_code" class="promotional_code form-control border rounded border-gray-300 box-border" multiple>
                  <option value="null">Seleccione el cupon</option>
                  <?php 
                     $coupons = App\Models\Coupon::get();
                  ?>
                  @if ($coupons)
                     @foreach ($coupons as $coupon)
                        @if (isset($shipping_promotion))
                           @php
                              $promotion_code = $shipping_promotion->promotion_code!==null ? json_decode($shipping_promotion->promotion_code, true) : [];
                           @endphp
                           @if (in_array(strval($coupon->id), $promotion_code))
                              <option selected value="{{ $coupon->id }}">{{$coupon->code}}</option>
                           @else
                              <option value="{{ $coupon->id }}">{{$coupon->code}}</option> 
                           @endif
                        @else
                           <option value="{{ $coupon->id }}">{{$coupon->code}}</option> 
                        @endif
                     @endforeach
                  @endif
               </select>
            </div>
         </div>
         <hr class="mb-3">
         <div class="form-row mb-6">
            <label for="border_color" class="col-sm-3 col-form-label text-right">Color borde: </label>
            <div class="col-sm-2">
               <input type="text" name="border_color" id="border_color" value="{{$shipping_promotion->border_color ?? '#6eb356'}}" onchange="change_color()" class="form-control">
            </div>
            <div id="bg_color" class="col-sm-1 rounded" style="background-color: {{$shipping_promotion->border_color ?? '#6eb356'}};"></div>
         </div>
         <div class="form-row mb-6">
            <label for="font_color_product" class="col-sm-3 col-form-label text-right">Color fuente: </label>
            <div class="col-sm-2">
               <input type="text" name="font_color_product" id="font_color_product" value="{{$shipping_promotion->font_color_product ?? '#000000'}}" onchange="change_color_font_product()" class="form-control">
            </div>
            <div id="bg_font_color_product" class="col-sm-1 rounded" style="background-color: {{$shipping_promotion->font_color_product ?? '#000000'}};"></div>
         </div>
         <div class="form-row mb-6">
            <label for="button_color_product" class="col-sm-3 col-form-label text-right">Color botón: </label>
            <div class="col-sm-2">
               <input type="text" name="button_color_product" id="button_color_product" value="{{$shipping_promotion->button_color_product ?? '#000000'}}" onchange="change_color_button_product()" class="form-control">
            </div>
            <div id="bg_button_color_product" class="col-sm-1 rounded" style="background-color: {{$shipping_promotion->button_color_product ?? '#000000'}};"></div>
         </div>
         <div class="form-row mb-3">
            <label for="flash_product" class="col-sm-3 col-form-label text-right">Productos: </label>
            <div class="col-sm-9">
               <select name="flashProduct[]" id="flash_product" class="product_flash_select form-control border border-gray-300 box-border" multiple>
                  <?php 
                     $products = App\Models\Product::get();
                  ?>
                  @if ($products)
                     @foreach ($products as $product)
                        @if (isset($shipping_promotion))
                           @php
                              $flash_products = $shipping_promotion->flash_products!==null ? json_decode($shipping_promotion->flash_products, true) : [];
                           @endphp
                           @if (in_array(strval($product->id), $flash_products))
                              <option selected value="{{ $product->id }}">{{$product->name}}</option>
                           @else
                              <option value="{{ $product->id }}">{{$product->name}}</option>
                           @endif
                        @else
                           <option value="{{ $product->id }}">{{$product->name}}</option>
                        @endif
                     @endforeach
                  @endif
               </select>
            </div>
         </div>
         <hr class="mb-3">
         <div class="form-row mb-6">
            <label for="articles_blog" class="col-sm-3 col-form-label text-right">Articulos blog: </label>
            <div class="col-sm-9">
               <select name="articlesBlog[]" id="articles_blog" class="articles_blog form-control border border-gray-300 box-border" multiple>
                  <?php 
                     $blogs = App\Models\Blog::get();
                  ?>
                  @if ($blogs)
                     @foreach ($blogs as $blog)
                        @if (isset($shipping_promotion))
                           @php
                              $articles_blog = $shipping_promotion->articles_blog!==null ? json_decode($shipping_promotion->articles_blog, true) : [];
                           @endphp
                           @if (in_array(strval($blog->id), $articles_blog))
                              <option selected value="{{ $blog->id }}">{{$blog->name}}</option>
                           @else
                              <option value="{{ $blog->id }}">{{$blog->name}}</option>
                           @endif
                        @else
                           <option value="{{ $blog->id }}">{{$blog->name}}</option>
                        @endif
                     @endforeach
                  @endif
               </select>
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="selections" class="col-sm-3 col-form-label text-right">Selección: </label>
            <div class="col-sm-9">
               <select name="selections[]" id="selections" class="selections form-control border border-gray-100 box-border" multiple>
                  <?php 
                     $selections = App\Models\Selection::get();
                  ?>
                  @if ($selections)
                     @foreach ($selections as $selection)
                        @if (isset($shipping_promotion))
                           @php
                              $selections_ = $shipping_promotion->selections!==null ? json_decode($shipping_promotion->selections, true) : [];
                           @endphp
                           @if (in_array(strval($selection->id), $selections_))
                              <option selected value="{{ $selection->id }}">{{$selection->title}}</option>
                           @else
                              <option value="{{ $selection->id }}">{{$selection->title}}</option>
                           @endif
                        @else
                           <option value="{{ $selection->id }}">{{$selection->title}}</option>
                        @endif
                     @endforeach
                  @endif
               </select>
            </div>
         </div>

         <h4 class="text-lg font-medium mb-1 lead">Incluir clientes que...</h2>
         <hr class="mb-6">
         <div class="form-row mb-6">
            <label for="professionals" class="col-sm-3 col-form-label text-right">Son profesionales: </label>
            <div class="col-sm-9">
               <select name="professionals" id="professionals" class="border form-control border-gray-300 box-border">
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->allow_professionals==='-' ? 'selected' : '') : ''}} value="-">-</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->allow_professionals==='1' ? 'selected' : '') : ''}} value="1">Sí</option>
               </select>
               <p class="text-xs text-gray-400 mt-1">Sólo se incluirán los clientes que tengan activo el campo 'Es profesional'en la ficha de cliente.</p>
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="groups" class="col-sm-3 col-form-label text-right">Pertenece a algunos de los grupos:</label>
            <div class="col-sm-9">
               <select name="groups" id="groups" class="border form-control border-gray-300 box-border">
                  <option value="">Todos</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="1" ? 'selected' : '') : ''}} value="1">Césped</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="2" ? 'selected' : '') : ''}} value="2">Fixgrav</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="3" ? 'selected' : '') : ''}} value="3">Fitos</option>
               </select>
               <p class="text-xs text-gray-400 mt-1">Se incluirán los clientes que pertenezcan al menos a uno de los grupos seleccionados.Puedes ir a la ficha de cliente para editar los grupos a los que pertenece un usuario.</p>
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="if_bought" class="col-sm-3 col-form-label text-right">SÍ han comprado: </label>
            <div class="col-sm-9">
               <select name="ifBought" id="if_bought" class="border form-control border-gray-300 box-border">
                  <option value="">Todos los clientes</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="1" ? 'selected' : '') : ''}} value="1">Césped</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="2" ? 'selected' : '') : ''}} value="2">Fixgrav</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="3" ? 'selected' : '') : ''}} value="3">Fitos</option>
               </select>
            </div>
         </div>
         <div class="form-row mb-6">
            <label for="no_bought" class="col-sm-3 col-form-label text-right">No han comprado: </label>
            <div class="col-sm-9">
               <select name="noBought" id="no_bought" class="border form-control border-gray-300 box-border">
                  <option value="">No excluir ninguna marca</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="1" ? 'selected' : '') : ''}} value="1">Césped</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="2" ? 'selected' : '') : ''}} value="2">Fixgrav</option>
                  <option {{isset($shipping_promotion) ? ($shipping_promotion->belong_groups==="3" ? 'selected' : '') : ''}} value="3">Fitos</option>
               </select>
            </div>
         </div>
         <div class="form-row mb-6">
            <div class="col-sm-3"></div>
            <div class="col-sm-9">
               <div class="custom-control custom-switch">
                  <input type="checkbox" name="includeNoBoughtClientes" id="includeNoBoughtClientes" {{isset($shipping_promotion) ? ($shipping_promotion->allow_no_purchase=='1' ? 'checked' : '') : ''}} class="custom-control-input">
                  <label for="includeNoBoughtClientes" class="custom-control-label">Además, incluir suscriptores sin compra</label>
               </div>
            </div>
         </div>
      </form>
   </div>
</div>
<script>
   $(document).ready(function() {
      $('.promotional_code').select2();
      $('.product_flash_select').select2();
      $('.selections').select2();
      $('.articles_blog').select2();
   });
</script>
<script>
   /**
    * Test promotions email
    */
   $("#btn-test").on("click", function(event)
   {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      var test_email = $('#test_email').val();
      var id = $('#id').val();
      var _token = $('input[name="_token"]').val();

      $.ajax({
         type: 'POST',
         url: '/shipping_promotions/test_email',
         data: {
            "id" : id,
            "email" : test_email,
            "_token" : _token
         },
         beforeSend: function () {
            loadingModal.show();
         },
         success: function (response) {
            var data = JSON.parse(response);
            $('#dialog-modal .modal-body p').html(data.message);

            dialogModal.show();
         },
         complete: function () {
            loadingModal.hide();
         },
         error: function (xhr, status) {
            console.log(xhr+' '+status);
         }
      });
   });

   /**
    * Send public Brevo
    */
   $("#btn-public-brevo").on("click", function(event)
   {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var dialogModal = new bootstrap.Modal(document.getElementById('dialog-modal'));
      const sp_date = $('#date_brevo').val();
      const sp_status = $('#status_brevo').val() == 'on' ? 1 : 0;
      const sp_id = $('#id').val();

      $.ajax({
         type: 'GET',
         url: '/email_campaigns',
         data: { 
            sp_date: sp_date,
            sp_status: sp_status ,
            sp_id: sp_id,
         },
         beforeSend: function () {
            loadingModal.show();
         },
         success: function (response) 
         {
            var data = JSON.parse(response);

            $('#dialog-modal .modal-body p').html(data.message);
            dialogModal.show();
         },
         complete: function () {
            loadingModal.hide();
         },
         error: function (xhr, status) {
            console.log(xhr+' '+status);
         }
      });
   });

   function change_color() {
      $('#bg_color').css("background-color", $("#border_color").val());
   }

   function change_color_font_product() {
      $('#bg_font_color_product').css("background-color", $("#font_color_product").val());
   }

   function change_color_button_product() {
      $('#bg_button_color_product').css("background-color", $("#button_color_product").val());
   }

   document.querySelector("#promotion_code").value = "promotional_code";

   document.querySelectorAll("input[name='promotionType']").forEach((inputRadio)=>{
      inputRadio.addEventListener("click", ()=>{
         if(document.querySelector("#promotion_code").checked == true) {
            document.querySelector(".promotional_code").style.display = "flex";
            document.querySelector(".flash_product").style.display = "none";
            document.querySelector(".brand_promotion").style.display = "none";
            inputRadio.value = "promotional_code"
         } 
         if(document.querySelector("#flash_product").checked == true) {
            document.querySelector(".promotional_code").style.display = "none";
            document.querySelector(".flash_product").style.display = "flex";
            document.querySelector(".brand_promotion").style.display = "none";
            inputRadio.value = "flash_product"
         } 
         if(document.querySelector("#brand_promotion").checked == true) {
            document.querySelector(".promotional_code").style.display = "none";
            document.querySelector(".flash_product").style.display = "none";
            document.querySelector(".brand_promotion").style.display = "flex";
            inputRadio.value = "brand_promotion"
         } 
      })
   })

   let displayModals = document.querySelectorAll(".showCreateShippingModal");

   displayModals.forEach((display)=>{
      display.addEventListener("click", (e)=>{
         e.preventDefault();
         document.querySelector(".shippingModal").classList.add("shippingModalActive");
      })
   })

   document.querySelector(".closeShippingModal").addEventListener("click", ()=>{
      document.querySelector(".shippingModal").classList.remove("shippingModalActive");
   })

   let displayModalsChangeTemplate = document.querySelectorAll(".showChangeTemplateModal");

   displayModalsChangeTemplate.forEach((display)=>{
      display.addEventListener("click", (e)=>{
         e.preventDefault();
         document.querySelector(".changeTemplateModal").classList.add("shippingModalActive");
      })
   })

   document.querySelector(".closeChangeTemplateModal").addEventListener("click", ()=>{
      document.querySelector(".changeTemplateModal").classList.remove("shippingModalActive");
   })
</script>
@endsection