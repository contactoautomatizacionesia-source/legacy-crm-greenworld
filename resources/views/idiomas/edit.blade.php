@extends('template')
@section('content')

    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mt-12">

        <form action="{{ route('idiomas.update', $languaje) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="px-6 py-4 pr-0 mb-8 flex items-center justify-end">

                <div class="flex items-center justify-end">

                    <a href="{{ route('idiomas.index') }}">
                        <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                    </a>

                    <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

                </div>

            </div>

            <div class="bg-white rounded-md">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Editar Idioma</h4>
                </div>

                <div class="p-6 grid grid-cols-1">

                    <div class="flex justify-between px-12 py-8">
                        <label class="text-sm leading-thing w-170px" for="name_edit">Nombre</label>
                        <div class="w-full">
                            <input type="text" name="name_edit" id="name_edit" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{$languaje->name}}">
                        </div>
                    </div>

                    <div class="flex justify-between px-12 py-8">
                        <label class="text-sm leading-thing w-170px" for="code_edit">Codigo</label>
                        <div class="w-full">
                            <input type="text" name="code_edit" id="code_edit" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{$languaje->code}}">
                        </div>
                    </div>

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <div class="w-full">
                            <div class="flex items-center gap-8">
                                <label for="image" class="text-sm w-150px">
                                    Imagen
                                </label>
                                <div class="flex items-center w-full">
                                    <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200" for="image">Seleccionar archivo</label>
                                    <div class="h-35px w-full px-4 box-border border border-gray-200 border-r-0">
                                        <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image" value="{{asset("/languages")}}/{{$languaje->icon}}">
                                    </div>
                                    <button type="button" data-id="{{ $languaje->id }}" class="eliminar-datos clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                                </div>
                            </div>

                            <div id="vistaPrevia" class="mt-4 mb-4" @if ($languaje->icon) style="background-image: url('{{asset("/languages")}}/{{$languaje->icon}}')" @else style="display: none;" @endif>
                                <div class="closeIcon eliminar-datos" data-id="{{ $languaje->id }}">
                                    {{-- X --}}
                                </div>
                            </div>
        
                        </div>
                    </div>

                </div>

            </div>

        </form>
        
    </div>

    <style>

        .ck-editor__editable[role="textbox"] {
            /* editing area */
            min-height: 200px;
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
    
@endsection