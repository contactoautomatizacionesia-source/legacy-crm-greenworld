@extends('template')
@section('content')

 <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

    <form action="{{ route('attributes.update', $attribute) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="px-6 py-4 pr-0 mb-3 mt-3 flex items-center justify-end">

            <div class="flex items-center justify-end">

                <a href="{{route('attributes.index')}}">
                    <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                </a>

                <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

            </div>

        </div>

        <div class="bg-white rounded-xl mb-8">

            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-normal text-gray-900">Datos del atributo</h4>
            </div>

            <div class="flex justify-between px-6 py-8 max-w-screen-lg mx-auto">
                <label class="text-sm leading-thing w-220px" for="public_name">Nombre Público</label>
                <div class="w-full">
                    <input type="text" name="public_name" id="public_name" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{old('name', $attribute->name)}}">
                </div>
            </div>

            <div class="px-6 py-8 grid grid-cols-2 gap-10 max-w-screen-lg mx-auto">

                <div class="flex justify-between">
                    <label class="text-sm leading-thing w-220px" for="slug">Slug</label>
                    <div class="w-full ml-8">
                        <input type="text" name="slug" id="slug" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{old('slug', $attribute->slug)}}">
                        <p class="text-sm mt-1 leading-tight">Este identificador interno es sólo visible para ti. Utilízalo para gestionar este elemento a través de importaciones.</p>
                    </div>
                </div>

                <div class="flex justify-between">
                    <label class="text-sm leading-thing w-220px" for="attribute_type">Tipo de atributo</label>
                    <div class="w-full ml-8">
                        <select name="attribute_type" id="attribute_type" class="w-full border border-gray-200 px-4 py-1 box-border text-sm">
                            <option {{$attribute->attribute_type == 'generic'  ? 'selected' : ''}} value="generic">Genérico</option>
                            <option {{$attribute->attribute_type == 'color'  ? 'selected' : ''}} value="color">Color</option>
                            <option {{$attribute->attribute_type == 'age_group'  ? 'selected' : ''}} value="age_group">Grupo de Edad</option>
                            <option {{$attribute->attribute_type == 'material'  ? 'selected' : ''}} value="material">Material</option>
                            <option {{$attribute->attribute_type == 'gender'  ? 'selected' : ''}} value="gender">Género</option>
                            <option {{$attribute->attribute_type == 'pattern'  ? 'selected' : ''}} value="pattern">Patrón</option>
                            <option {{$attribute->attribute_type == 'size'  ? 'selected' : ''}} value="size">Talla</option>
                        </select>
                        <p class="text-sm mt-1 leading-tight">Seleccionar el tipo de atributo adecuado optimizará la visibilidad de tus productos.</p>
                    </div>
                </div>
                <div class="form-group">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="for_search" name="for_search" {{ $attribute->search === 1 ? 'checked' : '' }}>
                    <label class="form-check-label ml-3" for="for_search">Para busqueda</label>
                  </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl">
            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-normal text-gray-900">Valores del atributo</h4>
            </div>

            <div class="px-6 py-8 flex justify-between items-center">

                <div class="max-w-md flex items-center">
                    <input class="h-35px border border-gray-200 px-4 py-1 border-r-0" type="text" name="search" id="search" placeholder="Buscar...">
                    <select name="attribute_filter" id="attribute_filter" class="h-35px border border-gray-200 px-4 py-1 border-r-0">
                        <option value="attr_characteristics">Attr. + características</option>
                        <option value="attr_value">Valor</option>
                    </select>
                    <button class="h-35px border border-gray-200 px-4 py-1 ">Buscar</button>
                </div>

                <div>
                    <button type="button" class="displayAttributesModal px-6 py-1 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
                        <img class="w-10px mr-2" src="/images/plus.png" alt="">
                        <span>Añadir valores para el atributo</span>
                    </button>
                </div>

            </div>

            <div class="px-6 pb-16">
                <div class="flex flex-col">
                <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden ring-1 ring-transparent ring-opacity-5">
                        <table class="min-w-full">
                            <thead class="bg-mundoVerdeGreen">
                                <tr>
                                    <th class="mx-w-50px py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Orden</th>
                                    <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Name</th>
                                    <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Código Hexadecimal</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Atr. de variedades</th>
                                    <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Atr. de productos</th>
                                    <th scope="col" class="relative py-2 pl-3 pr-4 sm:pr-6 text-sm font-semibold text-white text-left">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody" class="bg-white">
                                <!-- Odd row -->
                                @foreach ($attributes_values as $attribute_value)
                                    <tr class="attributes_values_row" attribute_value_id="{{$attribute_value->id}}" row_value="{{$attribute_value->value}}" row_hex_code="{{$attribute_value->hex_code}}">
                                        <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer text-center"><i class="fas fa-arrows-alt-v"></i></td>
                                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                            {{$attribute_value->value}}
                                        </td>
                                        <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 hover:underline">
                                            {{$attribute_value->hex_code}}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                                            <a href="#">5</a>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
                                            <a href="#">0</a>
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                                            <div class="flex items-center">
                                                <div class="displayAttributesModalEdit w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                                    <i class="far fa-edit"></i>
                                                </div>
                                                <div>
                                                    <button id="eliminar-datos" data-id="{{ $attribute_value->id }}" class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="button">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                @endforeach

                                <!-- More people... -->
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
                </div>
            </div>

        </div>

        <div class="px-6 py-4 pr-0 mt-8 flex items-center justify-end">

            <div class="flex items-center justify-end">

                <a href="{{route('attributes.index')}}">
                    <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                </a>

                <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

            </div>

        </div>

    </form>

    <div class="attributesModal fixed top-0 left-0 w-full min-h-screen flex flex-col justify-center items-center bg-black/75">
        <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">


            <form action="{{ route('attribute_value.store') }}" method="POST">
            @csrf

                <input type="hidden" name="attribute_id_edit" value="{{$attribute->id}}">

                <div class="bg-white max-w-screen-xl mx-auto w-full rounded-md">

                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div>
                        <h4 class="text-lg font-normal text-gray-900">Nuevo valor de atributo</h4>
                        </div>

                        <div class="closeModalAttributes text-lg cursor-pointer text-gray-500">
                        <i class="fas fa-times"></i>
                        </div>
                    </div>

                    <div>

                        <div class="flex justify-between px-6 py-4 max-w-screen-lg mx-auto items-center mb-6">
                            <label for="public_name_color" class="text-sm leading-thing w-220px">
                            Nombre del valor
                            </label>
                            <div class="w-full flex items-center rounded">
                            <input type="text" name="public_name_color" id="public_name_color" class="public_color_name border rounded px-4 py-2 w-full border-gray-300 box-border text-sm">
                            </div>
                        </div>

                        <div class="bodyColor hidden justify-between px-6 py-4 pb-10 max-w-screen-lg mx-auto items-center">
                            <label for="color" class="text-sm leading-thing w-220px">
                            Color
                            </label>
                            <div class="w-full flex items-center p-1 border border-gray-300 rounded">
                            <input type="color" name="color" id="color" value="#000000" class="colorPicker border rounded w-35px h-35px border-gray-200 box-border text-sm">
                            <p class="colorPickerOutput text-gray-700 text-sm ml-2"></p>
                            </div>
                        </div>

                    </div>

                    <div class="px-6 py-4 border-t border-gray-200">

                        <div class="max-w-screen-lg mx-auto flex items-center justify-end px-6 py-4">

                            <div>
                                <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300 border border-gray-300">
                                    Cancelar
                                </button>
                            </div>
                            <div>
                                <button type="submit" class="saveAttributeButton px-6 text-white py-2 rounded mr-4 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
                                    Guardar
                                </button>
                            </div>
                            {{-- <div>
                                <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
                                    Guardar y crear otro
                                </button>
                            </div> --}}

                        </div>
                    </div>

                </div>

            </form>

        </div>


    </div>

    <div class="attributesModal EditModal fixed top-0 left-0 w-full min-h-screen flex flex-col justify-center items-center bg-black/75">
        <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <form action="{{ route('attribute_value.update', $attribute_value ? $attribute_value : "") }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="attribute_id_edit" value="{{$attribute->id}}">
                <input type="hidden" name="attribute_value_id" id="attribute_value_id" value="">

                <div class="bg-white max-w-screen-xl mx-auto w-full rounded-md">

                    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                        <div>
                        <h4 class="text-lg font-normal text-gray-900">Nuevo valor de atributo</h4>
                        </div>

                        <div class="closeModalAttributesEdit text-lg cursor-pointer text-gray-500">
                        <i class="fas fa-times"></i>
                        </div>
                    </div>

                    <div>

                        <div class="flex justify-between px-6 py-4 max-w-screen-lg mx-auto items-center mb-6">
                            <label for="public_name_color_edit" class="text-sm leading-thing w-220px">
                            Nombre del valor
                            </label>
                            <div class="w-full flex items-center rounded">
                            <input type="text" name="public_name_color_edit" id="public_name_color_edit" class="public_color_name border rounded px-4 py-2 w-full border-gray-300 box-border text-sm">
                            </div>
                        </div>

                        <div class="bodyColor hidden justify-between px-6 py-4 pb-10 max-w-screen-lg mx-auto items-center">
                            <label for="color_edit" class="text-sm leading-thing w-220px">
                            Color
                            </label>
                            <div class="w-full flex items-center p-1 border border-gray-300 rounded">
                            <input type="color" name="color_edit" id="color_edit" class="colorPicker border rounded w-35px h-35px border-gray-200 box-border text-sm">
                            <p class="colorPickerOutput colorPickerOutputEdit text-gray-700 text-sm ml-2"></p>
                            </div>
                        </div>

                    </div>

                    <div class="px-6 py-4 border-t border-gray-200">

                        <div class="max-w-screen-lg mx-auto flex items-center justify-end px-6 py-4">

                            <div>
                                <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300 border border-gray-300">
                                    Cancelar
                                </button>
                            </div>
                            <div>
                                <button type="submit" class="saveAttributeButton px-6 text-white py-2 rounded mr-4 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
                                    Guardar
                                </button>
                            </div>
                            {{-- <div>
                                <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
                                    Guardar y crear otro
                                </button>
                            </div> --}}

                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>
 </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).on('click', '#eliminar-datos', function () {
            var fila_id = $(this).data('id');
            if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('eliminar_attrival', '') }}/" + fila_id,
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        window.location.reload();
                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            }
        });
