@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Categorias del Blog</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form action="{{route('blog_category.index')}}" method="get" class="flex items-center w-full">
         <div class="bg-white rounded shadow mb-3 w-full">
            <div class="px-3 py-3 border-b border-gray-200">
               <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
            </div>
            <div class="w-full py-3 px-3 grid grid-cols-2 gap-10">
               <div class="mb-3 flex items-center">
                  <label for="name" class="px-4 text-sm flex items-center py-1 h-35px min-w-fit border border-r-0 bg-labelFilterBG border-labelFilterBorder rounded-l-md">Nombre</label>
                  <input type="text" name="name" id="name" class="h-35px text-sm border border-labelFilterBorder rounded-r-md w-full px-4" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
               </div>
            </div>
            <div class="px-3 py-3 d-flex">
               <button class="btn btn-secondary btn-sm btn-size ml-auto mr-2">
                  <i class="fas fa-redo mr-1"></i> Reiniciar Búsqueda
               </button>
               <button type="submit" class="btn btn-outline-success btn-sm btn-size rounded">
                  <i class="fas fa-search mr-1"></i></i> Buscar
               </button>
            </div>
         </div>
      </form>
      <div class="bg-white rounded shadow">
         <div class="d-flex p-3">
            <a href="{{ route('blog_category.create') }}" class="btn btn-outline-success btn-sm btn-size ml-auto">
               <i class="fa fa-plus"></i>
               Crear Categoria
            </a>
         </div>
         <div class="px-3 sm:px-6 lg:px-8 pb-3">
            <table class="min-w-full">
               <thead class="bg-mundoVerdeGreen">
                  <tr class="text-white">
                     <th></th>
                     <th scope="col" class="py-2 col-6">Nombre</th>
                     <th scope="col" class="py-2 col-4">Slug</th>
                     <th scope="col" class="py-2 col-1">Publicado</th>
                     <th scope="col" class="py-2 col-1 ">Modificar</th>
                  </tr>
               </thead>
               <tbody id="tableBody" class="bg-white">
                  @if ($blog_categories)
                     @foreach ($blog_categories as $blog)
                        <tr>
                           <td class="py-2 pl-4 pr-3"><i class="fas fa-arrows-alt-v"></i></td>
                           <td class="py-2">
                              <a href="#">{{$blog->name}}</a>
                           </td>
                           <td class="py-2">
                              <a href="#">{{$blog->slug}}</a>
                           </td>
                           <td class="py-2">
                              <div class="flex items-center">
                                 <label class="switch">
                                    <input class="publish_prod" data-id="{{$blog->id}}" data-status="{{$blog->publish}}" type="checkbox" name="publish_prod" id="publish_prod" {{ $blog->publish == 1  ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                 </label>
                              </div>
                           </td>
                           <td class="py-2 d-flex justify-content-center">
                              <a href="{{ route('blog_category.edit', $blog) }}"><i class="far fa-edit"></i></a>
                              <form action="{{ route('blog_category.destroy', $blog) }}" method="POST">
                                 @csrf
                                 @method('DELETE') 
                                 <button class="btn" type="submit" onclick="return confirm('¿Seguro que desea eliminar el idioma?')"><i class="far fa-trash-alt"></i></button>
                              </form> 
                           </td>
                        </tr>
                     @endforeach
                  @else
                     <tr>
                        <td colspan="5" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                           <span>No existen registros con estos criterios de búsqueda.</span>
                        </td>
                     </tr>
                  @endif
               </tbody>
            </table>
            <div class="mt-10">
               {{ $blog_categories->links() }}
            </div>
         </div>
      </div>
   </div>
</div>
<script>
   $(document).ready(function() {
      $('.publish_prod').on('change', function() {
         var productId = $(this).data('id');
         var status = $(this).prop('checked') ? 1 : 0;

         $.ajax({
            url: '/blog_categories/' + productId + '/status',
            method: 'POST',
            data: {
               _token: '{{ csrf_token() }}',
               published: status
            },
            success: function(response) {
               console.log(response.message);
            },
            error: function(xhr) {
               console.log(xhr.responseText);
            }
         });
      });
   });
</script>
@endsection