@extends('template')
@section('content')
<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
<style>
   .library-grid {
      display: grid;
      grid-template-columns: repeat(10,1fr);
      width: 100%;
      gap: 15px;
   }

   .library-card {
      max-height: 125px;
      position: relative;
   }

   .delete-row-image {
      position: absolute;
      right: -9px;
      top: -9px;
      border: 1px solid #dc3545 !important;
      color: #dc3545;
      background: transparent;
      font-size: 13px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
   }

   .library-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      background-position: 50%;
   }

   body {
      background-color: #EDF7EF
   }

   .alert-success {
      max-width: 1486px;
      margin: 0 auto;
   }

   .alert-success p {
      margin-bottom: 0 !important;
   }

   .full-drop {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      padding: 15px;
      box-sizing: border-box;
      background: #ffffff8f;
      opacity: 0;
      visibility: hidden;
      transition: all .3s ease-in-out;
      z-index: 5555;
   }

   .dropArea-active {
      opacity: 1;
      visibility: initial;
   }

   .full-drop form {
      width: 100%;
      height: calc(100% - 30px);
      display: flex;
      align-items: center;
      justify-content: center;
      box-sizing: border-box;
   }
</style>
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3 mb-3">
      <h2 class="text-xl">Libreria de medios:</h2>
      <a class="btn btn-outline-light btn-sm btn-size ml-auto mr-2" href="{{ route('library.create') }}" title="Upload files">
         Añadir Nuevo <i class="fa fa-plus"></i>
      </a>
   </div>
   {{-- <div class="px-3 pt-3 pb-2 d-flex bg-white shadow rounded mx-6 my-3 mb-3">
      <h2 class="text-xl">Remanufacturar</h2>
      <a class="btn btn-outline-success btn-sm btn-size ml-auto" href="{{route('library.remanufacture')}}" title="Renombrar imagenes">
         Imagenes <i class="fa fa-cogs"></i>
      </a>
   </div> --}}
   <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mb-3">
      <div class="h-60px bg-white flex-1 items-center flex justify-between p-4 py-3 rounded shadow box-border max-w-screen-2xl w-full mx-auto">
         <div class="grid grid-cols-4 gap-4">
            <form id="formVisibility" action="{{route('library.index')}}" method="get" class="flex items-center gap-5 w-full">
               <select id="visibility" name="visibility" class="form-control">
                  <option {{!isset($_GET['visibility']) ? 'selected' : ''}} value=" ">Todos</option>
                  <option {{isset($_GET['visibility']) ? $_GET['visibility']==='true' ? 'selected' : '' : ''}} value="true">Existentes</option>
                  <option {{isset($_GET['visibility']) ? $_GET['visibility']==='false' ? 'selected' : '' : ''}} value="false">NoExistentes</option>
               </select>
            </form>
         </div>
         <div>
            <form action="{{route('library.index')}}" method="get" class="flex items-center gap-5 w-full">
               <label for="library_search" class="mr-1 text-sm font-normal text-gray-600 cursor-pointer">Buscar</label>
               <input type="search" name="library_search" id="library_search" class="px-2 py-1 rounded border !border-gray-900 font-normal text-sm w-64">
               <button class="px-4 py-1 bg-indigo-500 rounded-md hover:bg-indigo-700 duration-300 text-md text-white h-[30px] ml-[-30px] rounded-l-none">Buscar</button>
            </form>
         </div>
      </div>
   </div>

   <div class="full-drop bg-white shadow">
      <form method="post" action="{{ route('library.store') }}" enctype="multipart/form-data" class="dropzone" id="dropzone">
         @csrf
      </form>
   </div>

   @if ($message = Session::get('success'))
      <div class="alert alert-success">
         <p>{{ $message }}</p>
      </div>
   @endif

   <div style="margin-left: 24px !important; margin-right: 24px !important;" class="mx-auto pb-3 sm:px-6 lg:px-8 px-x sm:px-6 lg:px-8 pt-3 bg-white shadow rounded">
      <div class="row mb-3">
         @foreach ($libreria as $lib)
            <div class="card col-4">
               <div class="card-body p-1">
                  <div class="row p-0">
                     <div class="col-sm-4">
                        <img src="{{url($lib->url)}}" alt="{{explode('.', $lib->name)[0]}}" class="library-images" style="height: 280px; width: 100%; object-fit: contain;">
                     </div>
                     <div class="col-sm-8">
                        <p>Sku: <strong>{{explode('.', $lib->name)[0]}}</strong></p>
                        <p>Extensión: <strong>.{{explode('.', $lib->name)[1]}}</strong></p>
                        <p>Url: <strong>{{explode('/', $lib->url)[0]}}/</strong></p>
                        <form action="{{ route('library.destroy', $lib->id) }}" method="POST">
                           @csrf
                           @method('DELETE')

                           <div class="d-flex mt-3">
                              @if ($lib->exists)
                                 <div class="alert alert-success py-0 ml-auto pt-1" role="alert">Existe <i class="fa fa-check"></i></div>
                                 <a href="library/download/{{$lib->name}}" class="btn btn-outline-dark px-2 py-0 mr-1" data-toggle="tooltip" data-placement="top" itle="Descargar">
                                    <i class="fa fa-download"></i>
                                 </a>
                              @else
                                 <div class="alert alert-danger py-0 ml-auto pt-1 mr-4" role="alert">NoExiste <i class="fa fa-times"></i></div>
                              @endif
                              <button type="submit" title="delete" class="btn btn-outline-danger px-2 py-0">
                                 <i class="fa fa-shopping-basket"></i>
                              </button>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
      <div>{{ $libreria->links() }}</div>
   </div>
</div>
<script>
   $('#visibility').on('change', function(){
      $('#formVisibility').trigger('submit');
   });
</script>
@endsection
