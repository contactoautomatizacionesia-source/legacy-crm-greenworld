@extends('template')
@section('content')
<div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
   <form action="{{route('attributes.index')}}" method="get" class="flex items-center gap-5 w-full">
      <div class="bg-white rounded-md mb-8">
         <div class="px-6 py-4 border-b border-gray-200">
               <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
         </div>
         <div class="py-8 px-6 grid grid-cols-4 gap-10">
               <div class="mb-6 flex items-center">
                  <label for="name" class="px-4 text-sm flex items-center py-1 h-35px w-150px border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Nombre</label>
                  <input type="text" name="name" id="name" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
               </div>
               <div class="mb-6 flex items-center">
                  <label for="slug" class="px-4 text-sm flex items-center py-1 h-35px w-150px border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Slug</label>
                  <input type="text" name="slug" id="slug" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4" @if(isset($_GET['slug'])) value="{{$_GET['slug']}}" @endif>
               </div>
               <div class="mb-6 flex items-center">
                  <label for="order" class="px-4 text-sm flex items-center py-1 h-35px w-150px border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Orden</label>
                  <select name="order" id="" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4">
                     <option value="1">Orden de presentación</option>
                     <option value="2">Orden de presentación (descendiente)</option>
                     <option value="3">Nombre</option>
                     <option value="4">Nombre (descendiente)</option>
                     <option value="5">Nombre interno</option>
                     <option value="6">Nombre interno (descendiente)</option>
                     <option value="7">Número de valores</option>
                     <option value="8">Número de valores (descendiente)</option>
                  </select>
               </div>
         </div>
         <div class="px-6 py-4 flex items-center justify-end">
               <div class="mr-6">
                  <button class="px-4 py-2 bg-reloadButtonBG hover:bg-reloadButtonHoverBG duration-300 text-white text-sm rounded"><i class="fas fa-redo mr-1"></i> Reiniciar Búsqueda</button>
               </div>
               <div>
                  <button type="submit" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 duration-300 text-white text-sm rounded"><i class="fas fa-search mr-1"></i></i> Buscar</button>
               </div>
         </div>
      </div>
   </form>
   <div class="px-3 py-3 bg-white rounded-md">
      <div class="mb-3 flex items-center justify-end">
         <a href="{{ route('attributes.create') }}">
            <button class="px-6 py-2 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
               <img class="w-16px mr-2" src="images/plus.png" alt=""> 
               <span>Crear Atributo</span>
            </button>
         </a>
      </div>
      <div class="sm:px-6 lg:px-8">
         <div class="flex flex-col">
            <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
               <div class="inline-block min-w-full py-2 align-middle">
                  <div class="overflow-hidden ring-1 ring-transparent ring-opacity-5">
                  <table class="min-w-full">
                     <thead class="bg-mundoVerdeGreen">
                        <tr>
                        <th class="mx-w-50px py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6"><i class="fas fa-sort-amount-down-alt"></i></th>
                        <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6"><i class="fas fa-sort-amount-down-alt mr-1"></i> Nombre</th>
                        <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white"><i class="fas fa-sort-amount-down-alt mr-1"></i> SLUG</th>
                        <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Tipo</th>
                        <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white"><i class="fas fa-sort-amount-down-alt mr-1"></i>Número de valores</th>
                        <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white"><i class="fas fa-sort-amount-down-alt mr-1"></i>Busqueda</th>
                        <th scope="col" class="relative py-2 pl-3 pr-4 sm:pr-6 text-sm font-semibold text-white text-left">Modificar</th>
                        </tr>
                     </thead>
                     <tbody id="tableBody" class="bg-white">
                        @if (Count($Attributes) > 0)
                           @foreach ($Attributes as $attribute)
                              <tr>
                                 <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer"><i class="fas fa-arrows-alt-v"></i></td>
                                 <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                    <a href="#">{{$attribute->name}}</a>
                                 </td>
                                 <td class="w-1/4 whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$attribute->slug}}</td>
                                 <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$attribute->attribute_type}}</td>
                                 <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$attribute->attribute_values_order}}</td>
                                 <td class="whitespace-nowrap px-3 py-2 text-sm text-gray-900 text-center">
                                    <span class="text-success text-bold">
                                       {!! $attribute->search === 1 ? '<i class="fa fa-check"></i>' : '' !!}
                                    </span>
                                 </td>
                                 <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                                    <div class="flex items-center">
                                    <a href="{{ route('attributes.edit', $attribute) }}">
                                       <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                          <i class="far fa-edit"></i>
                                       </div>
                                    </a>
                                       <div>
                                          <form action="{{ route('attributes.destroy', $attribute) }}" method="POST">
                                             @csrf
                                             @method('DELETE') 
                                             <button onclick="return confirm('¿Seguro que desea eliminar el producto?')" class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit">
                                                <i class="far fa-trash-alt"></i>
                                             </button> 
                                          </form> 
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                           @endforeach
                        @else
                           <tr>
                              <td colspan="6" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                                 <span>No existen atributos con estos criterios de búsqueda.</span>
                              </td>
                           </tr>
                        @endif
                     </tbody>
                  </table>
                  <div class="mt-10">
                     {{ $Attributes->links() }}
                  </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection