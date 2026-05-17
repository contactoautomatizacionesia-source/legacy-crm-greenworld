@extends('template')
@section('content')

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

        <form action="{{ route('meta.store') }}" method="POST">

            @csrf

            <div class="px-6 py-4 pr-0 mb-8 flex items-center justify-end">

                <div class="flex items-center justify-end">

                    <a href="{{ route('meta.index') }}">
                        <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                    </a>

                    <button type="submit" class="saveGlobalButton px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

                </div>

            </div>

            <div class="bg-white rounded-md">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Crear Columna CSV</h4>
                </div>

                <div class="p-6 grid grid-cols-3 gap-4">

                    <div class="flex justify-between px-6 py-4 items-center">
                        <label class="text-sm leading-thing w-100px" for="name">Nombre</label>
                        <div class="w-full">
                            <input type="text" name="name" id="name" class="w-full border border-gray-200 px-4 py-1 box-border text-sm">
                        </div>
                    </div>
        
                    <div class="flex justify-between px-6 py-4 items-center">
                        <label class="text-sm leading-thing w-50px" for="slug">Slug</label>
                        <div class="w-full">
                            <input type="text" name="slug" id="slug" class="w-full border border-gray-200 px-4 py-1 box-border text-sm">
                        </div>
                    </div>
                    {{-- <div class="flex justify-between px-6 py-4 items-center">
                        <label class="text-sm leading-thing w-50px" for="meta">Meta</label>
                        <div class="w-full">
                            <input type="text" value='[""]' name="meta" id="meta" class="w-full border border-gray-200 px-4 py-1 box-border text-sm">
                        </div>
                    </div> --}}
                    <div class="flex justify-between px-6 py-4 items-center">
                        <label for="publish" class="text-sm w-150px">
                            Es Atributo?
                        </label>
                        <div class="w-full">
                            <label class="switch">
                                <input type="checkbox" name="is_attribute" id="is_attribute">
                                <span class="slider round"></span>
                            </label>
                        </div>
                        <script>
                            let publishTag = document.querySelector("#is_attribute").checked;
                            document.querySelector("#is_attribute").value = publishTag;
                            document.querySelector("#is_attribute").addEventListener("change", ()=>{
                                let publishTag = document.querySelector("#is_attribute").checked;
                                document.querySelector("#is_attribute").value = publishTag;
                            })
                        </script>
                    </div>
                </div>

            </div>

            <div class="bg-white rounded-xl mt-12">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h4 class="text-lg font-normal text-gray-900">Valores Meta</h4>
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
                        <button type="button" disabled="true" class="displayImportsModal px-6 py-1 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
                            <img class="w-10px mr-2" src="/images/plus.png" alt=""> 
                            <span>Añadir valores para Meta</span>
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
                                        <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6 w-full">Name</th>
                                        <th scope="col" class="relative py-2 pl-3 pr-4 sm:pr-6 text-sm font-semibold text-white text-left">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody" class="bg-white">
                                    <!-- Odd row -->
                                        
                                    <!-- More people... -->
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                
            </div>

            <div class="importsMetaModal fixed top-0 left-0 w-full min-h-screen flex flex-col justify-center items-center bg-black/75">
                <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8"">
    
                    {{-- <input type="hidden" name="meta_id_edit" value="{{$data->id}}"> --}}
                    <input type="hidden" name="meta_values[]" value="" id="hidden_value_meta_name">
    
                    <div class="bg-white max-w-screen-xl mx-auto w-full rounded-md">
                    
                        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                            <div>
                            <h4 class="text-lg font-normal text-gray-900">Nuevo valor Meta</h4>
                            </div>
                
                            <div class="closeModalImports text-lg cursor-pointer text-gray-500">
                            <i class="fas fa-times"></i>
                            </div>
                        </div>
            
                        <div>
    
                            <div class="flex justify-between px-6 py-4 max-w-screen-lg mx-auto items-center mb-6">
                                <label for="meta_name" class="text-sm leading-thing w-220px">
                                Nombre del valor
                                </label>
                                <div class="w-full flex items-center rounded">
                                <input type="text" name="meta_name" id="meta_name" class="public_color_name border rounded px-4 py-2 w-full border-gray-300 box-border text-sm">
                                </div>
                            </div>
            
                        </div>
    
                        <div class="px-6 py-4 border-t border-gray-200">
    
                            <div class="max-w-screen-lg mx-auto flex items-center justify-end px-6 py-4">
    
                                <div>
                                    <button type="button" class="closeModalImports px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300 border border-gray-300">
                                        Cancelar
                                    </button>
                                </div>
                                <div>
                                    <button type="submit" class="saveImportsButton px-6 text-white py-2 rounded mr-4 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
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
                        
                    
                </div>
        
        
            </div>

            <div class="EditModal fixed top-0 left-0 w-full min-h-screen flex flex-col justify-center items-center bg-black/75">
                <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
        
                    {{-- <input type="hidden" name="attribute_id_edit" value=""> --}}
                    <input type="hidden" name="meta_values[]" id="attribute_value_id" value="">
    
                    <div class="bg-white max-w-screen-xl mx-auto w-full rounded-md">
                    
                        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                            <div>
                            <h4 class="text-lg font-normal text-gray-900">Nuevo valor de atributo</h4>
                            </div>
                
                            <div class="closeEditModalImports text-lg cursor-pointer text-gray-500">
                            <i class="fas fa-times"></i>
                            </div>
                        </div>
            
                        <div>
    
                            <div class="flex justify-between px-6 py-4 max-w-screen-lg mx-auto items-center mb-6">
                                <label for="edit_meta_value" class="text-sm leading-thing w-220px">
                                Nombre del valor
                                </label>
                                <div class="w-full flex items-center rounded">
                                <input type="text" name="edit_meta_value" id="edit_meta_value" class="public_color_name border rounded px-4 py-2 w-full border-gray-300 box-border text-sm">
                                </div>
                            </div>
            
                        </div>
    
                        <div class="px-6 py-4 border-t border-gray-200">
    
                            <div class="max-w-screen-lg mx-auto flex items-center justify-end px-6 py-4">
    
                                <div>
                                    <button type="button" class="closeEditModalImports px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300 border border-gray-300">
                                        Cancelar
                                    </button>
                                </div>
                                <div>
                                    <button type="button" class="saveImportsButton saveImportsEditButton px-6 text-white py-2 rounded mr-4 text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">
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
        
                </div>
        
        
            </div>

        </form>
        
    </div>

    <style>

        .importsMetaModal {
            opacity: 0;
            visibility: hidden;
            transition: .3s ease-in-out;
        }
        .EditModal {
            opacity: 0;
            visibility: hidden;
            transition: .3s ease-in-out;
        }

        .importsMetaModalActive {
            opacity: 1 !important;
            visibility: initial !important;
            transition: .3s ease-in-out;
        }
        .displayImportsModal:disabled {
            background-color: #ccc;
        }

    </style>

    <script>
        
        document.querySelector("#name").addEventListener("input", ()=>{
            if(document.querySelector("#name").value != "") {
                document.querySelector(".displayImportsModal").removeAttribute("disabled")
            } else {
                document.querySelector(".displayImportsModal").setAttribute("disabled", true)
            }
        })

        let displayModals = document.querySelectorAll(".displayImportsModal");

        displayModals.forEach((display)=>{
            display.addEventListener("click", (e)=>{
                e.preventDefault();
            document.querySelector(".importsMetaModal").classList.add("importsMetaModalActive");
            })
        })

        document.querySelector(".saveImportsButton").addEventListener("click", ()=>{
            if(document.querySelector("#meta_name").value != "") {

                let tableRow = document.createElement("tr");
                tableRow.classList.add("imports_values_row")
                tableRow.setAttribute("meta_value", document.querySelector("#meta_name").value)
                tableRow.innerHTML = 
                `
                    <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer text-center"><i class="fas fa-arrows-alt-v"></i></td>
                    <td class="whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                        ${document.querySelector("#meta_name").value}
                    </td>
                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                        <div class="flex items-center">
                            <div class="displayImportsEditModal w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                <input type="hidden" name="meta_values[]" value="${document.querySelector("#meta_name").value}" class="${document.querySelector("#meta_name").value}" old-value="${document.querySelector("#meta_name").value}">
                                <i class="far fa-edit"></i>
                            </div>
                            <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300">
                                <i class="far fa-trash-alt"></i>
                            </div>
                        </div>
                    </td>
                `;
                document.querySelector("#tableBody").appendChild(tableRow)

                let displayModalsEdit = document.querySelectorAll(".displayImportsEditModal");

                if(document.querySelector("#hidden_value_meta_name")) {
                    if(document.querySelector("#hidden_value_meta_name").value == "") {
                        document.querySelector("#hidden_value_meta_name").remove();
                    }
                }
                if(document.querySelector("#attribute_value_id")) {
                    if(document.querySelector("#attribute_value_id").value == "") {
                        document.querySelector("#attribute_value_id").remove();
                    }
                }
                   

                document.querySelectorAll(".imports_values_row").forEach((row)=>{
                    row.addEventListener("click", ()=>{
                        document.querySelector("#edit_meta_value").value = row.getAttribute("meta_value");
                    })
                })

                let changeValue;
                let changeRow;

                // displayModalsEdit.forEach((displayEdit)=>{
                //     displayEdit.addEventListener("click", (e)=>{
                //         console.log(displayEdit.children[0].classList[0])
                //         e.preventDefault();
                //         document.querySelector(".EditModal").classList.add("importsMetaModalActive");
                //             document.querySelector("#edit_meta_value").addEventListener("input", ()=>{
                //                 document.querySelector(`.${displayEdit.children[0].classList[0]}`).value = document.querySelector("#edit_meta_value").value
                //             })
                //             document.querySelectorAll(".closeEditModalImports").forEach((resetData)=>{
                //             resetData.addEventListener("click", ()=>{
                //                 document.querySelector(`.${displayEdit.children[0].classList[0]}`).value = document.querySelector(`.${displayEdit.children[0].classList[0]}`).getAttribute("old-value")
                //             })
                            
                //         })

                //         document.querySelector(".saveImportsEditButton").addEventListener("click", ()=>{
                //             displayEdit.parentElement.parentElement.parentElement.children[1].innerHTML = document.querySelector("#edit_meta_value").value;
                //             document.querySelector(".EditModal").classList.remove("importsMetaModalActive");
                //         })

                //     })
                // })

                
                
            }
        })

        document.querySelector(".saveGlobalButton").addEventListener("click", ()=>{

            if(document.querySelector("#hidden_value_meta_name")) {
                if(document.querySelector("#hidden_value_meta_name").value == "") {
                    document.querySelector("#hidden_value_meta_name").remove();
                }
            }
            if(document.querySelector("#attribute_value_id")) {
                if(document.querySelector("#attribute_value_id").value == "") {
                    document.querySelector("#attribute_value_id").remove();
                }
            }

        })

        document.querySelectorAll(".closeModalImports").forEach((closeModal)=>{
            closeModal.addEventListener("click", ()=>{
                document.querySelector(".importsMetaModal").classList.remove("importsMetaModalActive");
            })
        }) 
        document.querySelectorAll(".closeEditModalImports").forEach((closeModal)=>{
            closeModal.addEventListener("click", ()=>{
                document.querySelector(".EditModal").classList.remove("importsMetaModalActive");
            })
        }) 


    </script>
    
@endsection