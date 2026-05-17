<div class="col-md-12 mb-3">
   <h5 class="lead">Datos Generales</h5>
</div>
<div class="col-md-4">
   <div class="relative z-20 mb-8 h-500px">
      <div class="preview absolute top-0 left-0 w-full h-full bg-white">
         <?php 
            $prod_images = explode(',', $product->images); 
         ?>
         <img id="file-ip-1-preview" class="w-full h-full img-contain" src="{{env('URL_CRM').$prod_images[0]}}" alt="{{$product->sku}}">
      </div>
      <label for="file-ip-1" class="mainImageLabel p-4 box-border flex items-center justify-center h-500px w-full border border-black bg-white cursor-pointer">
         <span class="w-50px h-50px bg-indigo-400 rounded-full flex items-center justify-center">
            <img class="w-30px" src="/images/plus.png" alt="">
         </span>
      </label>
      <input type="file" name="featured_image" id="file-ip-1" class="appearance-none opacity-0 invisible" onchange="showPreview(event);">
   </div>
   <div class="w-full">
      @if (1 === 1)
         <div class="max-w-screen-2xl w-full mx-auto hidden">
            <div class="row max-w-full"></div>
            <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone_gallery_test">
               <input type="hidden" name="" value="">
               @csrf
            </form>
         </div>
         <script type="text/javascript">
            Dropzone.options.dropzone_gallery_test = {
               maxFilesize: 12,
               resizeQuality: 1.0,
               acceptedFiles: ".jpeg,.jpg,.png,.gif,.webp,.pdf",
               addRemoveLinks: true,
               timeout: 60000,
               removedfile: function(file) {
                  var name = file.upload.filename;
                  $.ajax({
                     headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                     },
                     type: 'DELETE',
                     url: '{{ url('library/destroy') }}',
                     data: {
                        filename: name
                     },
                     success: function(data) {
                        console.log("File has been successfully removed!!");
                     },
                     error: function(e) {
                        console.log(e);
                     }
                  });
                  var fileRef;
                  return (fileRef = file.previewElement) != null ? fileRef.parentNode.removeChild(file.previewElement) : void 0;
               },
               success: function(file, response) {
                  console.log(response);
               },
               error: function(file, response) {
                  return false;
               }
            };
         </script>
      @endif
      <div class="galeria-imagenes-product">
         @if ($product->images)
            @foreach ($prod_images as $key => $prod_image)
               <div class="relative">
                  <img src="{{$prod_image}}" alt="{{$product->sku}}">
                  <button onclick="eliminarImagen({{$key}}, {{$product->id}})" class="editRemoveImageGallery absolute z-10 top-10px right-[5px] w-[20px] h-[20px] text-sm flex items-center font-bold justify-center bg-transparent border border-gray-600 text-gray-600 rounded-full" type="button">X</button>
               </div>
            @endforeach
         @endif
      </div>

      <div class="row mb-3">
         <div class="col-12">
            <h5 class="lead">Imagenes detectadas:</h5>
         </div>
      </div>
      <div class="row mb-3">
         @foreach ($library_images as $key => $image)
            <?php 
               $contain = false;
               foreach($prod_images as $prod_image) {
                  if(str_contains($prod_image, $image->getRelativePathName())) $contain = true;
               }
            ?>
            @if(!$contain)
               <div class="card col-4 px-0">
                  <ul class="list-unstyled">
                     <li>{{explode('.', $image->getRelativePathName())[0]}}</li>
                     <li>.{{explode('.', $image->getRelativePathName())[1]}}</li>
                  </ul>
                  <div class="card-body p-1">
                     <div class="row p-0">
                        <div class="col-sm-12">
                           <img src="{{env('URL_CRM')}}/library-images/{{$image->getRelativePathname()}}" alt="{{$product->sku}}">
                        </div>
                     </div>
                  </div>
                  <div class="card-footer text-muted py-0 px-0 d-flex">
                     <button onclick="vincularImagen({{$product->id}}, '{{$image->getRelativePathname()}}')" class="btn btn-sm btn-outline-success ml-auto" type="button">
                        Vincular
                     </button>
                  </div>
               </div>
            @endif
         @endforeach
      </div>

      <div class="max-w-screen-2xl w-full mx-auto">
         <div class="row max-w-full"></div>
         <form method="post" action="{{ route('products.images') }}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone_gallery">
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @csrf
         </form>
      </div>
      <script type="text/javascript">
         Dropzone.options.dropzone_gallery = {
            maxFilesize: 12,
            resizeQuality: 1.0,
            acceptedFiles: ".jpeg,.jpg,.png,.gif,.webp,.pdf",
            addRemoveLinks: true,
            timeout: 60000,
            removedfile: function(file) {
               var name = file.upload.filename;
               $.ajax({
                  headers: {
                     'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                  },
                  type: 'DELETE',
                  url: '{{ url('library/destroy') }}',
                  data: {
                     filename: name
                  },
                  success: function(data) {
                     console.log("File has been successfully removed!!");
                  },
                  error: function(e) {
                     console.log(e);
                  }
               });
               var fileRef;
               return (fileRef = file.previewElement) != null ? fileRef.parentNode.removeChild(file.previewElement) : void 0;
            },
            success: function(file, response) {
               console.log(response);
            },
            error: function(file, response) {
               return false;
            }
         };
      </script>
   </div>
   <div class="w-full mt-8">
      <h4 class="mb-6 lead">Medios PDF</h4>
      @if (1 === 1)
         <div class="max-w-screen-2xl w-full mx-auto hidden">
            <div class="row max-w-full"></div>
            <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone_gallery_test_pdfs">
               <input type="hidden" name="" value="">
               @csrf
            </form>
         </div>
         <script type="text/javascript">
            Dropzone.options.dropzone_gallery_test_pdfs = {
               maxFilesize: 12,
               resizeQuality: 1.0,
               acceptedFiles: ".pdf",
               addRemoveLinks: true,
               timeout: 60000,
               removedfile: function(file) {
                     var name = file.upload.filename;
                     $.ajax({
                        headers: {
                           'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                        },
                        type: 'DELETE',
                        url: '{{ url('library/destroy') }}',
                        data: {
                           filename: name
                        },
                        success: function(data) {
                           console.log("File has been successfully removed!!");
                        },
                        error: function(e) {
                           console.log(e);
                        }
                     });
                     var fileRef;
                     return (fileRef = file.previewElement) != null ?
                        fileRef.parentNode.removeChild(file.previewElement) : void 0;
               },
               success: function(file, response) {
                     console.log(response);
               },
               error: function(file, response) {
                     return false;
               }
            };
         </script>
      @endif
      <div class="galeria-imagenes-product">
         @if ($product->pdfs)
            <?php $prod_pdfs = explode(',', $product->pdfs); ?>
            @foreach ($prod_pdfs as $key => $prod_pdf)
               <div class="relative flex flex-col gap-5 p-4 bg-white rounded-md max-w-[48%] box-border w-full overflow-hidden whitespace-nowrap text-ellipsis">
                  <a href="{{ $prod_pdf }}" target="_blank" class="max-w-[100%] w-full">
                     <div class="pdf-icon text-[40px] text-center text-gray-600">
                        <i class="fa-regular fa-file-pdf"></i>
                     </div>
                     <div class="pdf-name whitespace-nowrap text-ellipsis overflow-hidden text-center">
                        <span class="leading-none text-md text-gray-600 font-medium">{{ basename($prod_pdf) }}</span>
                     </div>
                  </a>
                  <button onclick="eliminarPDF({{ $key }}, {{ $product->id }})" class="editRemoveImageGallery absolute z-10 top-10px right-[5px] w-[20px] h-[20px] text-sm flex items-center font-bold justify-center bg-transparent border border-gray-600 text-gray-600 rounded-full" type="button">X</button>
               </div>
            @endforeach
         @endif
      </div>
      <div class="max-w-screen-2xl w-full mx-auto">
         <div class="row max-w-full"></div>
         <form method="post" action="{{ route('products.pdfs') }}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone_gallery_pdfs">
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            @csrf
         </form>
      </div>
      <script type="text/javascript">
         Dropzone.options.dropzone_gallery_pdfs = {
            maxFilesize: 12,
            resizeQuality: 1.0,
            acceptedFiles: ".pdf",
            addRemoveLinks: true,
            timeout: 60000,
            removedfile: function(file) {
               var name = file.upload.filename;
               $.ajax({
                  headers: {
                     'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                  },
                  type: 'DELETE',
                  url: '{{ url('library/destroy') }}',
                  data: {
                     filename: name
                  },
                  success: function(data) {
                     console.log("File has been successfully removed!!");
                  },
                  error: function(e) {
                     console.log(e);
                  }
               });
               var fileRef;
               return (fileRef = file.previewElement) != null ? fileRef.parentNode.removeChild(file.previewElement) : void 0;
            },
            success: function(file, response) {
               console.log(response);
            },
            error: function(file, response) {
               return false;
            }
         };
      </script>
   </div>
</div>
<div class="col-md-8 pl-0">
   <div class="mb-3">
      <label for="description" class="mb-1 text-md flex-items-center">
         Descripción corta
         <span class="text-xs text-red-600 ml-3">@error('description'){{ $message }}@enderror</span>
      </label>
      <div class="w-full" style="max-height: 600px!important; height: 550px!important;">
         <iframe id="iframe_editor_sd" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $product->id }}&model=Product&column=short_description" title="Jodit"></iframe>
         <textarea name="short_description" id="short_description" rows="2" class="form-control" hidden>{{ old('short_description', $product->short_description) }}</textarea>
      </div>
   </div>
   <div style="display: none;" class="bodyContainer__productData--table-inputs-input flex flex-col mb-3">
      <label for="woo_product_id" class="mb-1 text-md">ID Woocommerce</label>
      <input type="hidden" wire:model="woo_product_id" name="woo_product_id" id="woo_product_id" class="border border-gray-300 py-1 px-3" value="{{ old('woo_product_id', $product->woo_product_id) }}">
   </div>
   <input type="hidden" name="" id="product_id" value="{{ $product->id }}">
   <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-3">
      <label for="description" class="mb-1 text-md flex-items-center">
         Descripción larga
         <span class="text-xs text-red-600 ml-3">@error('description'){{ $message }}@enderror</span>
      </label>
      <div class="w-full" style="max-height: 600px!important; height: 550px!important;">
         <iframe id="iframe_editor_d" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $product->id }}&model=Product&column=description" title="Jodit"></iframe>
         <textarea name="description" id="description" rows="2" class="form-control hidden">{{ old('description', $product->description) }}</textarea>
      </div>
   </div>
   <div class="col-md-12 mb-3 px-0">
      <h5 class="lead">Módulo Relacionados</h5>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col mb-3">
      <label for="related_ids">Productos</label>
      <div class="input-group">
         <select name="related_ids[]" multiple="multiple" value="{{ isset($product->related_ids) }}" class="form-select" id="related_ids" value data-placeholder="products" required>
            @foreach ($related_products as $key => $row)
               <option value="{{ $row['id'] }}" {{ in_array($row['id'], json_decode(isset($product->related_ids) ? $product->related_ids:'[]', true)) ? 'selected':'' }}>
                  @if (trim($row['referencia']) == trim($row['sku']))
                     {{ $row['name'] }} {{ $row['sku'] }}
                  @else
                     {{ $row['name'] }} {{ $row['sku'] }} {{ $row['referencia'] }}
                  @endif
               </option>
            @endforeach
         </select>
         <div class="invalid-feedback">Seleccione un producto</div>
      </div>
   </div>
   <div class="bodyContainer__productData--table-inputs-input flex flex-col">
      <label for="related_blogs">Blogs</label>
      <div class="input-group">
         <select name="related_blogs[]" multiple="multiple" value="{{ isset($product->related_blogs) }}" class="form-select" id="related_blogs" value data-placeholder="Blogs">
            @foreach ($related_blogs as $key => $row)
               <option value="{{ $row['id'] }}" {{ in_array($row['id'], json_decode(isset($product->related_blogs) ? $product->related_blogs:'[]', true)) ? 'selected':'' }}>{{ $row['name'] }}</option>
            @endforeach
         </select>
         <div class="invalid-feedback">Seleccione un blog</div>
      </div>
   </div>   
</div>
<style>
   #q_short_description {
      height: 300px;
   }

   #q_description {
      height: 400px;
   }
</style>
<script>

   $('#related_ids').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 200
   });

   $('#related_blogs').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 200
   });   

   function vincularImagen(id, name) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

      $.ajax({
         url: '/product/update/image',
         method: 'POST',
         data: { _token: '{{ csrf_token() }}', id: id, name: name },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            console.log(response.message);
            console.log(response.product_id);
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr) {
            console.log(xhr.responseText);
         }
      });
   }

</script>
   