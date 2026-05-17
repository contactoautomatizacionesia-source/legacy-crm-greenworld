@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Configuraciónes Home</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="px-3 pt-3 bg-white shadow-md rounded-md mb-3">
         <div class="row mb-3">
            <div class="col-12">
               <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link active" id="banner-tab" data-toggle="tab" data-target="#banner" type="button" role="tab" aria-controls="banner" aria-selected="true">Banner</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" id="featured-tab" data-toggle="tab" data-target="#featured" type="button" role="tab" aria-controls="featured" aria-selected="false">Productos Destacados</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" id="featured-brands-tab" data-toggle="tab" data-target="#featured-brands" type="button" role="tab" aria-controls="featured-brands" aria-selected="false">Marcas destacadas</button>
                  </li>
               </ul>
               <div class="tab-content border-left border-right border-bottom" id="myTabContent">

                  {{-- Banner Home --}}
                  <div class="tab-pane fade show active p-3" id="banner" role="tabpanel" aria-labelledby="banner-tab">
                     <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data" class="mb-9 needs-validation" novalidate>
                        @csrf

                        <input type="hidden" name="option" value="banner">
                        <input type="hidden" name="id_banner" value="{{ $banner->id ?? 0 }}">
                        <input type="hidden" name="type_banner" value="banner">
      
                        <div class="form-group d-flex mb-3">
                           <button type="submit" class="btn btn-sm btn-size btn-outline-success ml-auto" data-toggle="tooltip" data-placement="top" title="Guardar">
                              Guardar <i class="fa fa-save"></i>
                           </button>
                        </div>

                        <div class="form-group row mt-3">
                           <label for="title_banner" class="col-sm-3 col-form-label text-right">Título: </label>
                           <div class="col-sm-9">
                              <input type="text" name="title_banner" id="title_banner" value="{{$banner->title ?? ''}}" class="form-control" required>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Por favor proporcione el nombre.</div>
                           </div>
                        </div>
                        @php
                           if(isset($banner->images)) $images = json_decode($banner->images); 
                        @endphp

                        <hr class="mb-3">

                        <div class="form-group row">
                           <label for="url_banner_1" class="col-sm-3 col-form-label text-right">Url 1: </label>
                           <div class="col-sm-9 mb-2">
                              <input type="text" name="url_banner_1" id="url_banner_1" value="{{$images->image1->url ?? ''}}" class="form-control">
                           </div>
                        </div>
                        <div class="form-group row">
                           <label for="image1" class="col-sm-3 col-form-label text-right">Imagen 1: </label>
                           <div class="col-sm-9 mb-3">
                              <div class="custom-file">
                                 <input name="image1" type="file" class="custom-file-input" id="image1" aria-describedby="inputGroupFileAddon01">
                                 <label class="custom-file-label" for="image1">Seleccione imagen</label>
                              </div>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Seleccione imagen.</div>
                           </div>
                           @if(isset($images->image1->image)) 
                              <img src="{{ env('URL_CRM') }}/{{ $images->image1->image }}" class="img-fluid" alt="{{ $images->image1->image_name }}">
                              <input readonly type="text" name="image_1" id="image_1" value="{{$images->image1->image ?? ''}}" class="form-control">
                           @endif
                        </div>

                        <hr class="mb-3">

                        <div class="form-group row">
                           <label for="url_banner_2" class="col-sm-3 col-form-label text-right">Url 2: </label>
                           <div class="col-sm-9 mb-2">
                              <input type="text" name="url_banner_2" id="url_banner_2" value="{{$images->image2->url ?? ''}}" class="form-control">
                           </div>
                        </div>
                        <div class="form-group row">
                           <label for="image2" class="col-sm-3 col-form-label text-right">Imagen 2: </label>
                           <div class="col-sm-9 mb-3">
                              <div class="custom-file">
                                 <input name="image2" type="file" class="custom-file-input" id="image2" aria-describedby="inputGroupFileAddon01">
                                 <label class="custom-file-label" for="image2">Seleccione imagen</label>
                              </div>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Seleccione imagen.</div>
                           </div>
                           @if(isset($images->image1->image)) 
                              <img src="{{ env('URL_CRM') }}/{{ $images->image2->image }}" class="img-fluid" alt="{{ $images->image2->image_name }}">
                              <input readonly type="text" name="image_2" id="image_2" value="{{$images->image2->image ?? ''}}" class="form-control">
                           @endif
                        </div>

                        <hr class="mb-3">

                        <div class="form-group row">
                           <label for="url_banner_3" class="col-sm-3 col-form-label text-right">Url 3: </label>
                           <div class="col-sm-9 mb-3">
                              <input type="text" name="url_banner_3" id="url_banner_3" value="{{$images->image2->url ?? ''}}" class="form-control">
                           </div>
                        </div>
                        <div class="form-group row">
                           <label for="image3" class="col-sm-3 col-form-label text-right">Imagen 3: </label>
                           <div class="col-sm-9 mb-3">
                              <div class="custom-file">
                                 <input name="image3" type="file" class="custom-file-input" id="image3" aria-describedby="inputGroupFileAddon01">
                                 <label class="custom-file-label" for="image3">Seleccione imagen</label>
                              </div>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Seleccione imagen.</div>
                           </div>
                           @if(isset($images->image1->image)) 
                              <img src="{{ env('URL_CRM') }}/{{ $images->image3->image }}" class="img-fluid" alt="{{ $images->image3->image_name }}">
                              <input readonly type="text" name="image_3" id="image_3" value="{{$images->image3->image ?? ''}}" class="form-control">
                           @endif
                        </div>
                     </form>
                  </div>

                  {{-- Featured Products --}}
                  <div class="tab-pane fade p-3" id="featured" role="tabpanel" aria-labelledby="featured-tab">
                     <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data" class="mb-9 needs-validation" novalidate>
                        @csrf

                        <input type="hidden" name="option" value="featured">
                        <input type="hidden" name="id_featured" value="{{ $featured->id ?? 0 }}">
                        <input type="hidden" name="type_featured" value="featured">

                        <div class="form-group d-flex mb-3">
                           <button type="submit" class="btn btn-sm btn-size btn-outline-success ml-auto" data-toggle="tooltip" data-placement="top" title="Guardar">
                              Guardar <i class="fa fa-save"></i>
                           </button>
                        </div>

                        <hr>

                        <div class="form-group row mt-3">
                           <label for="title_featured" class="col-sm-3 col-form-label text-right">Título: </label>
                           <div class="col-sm-9">
                              <input type="text" name="title_featured" id="title_featured" value="{{$featured->title ?? ''}}" class="form-control" required>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Por favor proporcione el titulo.</div>   
                           </div>
                        </div>
                        <div class="form-group row">
                           <label for="products_featured" class="col-sm-3 col-form-label text-right">Productos: </label>
                           <div class="col-sm-9">
                              <select name="products_featured[]" id="products_featured" class="products_featured form-control border border-gray-100 box-border" multiple="multiple" required>
                                 @foreach ($products as $product)
                                    @if(isset($featured->products))
                                       <option value="{{ $product->id }}" {{ in_array($product->id, json_decode($featured->products, true)) ? 'selected':'' }}>
                                          {{ $product->name }}
                                       </option>
                                    @else
                                       <option value="{{$product->id}}">{{$product->name}}</option>
                                    @endif
                                 @endforeach
                              </select>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Por favor seleccione los productos.</div>   
                           </div>
                        </div>
                     </form>
                  </div>

                  {{-- Featured Brands --}}
                  <div class="tab-pane fade p-3" id="featured-brands" role="tabpanel" aria-labelledby="featured-brands-tab">
                     <form action="{{ route('settings.store') }}" method="POST" enctype="multipart/form-data" class="mb-9 needs-validation" novalidate>
                        @csrf

                        <input type="hidden" name="option" value="featured_brands">
                        <input type="hidden" name="id_featured_brands" value="{{ $featured_brands->id ?? 0 }}">
                        <input type="hidden" name="type_featured_brands" value="featured_brands">

                        <div class="form-group d-flex mb-3">
                           <button type="submit" class="btn btn-sm btn-size btn-outline-success ml-auto" data-toggle="tooltip" data-placement="top" title="Guardar">
                              Guardar <i class="fa fa-save"></i>
                           </button>
                        </div>

                        <hr>

                        <div class="form-group row mt-3">
                           <label for="title_featured_brands" class="col-sm-3 col-form-label text-right">Título: </label>
                           <div class="col-sm-9">
                              <input type="text" name="title_featured_brands" id="title_featured" value="{{$featured_brands->title ?? ''}}" class="form-control" required>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Por favor proporcione el titulo.</div>   
                           </div>
                        </div>
                        <div class="form-group row">
                           <label for="featured_brands" class="col-sm-3 col-form-label text-right">Marcas: </label>
                           <div class="col-sm-9">
                              <select name="featured_brands[]" id="featured_brands" class="featured_brands form-control border border-gray-100 box-border" multiple="multiple" required>
                                 @foreach ($brands as $brand)
                                    @if(isset($featured_brands->products))
                                       <option value="{{ $brand->id }}" {{ in_array($brand->id, json_decode($featured_brands->products, true)) ? 'selected':'' }}>
                                          {{ $brand->name }}
                                       </option>
                                    @else
                                       <option value="{{$brand->id}}">{{$brand->name}}</option>
                                    @endif
                                 @endforeach
                              </select>
                              <div class="valid-feedback">Se ve bien!</div>
                              <div class="invalid-feedback">Por favor seleccione los productos.</div>   
                           </div>
                        </div>
                     </form>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   $(document).ready(function() {
      $('#products_featured').select2({
         theme: "bootstrap-5",
         containerCssClass: "select2--small",
         dropdownCssClass: "select2--small",
         maximumSelectionLength: 200
      });
   });
   $(document).ready(function() {
      $('#featured_brands').select2({
         theme: "bootstrap-5",
         containerCssClass: "select2--small",
         dropdownCssClass: "select2--small",
         maximumSelectionLength: 200
      });
   });
</script>
@endsection