<div class="bg-white p-3 rounded rounded-top-none filterHide">
    <div class="d-flex mb-3">
        <span class="lead mr-6 mt-1">Filtros y busquedas:</span>
        <input id="search_sku" name="search_sku" type="text" value="{{$_GET['search_sku'] ?? ''}}" class="form-control form-control-sm col-md-4 ml-auto" placeholder="Buscar...">
        <div class="mr-2 mt-1 col-sm-3 text-right">Estado de precios o completado:</div>
        <select name="filter_column" class="form-control form-control-sm col-sm-2" id="filter_column" required>
            <option>Seleccione</option>
            <option value="problem_price">Precios Estado</option>
            <option value="filled">Completado</option>
        </select>
    </div>
    <div class="Content__filterProducts--container grid grid-cols-2">
        <div class="Content__filterProducts--filterAvailability pr-4 border-r border-labelFilterBG">
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <h4 class="font-medium">Filtrar por producto</h4>
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="filter_name" class="h-30px py-1 pl-2 px-8 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Nombre</label>
                <input @if(isset($_GET['filter_name'])) value="{{$_GET['filter_name']}}" @endif type="text" name="filter_name" id="filter_name" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder h-30px box-border border-labelFilterBorder">
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="filter_bar_code" class="h-30px py-1 pl-2 px-4 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Código de barras</label>
                <input @if(isset($_GET['filter_bar_code'])) value="{{$_GET['filter_bar_code']}}" @endif type="text" name="filter_bar_code" id="filter_bar_code" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder h-30px box-border border-labelFilterBorder">
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="reference" class="h-30px py-1 pl-2 px-4 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Referencia</label>
                <input @if(isset($_GET['reference'])) value="{{$_GET['reference']}}" @endif type="text" name="reference" id="reference" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder h-30px box-border border-labelFilterBorder">
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="filter_category" class="h-30px py-1 pl-2 px-4 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Categoría</label>
                <select wire:model="filter-products-component" name="filter_category" id="filter_category" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder h-30px box-border border-labelFilterBorder" style="height: 30px;">
                    <option value="">Seleccione</option>
                    @foreach (App\Models\Categories::get() as $cat)
                        <option value="{{$cat->name}}">{{$cat->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="product_brand" class="h-30px py-1 pl-2 px-4 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Marca</label>
                <select name="product_brand" id="product_brand" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder box-border border-labelFilterBorder" style="height: 30px;">
                    <option value="">Seleccione</option>
                    @foreach (App\Models\Brand::get() as $brand)
                        <option @if(isset($_GET['product_brand'])) @if ($_GET['product_brand']==$brand->name) selected @endif @endif value="{{ $brand->name }}">{{$brand->name}}</option>
                    @endforeach
                </select>
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="filter_supplier" class="h-30px py-1 pl-2 px-4 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Proveedor</label>
                <select name="filter_supplier" id="filter_supplier" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder box-border border-labelFilterBorder" style="height: 30px;">
                    <option class="text-sm" value="">Seleccione</option>
                    @foreach (App\Models\Supplier::get() as $supplier)
                        <option @if(isset($_GET['filter_supplier'])) @if ($_GET['filter_supplier']==$supplier->name) selected @endif @endif value="{{ $supplier->name }}">{{$supplier->name}}</option>
                    @endforeach
                </select>
            </div>
            </div>
            <div class="Content__filterProducts--filterPrice pl-4 border-r border-labelFilterBG">
            <div class="Content__filterProducts--filterProduct mb-2">
                <h4 class="font-medium">Filtrar por disponibilidad</h4>
            </div>
            <div class="Content__filterProducts--filterAvailability-filter filter-publish mb-3">
                <label for="publish" class="h-30px py-1 pl-2 px-8 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Publicado</label>
                <select name="publish" id="publish" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder box-border border-labelFilterBorder" style="height: 30px;">
                    <option value="">Todos</option>
                    <option @if(isset($_GET['publish'])) @if ($_GET['publish']==1) selected @endif @endif value="1">Si</option>
                    <option @if(isset($_GET['publish'])) @if ($_GET['publish']==0) selected @endif @endif value="0">No</option>
                </select>
            </div>
            <div class="Content__filterProducts--filterAvailability-filter mb-3">
                <label for="problem_prices" class="h-30px py-1 pl-2 px-8 bg-labelFilterBG border min-w-fit border-labelFilterBorder text-xs">Precios Problemas</label>
                <select name="problem_prices" id="problem_prices" class="px-4 py-1 text-gray-600 text-sm w-full border border-l-0 border-labelFilterBorder box-border border-labelFilterBorder" style="height: 30px;">
                    <option value="">Todos</option>
                    <option @if(isset($_GET['problem_prices'])) @if ($_GET['problem_prices']==1) selected @endif @endif value="1">Si</option>
                    <option @if(isset($_GET['problem_prices'])) @if ($_GET['problem_prices']==0) selected @endif @endif value="0">No</option>
                </select>
            </div>
        </div>
    </div>
    <div class="d-flex text-sm">
        <button class="btn btn-sm btn-outline-success btn-size ml-auto">
            Buscar-Aplicar <i class="fa fa-check"></i>
        </button>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
    .filterHide {
        /* max-height: 156px; */
        overflow: hidden;
        transition: .3s ease-in-out;
    }

    .Content__filterProducts {
        max-height: 10000px;
        transition: .3s ease-in-out
    }

    .filterHide .Content__filterProducts--container {
        display: flex;
        width: 100%;
    }

    .filterHide .Content__filterProducts--filterProduct {
        display: none;
    }

    .filterHide .Content__filterProducts--filterAvailability {
        display: flex;
        align-items: center;
        gap: 10px;
        border-right: 0;
        padding-right: 0;
        width: 100%;
    }

    .filterHide .Content__filterProducts--filterAvailability-filter {
        display: none;
    }

    .filterHide .Content__filterProducts--filterAvailability-filter:nth-of-type(2),
    .filterHide .Content__filterProducts--filterAvailability-filter:nth-of-type(4),
    .filterHide .Content__filterProducts--filterAvailability-filter:nth-of-type(6),
    .filterHide .Content__filterProducts--filterAvailability-filter:nth-of-type(7),
    .filterHide .Content__filterProducts--filterAvailability-filter:nth-of-type(8) {
        display: flex;
        width: 100%;
    }

    .filterHide .Content__filterProducts--filterPrice {
        width: 25%;
    }

    .filterHide .Content__filterProducts--filterFilters,
    .filterHide .Content__filterProducts--otherFilters {
        display: none;
    }

    .select2-container {
        width: 100% !important;
    }
</style>
<script>
    $(document).ready(function() {
        $('#sendFormUpdateProductsImages').click(function() {
            $.ajax({
                url: '{{ route("actualizar.imagenes.productos") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });
    });

    $(document).ready(function() {
        $('#sendFormUpdateProductsPrices').click(function() {
            $.ajax({
                url: '{{ route("actualizar.precios.productos") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response.message);
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        });
    });

    $(document).ready(function() {
        $('#filter_supplier').select2();
        $('#product_brand').select2();
        $('#filter_category').select2();
    });

    document.querySelector(".toggleFiltersDisplay button").addEventListener("click", () => {
        document.querySelector(".Content__filterProducts").classList.toggle("filterHide");
        let icon = document.querySelector(".toggleFiltersDisplay button i");

        if (!document.querySelector(".Content__filterProducts").classList.contains("filterHide")) {
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    })
</script>