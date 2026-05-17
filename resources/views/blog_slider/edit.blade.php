@extends('template')
@section('content')

    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mt-12">

        <form action="{{ route('blog_slider.update', $blog_slider) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="px-6 py-4 pr-0 mb-8 flex items-center w-full">

                <div class="flex items-center justify-between w-full">
                        
                    <a href="{{ route('blog_slider.index') }}">
                        <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                    </a>

                    <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>
                
                   
                </div>

            </div>

            <div class="bg-white rounded-md max-w-[65%] mx-auto">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Crear Blog</h4>
                </div>

                <div class="p-6 px-0 grid grid-cols-1 fieldsContainer">

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="name">Nombre</label>
                        <div class="w-full">
                            <input type="text" name="name" id="name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{old('name', $blog_slider->name)}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        {{-- sadsad --}}

                        <label for="blog_categories" class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[203px]">Categorias</label>
                                <select name="blog_categories[]" id="blog_categories" class="border border-gray-300 w-full py-1 px-3" multiple="multiple">
                                    <option value="default">Seleccione una opción</option>
                                    
                                    @foreach ($blog_categories as $key => $blog_cat)
                                        <option value="{{$blog_cat->id}}"
                                            
                                            @if ($blog_slider->categories_id != null)
                                                @if (is_array($blog_slider->categories_id))
                                                    @foreach ($blog_slider->categories_id as $blog_cat_id)
                                                        {{$blog_cat_id == $blog_cat->id ? 'selected' : ''}}
                                                    @endforeach
                                                @else
                                                    @foreach (json_decode($blog_slider->categories_id) as $blog_cat_id)
                                                        {{$blog_cat_id == $blog_cat->id ? 'selected' : ''}}
                                                    @endforeach
                                                @endif
                                            @endif>
                                             {{$blog_cat->name}}
                                        </option>
                                    @endforeach
                                    
                                </select>

                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="image">Imagen</label>
                        <div class="w-full">
                            <div class="flex items-center gap-8">
                                <div class="flex items-center w-full">
                                    <label class="labelImage h-35px box-border w-full flex items-center px-4 border border-r-0 border-gray-200" for="image">Seleccionar archivo</label>
                                    <div class="h-35px w-full px-4 box-border border border-gray-200 border-r-0">
                                        <input class="h-35px box-border w-full appearence-none opacity-0 invisible" type="file" name="image" id="image" value="{{asset("/blogs_sliders")}}/{{$blog_slider->image}}">
                                    </div>
                                    <button type="button" data-id="{{ $blog_slider->id }}" class="eliminar-datos clearImages h-35px px-4 box-border bg-red-500 text-white rounded-r-md hover:bg-red-700 duration-300 text-sm"><i class="far fa-trash-alt"></i></button>
                                </div>
                            </div>
        
                            <div id="vistaPrevia" class="mt-4 mb-4" @if ($blog_slider->image) style="background-image: url('{{asset("/blogs_sliders")}}/{{$blog_slider->image}}')" @else style="display: none;" @endif>
                                <div class="closeIcon eliminar-datos" data-id="{{ $blog_slider->id }}">
                                    X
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
            width: 200px;
            height: 200px;
            background-color: #f1f1f1;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        .closeIcon {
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
        }

    </style>

    <script src="https://cdn.ckbox.io/CKBox/1.1.0/ckbox.js"></script>
    <!--
        The "super-build" of CKEditor 5 served via CDN contains a large set of plugins and multiple editor types.
        See https://ckeditor.com/docs/ckeditor5/latest/installation/getting-started/quick-start.html#running-a-full-featured-editor-from-cdn
    -->
    <script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/super-build/ckeditor.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="/js/editor.js"></script>

    <script>
        $(document).ready(function() {
            $('#blog_categories').select2();
        });
    </script>

<script>
    $(document).on('click', '.eliminar-datos', function () {
            var fila_id = $(this).data('id');
            if (confirm("¿Estás seguro de que deseas eliminar la imagen?")) {
                $.ajax({
                    type: "DELETE",
                    url: "{{ route('eliminar_blogimageslid', '') }}/" + fila_id,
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