@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-sm rounded mx-6 my-3">
      <h1 class=" lead">Proveedores</h1>
      <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form action="{{route('suppliers.index')}}" method="get" class="flex items-center gap-5 w-full">
         <div class="bg-white rounded shadow-sm mb-3 w-100">
            <div class="border-b border-gray-200 pb-3 p-3">
               <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
            </div>
            <div class="form-row p-3">
               <div class="input-group input-group-sm col-md-3">
                  <div class="input-group-prepend">
                     <span for="name" class="input-group-text">Nombre</span>
                  </div>
                  <input type="text" name="name" id="name" class="form-control" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
               </div>
               <div class="input-group input-group-sm col-md-3">
                  <div class="input-group-prepend">
                     <span for="name" class="input-group-text">Slug</span>
                  </div>
                  <input type="text" name="slug" id="slug" class="form-control" @if(isset($_GET['slug'])) value="{{$_GET['slug']}}" @endif>
               </div>
            </div>
            <div class="d-flex p-3">
               <button class="btn btn-sm btn-secondary btn-size mr-1"><i class="fas fa-redo mr-1"></i> Reiniciar Búsqueda</button>
               <button type="submit" class="btn btn-sm btn-outline-success btn-size"><i class="fas fa-search mr-1"></i></i> Buscar</button>
            </div>
         </div>
      </form>
      <div class="bg-white rounded shadow-md">
         <div class="p-3 d-flex">
            <a href="{{ route('suppliers.create') }}" class="btn btn-sm btn-outline-secondary btn-size ml-auto">
               Crear Proveedor <i class="fa fa-plus"></i>
            </a>
         </div>
         <table class="min-w-full">
            <thead class="bg-success text-white">
               <tr>
                  <th scope="col" class="col-sm-1 py-2 text-left"></th>
                  <th scope="col" class="col-sm-5 py-2 text-left">Nombre</th>
                  <th scope="col" class="col-sm-4 py-2 text-left">Slug</th>
                  <th scope="col" class="col-sm-1 py-2 text-center">Modificar</th>
               </tr>
            </thead>
            <tbody id="tableBody" class="bg-white">
               @if (count($suppliers) > 0)
                  @foreach ($suppliers as $supplier)
                     <tr>
                        <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer"><i class="fas fa-arrows-alt-v"></i></td>
                        <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                           <a href="#">{{$supplier->name}}</a>
                        </td>
                        <td class="w-1/4 whitespace-nowrap px-3 py-2 text-sm text-gray-900">{{$supplier->slug}}</td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                           <div class="flex items-center">
                              <a href="{{ route('suppliers.edit', $supplier) }}">
                                 <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-2 hover:bg-indigo-600 hover:text-white duration-300">
                                    <i class="far fa-edit"></i>
                                 </div>
                              </a>
                              <div>
                                 <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST">
                                    @csrf
                                    @method('DELETE') 
                                    <div>
                                       <button class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full hover:bg-red-600 hover:text-white duration-300" type="submit" onclick="return confirm('¿Seguro que desea eliminar el producto?')"><i class="far fa-trash-alt"></i></button>
                                    </div>
                                 </form> 
                              </div>
                           </div>
                        </td>
                     </tr>
                  @endforeach
               @else
                  <tr>
                     <td colspan="5" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                        <span>No existen proovedores con estos criterios de búsqueda.</span>
                     </td>
                  </tr>
               @endif
            </tbody>
         </table>
         <div class="p-3">{{ $suppliers->links() }}</div>
      </div>
   </div>
</div>    
@endsection