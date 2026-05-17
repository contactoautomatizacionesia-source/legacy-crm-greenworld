@extends('template')
@section('content')
    <?php
    use App\Http\Controllers\SupplierController;
    ?>
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
            <h1 class="lead">Editar Marca</h1>
            <a href="{{ route('brands.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i
                    class="fa fa-arrow-circle-left"></i></a>
        </div>
        <div
            class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <form action="{{ route('brands.update', $brand) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="brand_id" value="{{ $brand->id }}">
                <div class="bg-white rounded shadow-sm px-3 py-3 mb-3">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="brand_name">Nombre Público</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" id="name" class="form-control form-control-sm"
                                value="{{ old('name', $brand->name) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="brand_slug">Slug</label>
                        <div class="col-sm-10">
                            <input type="text" name="slug" id="slug" class="form-control form-control-sm"
                                value="{{ old('slug', $brand->slug) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="logistic_group">Grupo logistico</label>
                        <div class="col-sm-10">
                            <div class="form-group">
                                <select class="form-control" id="logistic_group" name="logistic_group">
                                    @foreach($logistic_groups as $value)
                                        <option {{ $value->id == $brand->logistic_group ? 'selected' : '' }} value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Visible</label>
                        <div class="col-sm-10">
                            <label class="switch">
                                <input type="checkbox" name="publish" id="publish"
                                    {{ $brand->publish == 1 ? 'checked' : '' }}>
                                <span class="slider round"></span>
                            </label>
                            <script>
                                let publishTag = document.querySelector("#publish_brand").checked;
                                document.querySelector("#publish_brand").value = publishTag;
                                document.querySelector("#publish_brand").addEventListener("change", () => {
                                    let publishTag = document.querySelector("#publish_brand").checked;
                                    document.querySelector("#publish_brand").value = publishTag;
                                })
                            </script>
                        </div>
                    </div>
                    <div class="d-flex">
                        <button type="submit" class="btn btn-sm btn-outline-success btn-size mr-auto">Guardar</button>
                    </div>
                </div>
                <div class="bg-white rounded shadow-sm pb-3">
                    <div class="d-flex py-3 px-3">
                        <button type="button"
                            class="addCountryBrand btn btn-sm btn-outline-secondary btn-size ml-auto">Agregar País <i
                                class="fa fa-plus"></i></button>
                    </div>
                    <table class="min-w-full brandsTableContries">
                        <thead class="bg-success text-white">
                            <tr>
                                <th scope="col" class="py-2 text-center">#</th>
                                <th scope="col" class="py-2 col-2 text-center">Pais</th>
                                <th scope="col" class="py-2 col-1 text-center">Entrega</th>
                                <th scope="col" class="py-2 col-1 text-center">Final de entrega</th>
                                <th scope="col" class="py-2 col-1 text-center">Entrega 2</th>
                                <th scope="col" class="py-2 col-1 text-center">Final de entrega 2</th>
                                <th scope="col" class="py-2 col-1 text-center">Entrega 3</th>
                                <th scope="col" class="py-2 col-1 text-center">Final de Entrega 3</th>
                                <th scope="col" class="py-2 col-2 text-center">Información de envío</th>
                                <th scope="col" class="py-2 col-1 text-center">Restricción</th>
                                <th scope="col" class="py-2 text-center">...</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white py-2">
                            @foreach ($countries as $brand_country)
                                <tr class="border-b-8 border-white">
                                    <input type="hidden" name="delivery_brand_id[]" value="{{ $brand_country->id }}" />
                                    <input type="hidden" name="countries[]" />
                                    <td class="whitespace-nowrap rounded-l-full text-sm py-3 text-center">
                                        <span class="w-full"><i class="fa fa-minus"></i></span>
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <select name="brand_country_table[]" id="country_table"
                                            class="form-control form-control-sm">
                                            @foreach (App\Models\Country::where('view_menu', 1)->get() as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $brand_country->country === $country->code ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="delivery_day_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->delivery_day }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="end_delivery_day_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->end_delivery_day }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="delivery_day_2_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->delivery_day_2 }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="end_delivery_day_2_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->end_delivery_day_2 }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="delivery_day_3_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->delivery_day_3 }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="end_delivery_day_3_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm text-center"
                                            value="{{ $brand_country->end_delivery_day_3 }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="shipping_information_table[]" id="delivery_day_table"
                                            class="form-control form-control-sm"
                                            value="{{ $brand_country->shipping_information }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm">
                                        <input type="text" name="restriction[]" id="delivery_day_table"
                                            class="form-control form-control-sm"
                                            value="{{ $brand_country->restrictions }}">
                                    </td>
                                    <td class="whitespace-nowrap rounded-l-full text-sm text-center">
                                        <a data-id="{{ $brand_country->id }}" class="eliminar" type="button">
                                            <i class="far fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $countries->links() }}
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"
        integrity="sha256-oP6HI9z1XaZNBrJURtCoUT5SUnxFr8s3BzRl+cbzUq8=" crossorigin="anonymous"></script>
    <script>
        $(document).on('click', '.eliminar', function() {
            var fila_id = $(this).data('id');
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");
            if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('brands.destroy', '') }}/"+fila_id,
                    data: {
                        _method: 'DELETE',
                        fila_id: fila_id
                    },
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    success: function(data) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    },
                    error: function(data) {
                        console.log('Error:', data);
                    }
                });
            }
        });

        document.querySelector(".addCountryBrand").addEventListener("click", () => {
            let newTR = document.createElement("tr");
            newTR.classList.add("border-b-8", "border-white", "relative");
            newTR.innerHTML = `
         <input type="hidden" name="countries[]" />
         <td class="whitespace-nowrap rounded-l-full py-3 text-sm">
            <span class="w-full"><i class="fa fa-minus"></i></span>
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <select name="brand_country_table[]" id="country_table" class="form-control form-control-sm">
               <option>Seleccione</option>
               @foreach (App\Models\Country::where('view_menu', 1)->get() as $country)
                  <option value="{{ $country->id }}">{{ $country->name }}</option>
               @endforeach
            </select>
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_2_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_2_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="delivery_day_3_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="end_delivery_day_3_table[]" id="delivery_day_table" class="form-control form-control-sm text-center">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="shipping_information_table[]" id="delivery_day_table" class="form-control form-control-sm">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm">
            <input type="text" name="restriction[]" id="delivery_day_table" class="form-control form-control-sm">
         </td>
         <td class="whitespace-nowrap rounded-l-full text-sm text-center">
            <a class="text-xs text-red-600 cursor-pointer deleteTableCountriesRow"><i class="far fa-trash-alt"></i></a>
         </td>
      `;

            document.querySelector(".brandsTableContries tbody").appendChild(newTR);
            document.querySelectorAll(".deleteTableCountriesRow").forEach((removeRow) => {
                removeRow.addEventListener("click", () => {
                    removeRow.parentElement.parentElement.remove()
                })
            })

            sliders = document.querySelectorAll("#is_visible");
            sliderValue(sliders);
        })

        sliders = document.querySelectorAll("#is_visible");
        sliderValue(sliders);

        function sliderValue(sliders) {
            sliders.forEach((visible) => {
                visible.addEventListener("change", () => {
                    visible.value = visible.checked;
                    console.log(visible.value);
                })
            })
        }
    </script>
@endsection
