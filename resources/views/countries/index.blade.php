@extends('template')

@section('content')

<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<div class="grid grid-cols-5 gap-10 px-8 py-12">

    <div class="col-span-1">

        <div id="paises" nav-for="paises" class="navButtons navActive hideAll mb-3 cursor-pointer p-4 bg-white border rounded-md shadow-md">
            <h4 class="text-black font-semibold text-md">Paises</h4>
            <p class="text-xs text-gray-500 font-normal">Edita los paises clickeando aquí</p>
        </div>
        <div id="prueba" nav-for="prueba" class="navButtons hideAll mb-3 cursor-pointer p-4 bg-white border rounded-md shadow-md">
            <h4 class="text-black font-semibold text-md">Prueba</h4>
            <p class="text-xs text-gray-500 font-normal">Edita las pruebas</p>
        </div>

    </div>

    <div class="col-span-4">

        <!-- This example requires Tailwind CSS v2.0+ -->

        <div class="hidden bodyActive paises h-full">
            

            <div class="buttonContainer py-10 flex justify-end items-center px-4 sm:px-6 mx-6">
                <button class="createCountryButton px-8 py-2 rounded bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen text-sm text-white duration-300">Crear Nuevo</button>
            </div>

            <div class="px-4 sm:px-6 lg:px-10">
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-mundoVerdeGreen border-t border-gray-200   ">
                                    <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Pais
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                        Fecha de creacion
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-white uppercase tracking-wider">
                                    </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($countries as $country)
                                        
                                        <tr>
                                            <td class="px-6 py-2 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $country->id }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-2 whitespace-nowrap">
                                                <div class=" text-sm text-gray-900"> {{ $country->name }} </div>
                                                <!-- <div class="text-sm text-gray-500">Optimization</div> -->
                                            </td>
                                            <td class="px-6 py-2 whitespace-nowrap text-sm text-gray-500">
                                                {{ $country->created_at }}
                                            </td>
                                            <td class="editCostosVacio px-6 py-2 whitespace-nowrap text-right text-sm font-medium  flex items-center justify-end">
                                                <div country-id="{{ $country->id }}" country-name="{{ $country->name }}"  class="editCountryButton w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                                    <i class="far fa-edit"></i>
                                                </div>

                                                <form action="{{ route('paises.destroy', $country) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE') 

                                                    <input type="hidden" name="country_id" value="{{$country->id}}">


                                                    <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')"><i class="far fa-trash-alt"></i></button>

                                                </form>
                                                
                                            </td>
                                        </tr>

                                    @endforeach
                                    

                                    <!-- More people... -->
                                </tbody>
                                </table>
                                <!-- Pagination -->
                                <nav class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6" aria-label="Pagination">
                                <div class="hidden sm:block">
                                    <p class="text-sm text-gray-700">
                                    Showing
                                    <span class="font-medium">1</span>
                                    to
                                    <span class="font-medium">10</span>
                                    of
                                    <span class="font-medium">20</span>
                                    results
                                    </p>
                                </div>
                                <div class="flex-1 flex justify-between sm:justify-end">
                                </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="create_country_modal opacity-0 invisible h-screen fixed w-full top-0 left-0 flex items-center justify-center z-10">

                <div class="escalasFactoresModal duration-500 max-w-lg w-full h-fit bg-white mx-auto rounded-lg z-10">

                    <div class="text-gray-500 flex items-center justify-between px-4 py-4 border-b border-gray-300">
                        <div>
                            <h2 class="text-lg font-normal">Paises</h2>
                        </div>
                        <div class="closeCountryModal font-medium">
                            X
                        </div>
                    </div>

                    <div class="px-4 mt-4 grid grid-cols-2 mb-6">
                        <div class="py-2 px-4 border text-gray-500 border-gray-300 border-b-0 rounded-t-md text-md">Datos de Configuración</div>
                        <div class="h-px w-full bg-gray-300 mt-auto"></div>
                    </div>
                    <form action="{{ route('paises.store') }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        <div class="px-4">

                            <div>
                                <label for="create_country" class="block text-md font-normal text-gray-500">Pais</label>
                                <div class="mt-1">
                                <input type="text" name="create_country" id="create_country" class="shadow-sm border px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                </div>
                            </div>

                            <div class="flex justify-between mt-5 border-b border-gray-200">
                                <div class="w-full">
                                    <div class="flex flex-col mb-8">
                                        <label for="image_create" class="block text-md font-normal text-gray-500 mb-2">
                                            Imagen
                                        </label>
                                        <div class="flex items-center w-full">
                                            <label class="labelImage_create h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200 text-md font-normal text-gray-500" for="image_create">Seleccionar archivo</label>
                                            <div class="h-35px box-border shadow-sm border px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300">
                                                <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image_create">
                                            </div>
                                            <button type="button" class="clearImages_create h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                                        </div>
                                    </div>
                                    <div id="vistaPrevia_create" style="display: none;">
                                        <div class="closeIcon_create">
                                            {{-- X --}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-6 pb-6 pt-4 border-t border-gray-300 flex justify-end">
                            <div class="mr-2">
                                <button type="button" class="closeCountryModal py-2 px-4 bg-gray-500/80 hover:bg-gray-600/90 duration-500 rounded-md text-white text-md">Cerrar</button>
                            </div>
                            <div class="mr-2">
                                <button type="submit" class="py-2 px-4 bg-indigo-500 hover:bg-indigo-600 duration-700 rounded-md text-white text-md">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

            <div class="edit_country_modal opacity-0 invisible h-screen fixed w-full top-0 left-0 flex items-center justify-center z-10">

                <div class="escalasFactoresModal duration-500 max-w-lg w-full h-fit bg-white mx-auto rounded-lg z-10">

                    <div class="text-gray-500 flex items-center justify-between px-4 py-4 border-b border-gray-300">
                        <div>
                            <h2 class="text-lg font-normal">Pais</h2>
                        </div>
                        <div class="closeEditCountryModal font-medium">
                            X
                        </div>
                    </div>

                    <div class="px-4 mt-4 grid grid-cols-2 mb-6">
                        <div class="py-2 px-4 border text-gray-500 border-gray-300 border-b-0 rounded-t-md text-md">Datos de Configuración</div>
                        <div class="h-px w-full bg-gray-300 mt-auto"></div>
                    </div>
                    <form action="{{ route('paises.update', $country) }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="country_id" value="" id="country_id">

                        <div class="px-4">

                            <div>
                                <label for="edit_country" class="block text-md font-normal text-gray-500">Pais</label>
                                <div class="mt-1">
                                <input type="text" name="edit_country" id="edit_country" class="shadow-sm border px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                </div>
                            </div>

                            <div class="flex justify-between mt-5 border-b border-gray-200">
                                <div class="w-full">
                                    <div class="flex flex-col mb-8">
                                        <label for="image" class="block text-md font-normal text-gray-500 mb-2">
                                            Imagen
                                        </label>
                                        <div class="flex items-center w-full">
                                            <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200 text-md font-normal text-gray-500" for="image">Seleccionar archivo</label>
                                            <div class="h-35px box-border shadow-sm border px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300" value="{{asset("/countries")}}/{{$country->icon}}">
                                                <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image">
                                            </div>
                                            <button type="button" data-id="{{ $country->id }}" class="eliminar-datos clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                                        </div>
                                    </div>
                                    <div id="vistaPrevia" @if ($country->icon) style="background-image: url('{{asset("/countries")}}/{{$country->icon}}')" @else style="display: none;" @endif>
                                        <div class="closeIcon">
                                            {{-- X --}}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="mt-6 pb-6 pt-4 border-t border-gray-300 flex justify-end">
                            <div class="mr-2">
                                <button type="button" class="closeEditCountryModal py-2 px-4 bg-gray-500/80 hover:bg-gray-600/90 duration-500 rounded-md text-white text-md">Cerrar</button>
                            </div>
                            <div class="mr-2">
                                <button type="submit" class="py-2 px-4 bg-indigo-500 hover:bg-indigo-600 duration-700 rounded-md text-white text-md">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>

            
        </div>

        <div class="hidden prueba h-full">
            
            <div class="buttonContainer py-10 flex justify-end items-center px-4 sm:px-6 mx-6">
                <button class="createCountryButton px-8 py-2 rounded bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen text-sm text-white duration-300">Crear Nuevo</button>
            </div>
            
        </div>
        
    </div>

</div>

<div class="overlay duration-500 fixed top-0 left-0 w-full h-screen bg-black/30 -translate-x-full"></div>

<style>

    .bodyActive {
        display: block !important;
    }
    .navActive {
        border-color: #000000 !important;
    }


    #vistaPrevia {
        width: 64px;
        height: 64px;
        /* background-color: #f1f1f1; */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        margin-top: 30px;
        margin-left: 10px
    }
    #vistaPrevia_create {
        width: 64px;
        height: 64px;
        /* background-color: #f1f1f1; */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: relative;
        margin-top: 30px;
        margin-left: 10px
    }
    /* .closeIcon {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 25px;
        height: 25px;
        background-color: red;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    } */


