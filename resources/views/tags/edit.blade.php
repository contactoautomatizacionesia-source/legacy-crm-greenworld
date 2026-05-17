@extends('template')
@section('content')

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

        <form action="{{ route('tags.update', $tag) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="px-6 py-4 pr-0 mb-8 flex items-center justify-end">

                <div class="flex items-center justify-end">

                    <a href="{{ route('tags.index') }}">
                        <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                    </a>

                    <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

                </div>

            </div>

            <div class="bg-white rounded-md">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Crear etiqueta</h4>
                </div>

                <div class="p-6 grid grid-cols-3 gap-10">

                    <div class="flex justify-between px-6 py-8">
                        <label class="text-sm leading-thing w-170px" for="name">Nombre Público</label>
                        <div class="w-full">
                            <input type="text" name="name" id="name" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{old('name', $tag->name)}}">
                        </div>
                    </div>
        
                    <div class="flex justify-between px-6 py-8">
                        <label class="text-sm leading-thing w-100px" for="slug">Slug</label>
                        <div class="w-full">
                            <input type="text" name="slug" id="slug" class="w-full border border-gray-200 px-4 py-1 box-border text-sm" value="{{old('slug', $tag->slug)}}">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <h4 class="text-sm leading-thing w-100px mr-3">Publicado</h4>
                        <label class="switch">
                            <input type="checkbox" name="publish_tag" id="publish_tag" {{ $tag->publish == 'true'  ? 'checked' : '' }}>
                            <span class="slider round"></span>
                        </label>

                        <script>
                            let publishTag = document.querySelector("#publish_tag").checked;
                            document.querySelector("#publish_tag").value = publishTag;
                            document.querySelector("#publish_tag").addEventListener("change", ()=>{
                                let publishTag = document.querySelector("#publish_tag").checked;
                                document.querySelector("#publish_tag").value = publishTag;
                            })
                        </script>
                    </div>

                </div>

            </div>

        </form>
        
    </div>
    
@endsection