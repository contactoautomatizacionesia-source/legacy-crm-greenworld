@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Configurar Exportación de Productos</h1>
      <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>

   <div class="p-3 text-white bg-white shadow rounded mx-6 my-3">
      <form method="POST" action="{{ route('exports.save') }}" id="formExportProduct">
         @csrf
         <input type="hidden" name="type" value="products">

         <div class="pb-2 d-flex">
            <button type="submit" href="{{ route('dashboard') }}" class="btn btn-outline-success btn-sm btn-size ml-auto">
               Guardar <i class="fa fa-save"></i>
            </button>
         </div>
         <div class="row">
            <div class="col-2">
               <div class="nav flex-column nav-pills text-muted" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                  <button class="nav-link text-left active" id="v-pills-product-tab" data-toggle="pill" data-target="#v-pills-product" type="button" role="tab" aria-controls="v-pills-product" aria-selected="true">Producto</button>
                  <button class="nav-link text-left" id="v-pills-supplier-tab" data-toggle="pill" data-target="#v-pills-supplier" type="button" role="tab" aria-controls="v-pills-supplier" aria-selected="false">Proveedor</button>
                  <button class="nav-link text-left" id="v-pills-brand-tab" data-toggle="pill" data-target="#v-pills-brand" type="button" role="tab" aria-controls="v-pills-brand" aria-selected="false">Marca</button>
                  <button class="nav-link text-left" id="v-pills-variation-tab" data-toggle="pill" data-target="#v-pills-variation" type="button" role="tab" aria-controls="v-pills-variation" aria-selected="false">Variación</button>
                  <button class="nav-link text-left" id="v-pills-inventary-tab" data-toggle="pill" data-target="#v-pills-inventary" type="button" role="tab" aria-controls="v-pills-inventary" aria-selected="false">Inventario</button>
                  <button class="nav-link text-left" id="v-pills-additionalfields-tab" data-toggle="pill" data-target="#v-pills-additionalfields" type="button" role="tab" aria-controls="v-pills-additionalfields" aria-selected="false">Adicionales</button>
               </div>
            </div>
            <div class="col-10">
               <div class="tab-content" id="v-pills-tabContent">
                  
                  <div class="tab-pane fade show active" id="v-pills-product" role="tabpanel" aria-labelledby="v-pills-product-tab">
                     <p class="h3 text-muted lead"><strong>Columnas de productos:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-mundoVerdeGreen text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $product_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_product_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_product_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['product'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_product_columns[]" id="product-{{ $col['column'] }}" value="{{ $col['column'] }}">    
                                       <label class="custom-control-label" for="product-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  <div class="tab-pane fade" id="v-pills-supplier" role="tabpanel" aria-labelledby="v-pills-supplier-tab">
                     <p class="h3 text-muted lead"><strong>Columnas del proveedor:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-success text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $supplier_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_supplier_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_supplier_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['supplier'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_supplier_columns[]" id="supplier-{{ $col['column'] }}" value="{{ $col['column'] }}">
                                       <label class="custom-control-label" for="supplier-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  <div class="tab-pane fade" id="v-pills-brand" role="tabpanel" aria-labelledby="v-pills-brand-tab">
                     <p class="h3 text-muted lead"><strong>Columnas de la marca:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-success text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $brand_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_brand_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_brand_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['brand'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_brand_columns[]" id="brand-{{ $col['column'] }}" value="{{ $col['column'] }}">
                                       <label class="custom-control-label" for="brand-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  <div class="tab-pane fade" id="v-pills-variation" role="tabpanel" aria-labelledby="v-pills-variation-tab">
                     <p class="h3 text-muted lead"><strong>Columnas de la variación:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-success text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $variation_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_variation_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_variation_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['variation'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_variation_columns[]" id="variation-{{ $col['column'] }}" value="{{ $col['column'] }}">
                                       <label class="custom-control-label" for="variation-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  <div class="tab-pane fade" id="v-pills-inventary" role="tabpanel" aria-labelledby="v-pills-inventary-tab">
                     <p class="h3 text-muted lead"><strong>Columnas del inventario:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-success text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $inventory_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_inventory_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_inventory_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['inventory'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_inventory_columns[]" id="inventory-{{ $col['column'] }}" value="{{ $col['column'] }}">
                                       <label class="custom-control-label" for="inventory-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

                  <div class="tab-pane fade" id="v-pills-additionalfields" role="tabpanel" aria-labelledby="v-pills-additionalfields-tab">
                     <p class="h3 text-muted lead"><strong>Columnas de campos adicionales:</strong></p>
                     <table class="table display nowrap w-100 border-bottom border-bottom-1">
                        <thead class="bg-success text-white">
                           <tr>
                              <th class="col-5">Nombre</th>
                              <th class="col-4">Columna</th>
                              <th class="col-1 text-center">Exportar</th>
                              <th class="col-1 text-center">Creado</th>
                              <th class="col-1 text-center">Modificado</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forEach( $additional_field_columns as $col )
                              <tr>
                                 <td class="col-5 py-0">
                                    <input class="form-control border-0 bg-white" name="name_additionalfield_columns[]" value="{{ $col['name'] }}" readonly>
                                 </td>
                                 <td class="col-4 py-0">
                                    <input class="form-control border-0 bg-white" name="column_additionalfield_columns[]" value="{{ $col['column'] }}" readonly>
                                 </td>
                                 <td class="col-1 py-0 text-center">
                                    <div class="custom-control custom-switch">
                                       @php
                                          $found = array_search($col['column'], array_column($export_config['additionalFields'], 'column'));
                                       @endphp
                                       <input {{ $found!==false ? 'checked ' : '' }}type="checkbox" class="custom-control-input" name="check_additionalfield_columns[]" id="additionalField-{{ $col['column'] }}" value="{{ $col['column'] }}">
                                       <label class="custom-control-label" for="additionalField-{{ $col['column'] }}"></label>
                                    </div>
                                 </td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['created_at'] ?? '' }}</td>
                                 <td class="col-1 py-0 text-center">{{ $export_config['updated_at'] ?? '' }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>

               </div>
            </div>
         </div>
      </form>
   </div>
</div>
@endsection