</style>

<script>
    $(document).on('click', '.eliminar-datos', function () {
            var fila_id = $(this).data('id');
            if (confirm("¿Estás seguro de que deseas eliminar la imagen?")) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('delete_country_img', '') }}/" + fila_id,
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

    document.addEventListener("DOMContentLoaded", ()=>{

        document.querySelector(".closeIcon_create").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia_create').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia_create').style.display = "none";
            document.getElementById('image_create').value = "";
            document.querySelector(".labelImage_create ").innerHTML = "Seleccionar archivo";

        })

        document.querySelector(".clearImages_create").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia_create').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia_create').style.display = "none";
            document.getElementById('image_create').value = "";
            document.querySelector(".labelImage_create ").innerHTML = "Seleccionar archivo";

        })

    })

    document.getElementById('image_create').addEventListener('change', function(event) {
        var archivo = event.target.files[0];
        var lector = new FileReader();

        lector.onload = function(e) {
            document.getElementById('vistaPrevia_create').style.backgroundImage = "url('" + e.target.result + "')";
            document.getElementById('vistaPrevia_create').style.display = "block";
            document.querySelector(".labelImage_create ").innerHTML = archivo.name;
        }

        document.querySelector(".closeIcon_create").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia_create').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia_create').style.display = "none";
            document.getElementById('image_create').value = "";
            document.querySelector(".labelImage_create ").innerHTML = "Seleccionar archivo";

        })

        document.querySelector(".clearImages_create").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia_create').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia_create').style.display = "none";
            document.getElementById('image_create').value = "";
            document.querySelector(".labelImage_create ").innerHTML = "Seleccionar archivo";

        })

        lector.readAsDataURL(archivo);
    });

