@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
      <h1 class="lead">Editar Proveedor</h1>
      <a href="{{ route('suppliers.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow-sm px-3 py-3 mb-3">
         <form id="formSuppliers" action="{{ route('suppliers.update', $supplier) }}" method="POST">
            @csrf
            @method('PUT')
         
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="supplier_name">Nombre Público</label>
               <div class="col-sm-10">
                  <input type="text" name="supplier_name" id="supplier_name" class="form-control form-control-sm" value="{{ old('supplier_name', $supplier->name) }}">
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="supplier_slug">Slug</label>
               <div class="col-sm-10">
                  <input type="text" name="supplier_slug" id="supplier_slug" class="form-control form-control-sm" value="{{ old('supplier_slug', $supplier->slug) }}">
               </div>
            </div>
            <div class="form-group row invisible">
               <label class="col-sm-2 col-form-label">Visible</label>
               <div class="col-sm-10">
                  <label class="switch">
                     <input type="checkbox" name="publish_supplier" id="publish_supplier" {{ $supplier->publish == 'true' ? 'checked' : '' }}>
                     <span class="slider round"></span>
                  </label>
                  <script>
                     let publishTag = document.querySelector("#publish_supplier").checked;
                     document.querySelector("#publish_supplier").value = publishTag;
                     document.querySelector("#publish_supplier").addEventListener("change", () => {
                        let publishTag = document.querySelector("#publish_supplier").checked;
                        document.querySelector("#publish_supplier").value = publishTag;
                     })
                  </script>
               </div>
            </div>
            <div class="form-group row">
               <label class="col-sm-2 col-form-label" for="supplier_slug">Editor Proveedores</label>
               <div class="col-sm-10" style="max-height: 600px!important; height: 550px!important;">
                  <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?id={{ $supplier->id }}&model=Supplier&column=supplier_editor" title="Jodit"></iframe>
                  <textarea name="suppliers_editor" id="suppliers_editor" rows="3" class="form-control hidden">{{ $supplier->supplier_editor }}</textarea>
               </div>
            </div>
            <div class="d-flex">
               <button id="guardar" type="button" class="btn btn-sm btn-outline-success btn-size mr-auto mr-1">Guardar</button>
            </div>
         </form>
      </div>

      <div class="bg-white rounded shadow-md pb-3">
         <table>
            <thead class="bg-success text-white">
               <tr>
                  <th scope="col" class="col-sm-1 py-1 text-center">#</th>
                  <th scope="col" class="col-sm-3 py-1 text-left">Marca</th>
                  <th scope="col" class="col-sm-3 py-1 text-center">Plazos Entrega/Restricciones</th>
                  <th scope="col" class="col-sm-3 py-1 text-left">Slug</th>
                  <th scope="col" class="col-sm-1 py-1 text-center">Visible</th>
                  <th scope="col" class="col-sm-1 py-1 text-center">Modificar</th>
               </tr>
            </thead>
            <tbody id="tableBody" class="bg-white">
               @if (count($brands) > 0)
                  @foreach ($brands as $brand)
                     <?php $sb = App\Models\SuppliersBrands::where("supplier_id", $supplier->id)->where("brand_id", $brand->id)->get(); ?>
                     <tr>
                        <td class="whitespace-nowrap py-1 text-center"><i class="fas fa-arrows-alt-v"></i></td>
                        <td class="whitespace-nowrap py-1">{{ $brand->name }}</td>
                        <td data-id="{{ $brand->id }}" class="py-1 text-center text-primary">
                           @if (is_null($sb) || count($sb) === 0)
                              <button type="button" class="btn btn-sm btn-outline-secondary btn-size">
                                 <span class="badge badge-light text-muted mr-6">0</span> Reglas
                                 <span class="sr-only">unread messages</span>
                              </button>
                           @else
                              <button id="button_sb" type="button" class="btn btn-sm btn-warning btn-size text-bold" onclick="suppliers_brand('{{ $brand->name }}', {{ $supplier->id }}, {{ $brand->id }})">
                                 <span class="badge badge-light text-muted mr-6">{{ count($sb) }}</span> Reglas
                                 <span class="sr-only">unread messages</span>
                              </button>
                           @endif
                        </td>
                        <td data-id="{{ $brand->id }}" class="brand whitespace-nowrap py-1">{{ $brand->slug }}</td>
                        <td class="whitespace-nowrap py-1 text-center">
                           <label class="switch">
                              <input type="checkbox" data-id="{{$brand->id}}" data-status="{{$brand->publish}}" class="publish_brand" name="publish_tag" id="publish_tag" {{ $brand->publish == 'true'  ? 'checked' : '' }}>
                              <span class="slider round"></span>
                           </label>
                        </td>
                        <td class="relative whitespace-nowrap py-1">
                           <div class="flex items-center">
                              <a href="{{ route('brands.edit', $brand) }}">
                                 <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-1 hover:bg-indigo-600 hover:text-white duration-300">
                                    <i class="far fa-edit"></i>
                                 </div>
                              </a>
                              <div>
                                 <form action="{{ route('brands.destroy', $brand) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div>
                                       <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')"><i class="far fa-trash-alt"></i></button>
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </td>
                     </tr>
                  @endforeach
               @else
                  <tr>
                     <td colspan="5" class="whitespace-nowrap py-1">
                        <span>No existen marcas con estos criterios de búsqueda.</span>
                     </td>
                  </tr>
               @endif
            </tbody>
         </table>
         <div class="mt-3 px-3">{{ $brands->appends(request()->query())->links() }}</div>
      </div>
   </div>
