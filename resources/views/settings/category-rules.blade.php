<form method="POST" action="/settings/{{ $options->id }}">
   @csrf
   @method('PUT')
   <input type="hidden" name="options" value="category-rules">

   <div class="mb-9 d-flex border-bottom pb-3">
      <h3 class="lead">
         <strong>Reglas y exclusiones de marcas y categorias</strong>
      </h3>
      <button type="submit" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">
         Guardar <i class="fa fa-save"></i>
      </button>
   </div>

   <div class="mb-9 bg-white shadow rounded p-3">
      <div class="mb-3 d-flex border-bottom pb-3">
         <h3 class="lead"><strong>Para Categorías</strong></h3>
      </div>   
      <div class="form-group col-md-12 row">
         <label for="zone_id" class="col-md-4 text-right">Categorias</label>
         <div class="input-group col-md-8">
            <select name="categories_rules[]" multiple="multiple" class="form-select" id="categories_rules">
               @foreach ($categories as $key => $row)
                  <option value="{{ $row->id }}" {{ isset($sales_rules->categories->list) ? (in_array($row->id, $sales_rules->categories->list) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="minimum_spending" class="col-md-4 text-right">Restricción de mínimo de gasto</label>
         <div class="col-md-8">
            <input type="number" name="minimum_spending" class="form-control" value="{{ floatval($sales_rules->categories->minimum_spending) ?? 0 }}">
         </div>
      </div>
      <div class="col-md-12 row mb-3">
         <label for="avoid_coupons" class="col-md-4 text-right">Evita cálculos de cupones</label>
         <div class="col-md-8 pl-3">
            <input type="checkbox" class="form-check-input" id="avoid_coupons">
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="products_rules" class="col-md-4  text-right">Excluir productos</label>
         <div class="input-group col-md-8">
            <select name="products_rules[]" multiple="multiple" class="form-select" id="products_rules">
               @foreach ($products as $row)
                  <option value="{{ $row->id }}" {{ isset($sales_rules->categories->products_rules) ? (in_array($row->id, $sales_rules->categories->products_rules) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="supplires_rules" class="col-md-4 text-right">Excluir proveedor</label>
         <div class="input-group col-md-8">
            <select name="supplires_rules[]" multiple="multiple" class="form-select" id="supplires_rules">
               @foreach ($suppliers as $row)
                  <option value="{{ $row->id }}" {{ isset($sales_rules->categories->supplires_rules) ? (in_array($row->id, $sales_rules->categories->supplires_rules) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
   </div>

   <div class="mb-3 bg-white shadow rounded p-3">
      <div class="mb-3 d-flex border-bottom pb-3">
         <h3 class="lead"><strong>Para Marcas</strong></h3>
      </div>
      <div class="form-group col-md-12 row">
         <label for="brands_rules" class="col-md-4 text-right">Marcas</label>
         <div class="input-group col-md-8">
            <select name="brands_rules[]" multiple="multiple" class="form-select" id="brands_rules">
               @foreach ($brands as $row)
                  <option value="{{ $row->id }}" 
                     {{ isset($sales_rules->brands->list) ? (in_array($row->id, $sales_rules->brands->list) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="minimum_spending_brand" class="col-md-4 text-right">Restricción de mínimo de gasto</label>
         <div class="col-md-8">
            <input type="number" name="minimum_spending_brand" class="form-control" value="{{ floatval($sales_rules->brands->minimum_spending) ?? 0 }}">
         </div>
      </div>
      <div class="col-md-12 row mb-3">
         <label for="avoid_coupons_brand" class="col-md-4 text-right">Evita cálculos de cupones</label>
         <div class="col-md-8 form-group form-check pl-3">
            <input type="checkbox" class="form-check-input" id="avoid_coupons_brand">
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="brand_products_rules" class="col-md-4 text-right">Excluir productos</label>
         <div class="input-group col-md-8">
            <select name="brand_products_rules[]" multiple="multiple" class="form-select" id="brand_products_rules">
               @foreach ($products as $row)
                  <option value="{{ $row->id }}" {{ isset($sales_rules->brands->products_rules) ? (in_array($row->id, $sales_rules->brands->products_rules) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group col-md-12 row">
         <label for="brand_supplires_rules" class="col-md-4 text-right">Excluir proveedor</label>
         <div class="input-group col-md-8">
            <select name="brand_supplires_rules[]" multiple="multiple" class="form-select" id="brand_supplires_rules">
               @foreach ($suppliers as $row)
                  <option value="{{ $row->id }}" {{ isset($sales_rules->brands->supplires_rules) ? (in_array($row->id, $sales_rules->brands->supplires_rules) ? 'selected' : '') : '' }}>
                     {{ $row->name }}
                  </option>
               @endforeach
            </select>
         </div>
      </div>
   </div>
</form>
<script>
   $('#categories_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });

   $('#brands_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });

   $('#products_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });

   $('#supplires_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });

   $('#brand_products_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });

   $('#brand_supplires_rules').select2({
      theme: "bootstrap-5",
      containerCssClass: "select2--small",
      dropdownCssClass: "select2--small",
      maximumSelectionLength: 30
   });
</script>