</script>


 <script>

    document.querySelectorAll(".attributes_values_row").forEach((row)=>{
        row.addEventListener("click", ()=>{
            document.querySelector("#public_name_color_edit").value = row.getAttribute("row_value");
            document.querySelector("#color_edit").value = row.getAttribute("row_hex_code");
            document.querySelector(".colorPickerOutputEdit").innerText = row.getAttribute("row_hex_code");
            document.querySelector("#attribute_value_id").value = row.getAttribute("attribute_value_id")
            console.log(row.getAttribute("row_hex_code"))
        })
    })

    let displayModals = document.querySelectorAll(".displayAttributesModal");
    let displayModalsEdit = document.querySelectorAll(".displayAttributesModalEdit");

      displayModals.forEach((display)=>{
        display.addEventListener("click", (e)=>{
            e.preventDefault();
          document.querySelector(".attributesModal").classList.add("attributesModalActive");
        })
      })

      displayModalsEdit.forEach((display)=>{
        display.addEventListener("click", (e)=>{
            e.preventDefault();
          document.querySelector(".EditModal").classList.add("attributesModalActive");
        })
      })

      document.querySelector(".closeModalAttributes").addEventListener("click", ()=>{
        document.querySelector(".attributesModal").classList.remove("attributesModalActive");
      })
      document.querySelector(".closeModalAttributesEdit").addEventListener("click", ()=>{
        document.querySelector(".EditModal").classList.remove("attributesModalActive");
      })

      let colorPicker = document.querySelectorAll(".colorPicker");
      document.querySelectorAll(".colorPickerOutput").forEach((output)=>{
        output.innerText = '#000000';
      })

      colorPicker.forEach((picker)=>{
        picker.addEventListener("input", ()=>{
            document.querySelectorAll(".colorPickerOutput").forEach((output)=>{
            output.innerText = picker.value;
        })
      })


      })
      document.querySelector(".public_color_name").addEventListener("input", ()=>{
        let publiColorName = document.querySelector(".public_color_name").value;
      })

    //   document.querySelector(".saveAttributeButton").addEventListener("click", ()=>{

    //     var newAttribute = document.createElement("tr");
    //     newAttribute.innerHTML =

    //         `
    //             <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer text-center"><i class="fas fa-arrows-alt-v"></i></td>
    //             <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
    //                 ${document.querySelector(".public_color_name").value}
    //             </td>
    //             <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6 hover:underline">
    //                 ${document.querySelector(".colorPickerOutput").innerText}
    //             </td>
    //             <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
    //                 <a href="#">5</a>
    //             </td>
    //             <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">
    //                 <a href="#">0</a>
    //             </td>
    //             <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
    //                 <div class="flex items-center">
    //                     <div class="displayAttributesModal w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
    //                         <i class="far fa-edit"></i>
    //                     </div>
    //                     <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300">
    //                         <i class="far fa-trash-alt"></i>
    //                     </div>
    //                 </div>
    //             </td>
    //         `

    //     document.querySelector("#tableBody").appendChild(newAttribute);
    //   })


    document.querySelector("#attribute_type").addEventListener("input",()=>{
        if(document.querySelector("#attribute_type").value == "color"){
            document.querySelectorAll(".bodyColor").forEach((body)=>{
                body.classList.replace("hidden", "flex")
            })
        } else {
            document.querySelectorAll(".bodyColor").forEach((body)=>{
                body.classList.replace("flex", "hidden")
            })
        }
      })



 </script>




@endsection