</script>

<script>
    $(document).on('click', '.eliminar-datos', function () {
            var fila_id = $(this).data('id');
            if (confirm("¿Estás seguro de que deseas eliminar la imagen?")) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('delete_language_img', '') }}/" + fila_id,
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

    document.addEventListener("DOMContentLoaded", ()=>{

        document.querySelector(".closeIcon").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
            document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

        })

        document.querySelector(".clearImages").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
            document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

        })

    })

    document.getElementById('image').addEventListener('change', function(event) {
        var archivo = event.target.files[0];
        var lector = new FileReader();

        lector.onload = function(e) {
            document.getElementById('vistaPrevia').style.backgroundImage = "url('" + e.target.result + "')";
            document.getElementById('vistaPrevia').style.display = "block";
            document.querySelector(".labelImage ").innerHTML = archivo.name;
        }

        document.querySelector(".closeIcon").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia').style.display = "none";
            document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

        })

        document.querySelector(".clearImages").addEventListener("click", ()=>{
            document.getElementById('vistaPrevia').style.backgroundImage = "url('')";
            document.getElementById('vistaPrevia').style.display = "none";
            document.querySelector(".labelImage ").innerHTML = "Seleccionar archivo";

        })

        lector.readAsDataURL(archivo);
    });

</script>

