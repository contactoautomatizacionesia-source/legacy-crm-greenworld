@extends('template')
@section('content')

    <?php 
    if ($logistic_field != null) {
        $decodeData = json_decode($logistic_field->data);
    }else {
        $decodeData = [];
    }

    ?>

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mt-12">

        <form action="{{ route('logistics.update', $logistic) }}" method="POST" class="editLogisticForm">

            @csrf
            @method('PUT')

            <div class="px-6 py-4 pr-0 mb-8 flex items-center w-full">

                <div class="flex items-center justify-between w-full">

                    <button class="addNewLogisticField px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300" type="button">Agregar nuevo campo</button>

                    <div>
                        
                        <a href="{{ route('logistics.index') }}">
                            <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                        </a>
    
                        <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>
                    
                    </div>
                   
                </div>

            </div>

            <div class="bg-white rounded-md max-w-[65%] mx-auto">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Crear Logistica</h4>
                </div>

                <div class="p-6 px-0 grid grid-cols-1 fieldsContainer">

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="conection_name">Nombre De Conexion</label>
                        <div class="w-full">
                            <input type="text" name="conection_name" id="conection_name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$logistic->conection_name}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_endpoint">Endpoint</label>
                        <div class="w-full">
                            <input type="text" name="field_endpoint" id="field_endpoint" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->endpoint : ''}}">
                        </div>
                    </div>
                    @if($logistic_field->data)
                        @foreach ($decodeData[0]->custom_logistic_fields as $key => $row)
                            <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                                <input type="text" name="field_key[]" id="field_key" class="w-[250px] mr-2 border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{ $key }}">
                                <div class="w-full mr-2">
                                    <input type="text" name="field_value[]" id="field_value" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$row != null ? $row : ''}}">
                                </div>
                                <div class="deleteCstomField w-[42px] h-[42px] flex items-center justify-center cursor-pointer text-gray-500 text-sm">
                                    <span class="text-red-500"><i class="far fa-trash-alt" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    {{-- <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="order_id">ID del paquete</label>
                        <div class="w-full">
                            <input type="text" name="order_id" id="order_id" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->order_id : ''}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="city">Ciudad</label>
                        <div class="w-full">
                            <input type="text" name="city" id="city" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->city : ''}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_name">Nombre</label>
                        <div class="w-full">
                            <input type="text" name="field_name" id="field_name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->nombre : ''}}">
                        </div>
                    </div>

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_last_name">Apellido</label>
                        <div class="w-full">
                            <input type="text" name="field_last_name" id="field_last_name" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->apellido : ''}}">
                        </div>
                    </div>

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_phone">Telefono</label>
                        <div class="w-full">
                            <input type="text" name="field_phone" id="field_phone" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value=" {{$decodeData != null ? $decodeData[0]->telefono : ''}}">
                        </div>
                    </div>

                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_email">Email</label>
                        <div class="w-full">
                            <input type="text" name="field_email" id="field_email" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->email : ''}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="field_address">Direccion</label>
                        <div class="w-full">
                            <input type="text" name="field_address" id="field_address" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->direccion : ''}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="comment">Comentario</label>
                        <div class="w-full">
                            <input type="text" name="comment" id="comment" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->comment : ''}}">
                        </div>
                    </div>
                    <div class="flex justify-between px-12 py-8 border-b border-gray-200">
                        <label class="text-[16px] font-medium leading-thing mr-2 flex items-center w-[250px]" for="logistic_center">Centro Logistico</label>
                        <div class="w-full">
                            <input type="text" name="logistic_center" id="logistic_center" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md" value="{{$decodeData != null ? $decodeData[0]->logistic_center : ''}}">
                        </div>
                    </div> --}}
                </div>

            </div>

        </form>
        
    </div>

    <script>

        document.querySelector(".addNewLogisticField").addEventListener("click", ()=>{
            let newField = document.createElement("div")
            newField.classList.add("flex", "justify-between", "px-12", "py-8", "border-b", "border-gray-200")
            newField.innerHTML = `
                <input type="text" name="field_key[]" id="field_key" class="w-[250px] mr-2 border border-gray-200 px-4 py-[8px] box-border rounded text-md">
                <div class="w-full">
                    <input type="text" name="field_value[]" id="field_value" class="w-full border border-gray-200 px-4 py-[8px] box-border rounded text-md">
                </div>
                <div class="deleteCstomField w-[42px] h-[42px] ml-2 flex items-center justify-center cursor-pointer">
                    <span class="text-red-500">X</span>
                </div>
            `
            document.querySelector(".fieldsContainer").appendChild(newField);

            document.querySelectorAll(".deleteCstomField").forEach((deleteRow)=>{
                deleteRow.addEventListener("click", ()=>{
                    deleteRow.parentElement.remove()
                })
            })
        })

        document.querySelectorAll(".deleteCstomField").forEach((deleteRow)=>{
            deleteRow.addEventListener("click", ()=>{
                if(confirm("¿Deseas borrar este campo?")){
                    deleteRow.parentElement.remove();
                    document.querySelector(".editLogisticForm").submit();
                }
            })
        })
    </script>
    
@endsection