</div>

<div id="suppliersBrandModal" class="modal fade" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h4 class="modal-title lead">Plazos Entrega y Restricciones: Marca <span class="brandName"></span></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body p-0">
            <div class="col-sm-12 p-0">
               <table id="tableRules" class="table mb-0">
                  <thead class="text-white bg-warning">
                     <tr>
                        <th scope="col" class="col-sm-2 text-left px-1">Pais</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Entrega</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Final de Entrega</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Entrega 2</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Final de entrega 2</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Entrega 3</th>
                        <th scope="col" class="col-sm-1 text-center px-1">Final de entrega 3</th>
                        <th scope="col" class="col-sm-2 text-left px-1">Información de envío</th>
                        <th scope="col" class="col-sm-2 text-left px-1">Restricción</th>
                     </tr>
                  </thead>
               </table>
            </div>
            <div class="col-sm-12 p-0" style="max-height: 400px; overflow: auto;">
               <table id="tableRules" class="table mb-0">
                  <tbody></tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-sm btn-outline-secondary btn-size" data-dismiss="modal">
               Aceptar <i class="fa fa-hand-peace-o"></i>
            </button>
         </div>         
      </div>
   </div>
</div>
<style>
   .note-editor {
      width: 100%;
   }
</style>
<script>
   $('#guardar').on('click', function() {
      let suppliers_editor = $('#iframe_editor').contents().find('.editor').val();
      $('#suppliers_editor').html(suppliers_editor);

      $("#formSuppliers").trigger("submit");
   });

   function suppliers_brand(brandName, supplier_id, brand_id) {
      var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
      var suppliersBrandModal = new bootstrap.Modal(document.getElementById('suppliersBrandModal'));
      
      $.ajax({
         type: 'POST',
         url: '/get',
         data: { 
            '_token': $('meta[name="csrf-token"]').attr('content'), 
            'supplier_id': supplier_id, 
            'brand_id': brand_id 
         },
         beforeSend: function() {
            loadingModal.show();
         },
         success: function(response) {
            var tbody = $('#tableRules tbody');

            $('.brandName').html(brandName);

            tbody.empty();
            response.data.data.forEach(element => {
               var html = `<tr class="py-1">
                  <td class="text-sm px-0 py-1 col-sm-2"><input type="text" class="form-control form-control-sm border-0" value="`+ element.nameCountry +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.delivery_day +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.end_delivery_day +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.delivery_day_2 +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.end_delivery_day_2 +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.delivery_day_3 +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-1"><input type="text" class="form-control form-control-sm text-center border-0" value="`+ element.end_delivery_day_3 +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-2"><input type="text" class="form-control form-control-sm border-0" value="`+ element.shipping_information +`"></td>
                  <td class="text-sm px-0 py-1 col-sm-2"><input type="text" class="form-control form-control-sm border-0" value="`+ element.restrictions +`"></td>
               </tr>`;

               $('#tableRules tbody').append(html.trim());
            });

            suppliersBrandModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         error: function(xhr, status) {
            console.log(xhr + ' ' + status);
         }
      });
   }      
</script> 
@endsection