<script>
    // INICIO MOSTRAR BODIES Y NAVS
    
    function clearBodies(){
        document.querySelectorAll(".bodyActive").forEach((clearBody)=>{
            clearBody.classList.remove("bodyActive");
        })
    }
    function clearBorders() {
        document.querySelectorAll(".navButtons").forEach((clearBorder)=>{
            clearBorder.classList.remove("navActive")
        })
    }

    document.querySelectorAll(".navButtons").forEach((nav)=>{
        nav.addEventListener("click", ()=>{
            clearBodies();
            clearBorders();
            nav.classList.add("navActive");
            currentBody = nav.getAttribute("nav-for");
            document.querySelector(`.${currentBody}`).classList.add("bodyActive");
        })
    })
    
    // FIN MOSTRAR BODIES Y NAVS

    // INICIO CREATE COUNTRY MODAL

    document.querySelector(".createCountryButton").addEventListener("click", ()=>{
        document.querySelector(".create_country_modal").classList.replace("opacity-0", "opacity-1");
        document.querySelector(".create_country_modal").classList.replace("invisible", "visible");
        document.querySelector(".overlay").classList.replace("-translate-x-full", "translate-x-0");
    })

    document.querySelectorAll(".closeCountryModal").forEach((closeCountry)=>{
        closeCountry.addEventListener("click", ()=>{
            document.querySelector(".create_country_modal").classList.replace("opacity-1", "opacity-0");
            document.querySelector(".create_country_modal").classList.replace("visible", "invisible");
            document.querySelector(".overlay").classList.replace("translate-x-0", "-translate-x-full");
        })
    })

    document.querySelector(".overlay").addEventListener("click", ()=>{
        document.querySelector(".create_country_modal").classList.replace("opacity-1", "opacity-0");
        document.querySelector(".create_country_modal").classList.replace("visible", "invisible");
        document.querySelector(".overlay").classList.replace("translate-x-0", "-translate-x-full");
    })

    // FIN CREATE COUNTRY MODAL

    // INICIO EDIT COUNTRY MODAL

    document.querySelectorAll(".editCountryButton").forEach((editCountry)=>{
        editCountry.addEventListener("click", ()=>{
            document.querySelector(".edit_country_modal").classList.replace("opacity-0", "opacity-1");
            document.querySelector(".edit_country_modal").classList.replace("invisible", "visible");
            document.querySelector(".overlay").classList.replace("-translate-x-full", "translate-x-0");

            document.querySelector("#country_id").value = editCountry.getAttribute("country-id");
            document.querySelector("#edit_country").value = editCountry.getAttribute("country-name");
        })
    })

    document.querySelectorAll(".closeEditCountryModal").forEach((closeCountry)=>{
        closeCountry.addEventListener("click", ()=>{
            document.querySelector(".edit_country_modal").classList.replace("opacity-1", "opacity-0");
            document.querySelector(".edit_country_modal").classList.replace("visible", "invisible");
            document.querySelector(".overlay").classList.replace("translate-x-0", "-translate-x-full");
        })
    })

    document.querySelector(".overlay").addEventListener("click", ()=>{
        document.querySelector(".edit_country_modal").classList.replace("opacity-1", "opacity-0");
        document.querySelector(".edit_country_modal").classList.replace("visible", "invisible");
        document.querySelector(".overlay").classList.replace("translate-x-0", "-translate-x-full");
    })

    // FIN EDIT COUNTRY MODAL

</script>

@endsection