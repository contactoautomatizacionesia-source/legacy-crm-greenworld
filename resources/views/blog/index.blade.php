@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Entradas del Blog</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <form action="{{route('blog.index')}}" method="get" class="flex items-center gap-5 w-full mb-3">
         <div class="bg-white rounded shadow w-full p-3">
            <h4 class="text-lg font-normal text-gray-900 mb-3">Filtros</h4>
            <hr class="mb-3">
            <div class="input-group mb-3 col-6 p-0">
               <div class="input-group-prepend">
                  <span class="input-group-text" id="basic-addon1">Nombre </span>
               </div>               
               <input type="text" name="name" id="name" class="form-control" @if(isset($_GET['name'])) value="{{$_GET['name']}}" @endif>
            </div>
            <div class="d-flex">
               <button class="btn btn-sm btn-outline-secondary btn-size mr-1 ml-auto">
                  Reiniciar Búsqueda <i class="fas fa-redo mr-1"></i>
               </button>
               <button type="submit" class="btn btn-sm btn-outline-success btn-size">
                  Buscar <i class="fas fa-search mr-1"></i></i>
               </button>
            </div>
         </div>
      </form>
      <div class="bg-white rounded shadow p-3">
         <div class="mb-3 d-flex">
            <h1 class="lead">Listado de entradas del blog.</h1>
            <a href="{{ route('blog.create') }}" type="button" class="btn btn-sm btn-outline-success btn-size ml-auto">
               Crear Entrada <i class="fa fa-plus-square"></i>
            </a>
         </div>
         <table id="tablePost" class="table display nowrap w-100">
            <thead class="bg-mundoVerdeGreen text-white">
               <tr>
                  <th class="text-left"></th>
                  <th class="col-11">Nombre</th>
                  {{-- <th class="col-3 text-left">Slug</th> --}}
                  {{-- <th class="col-5 text-center">Descripcion</th> --}}
                  <th class="col-1 text-center">Publicado</th>
                  <th class="text-center bg-gray-200 text-muted">Acción</th>
               </tr>
            </thead>
         </table>
      </div>
   </div>
</div>
@include('loading-modal')
<script>
var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

var table = $('#tablePost').DataTable({
   ajax: { 
      type: 'GET',
      url: '/blogs/json',
      beforeSend: function() {
         loadingModal.show();
      },
      complete: function() {
         loadingModal.hide();
      },
   },
   columns: [
      { 
         className: 'text-left col-1',
         data: 'id',
         render: function( data, type, row ){
            var html = '<i class="fas fa-arrows-alt-v"></i>';

            return html;
         }
      },{ 
         className: 'text-left col-2',
         data: 'name'
      },
      // { 
      //    className: 'text-left col-1',
      //    data: 'slug'
      // },
      // { 
      //    className: 'text-center col-5',
      //    data: 'description',
      //    render: function( data, type, row ){
      //       var html = '<textarea rows="8" class="border-0 w-100">'+ data +'</textarea>';
      //       return html;
      //    }
      // },
      { 
         className: 'text-center col-1',
         data: 'publish',
         render: function( data, type, row ){
            var html = '';

            html+= '<div class="flex items-center">';
               html+= '<label class="switch">';
                  html+= '<input class="publish_prod" data-id="'+row.id+'" data-status="'+data+'" type="checkbox" name="publish_prod" id="publish_prod" '+ ( data==1 ? 'checked' : '' ) +'>';
                  html+= '<span class="slider round"></span>';
               html+= '</label>';
            html+= '</div>';

            return html;
         }
      },{ 
         className: 'text-center d-flex justify-content-center bg-gray-200',
         render: function( data, type, row ){
            var html= '';

            html+= '<a href="/blog/'+row.id+'/edit" class="btn text-success text-xl py-0 px-1" title="Editar" data-toggle="tooltip" data-placement="top">';
               html+= '<i class="fa fa-edit"></i>';
            html+= '</a>';

            html+= '<form id="formDestroy" action="/blog/'+row.id+'" method="POST">';
               html+= '@csrf';
               html+= '@method("DELETE")';
               html+= '<button type="submit" onclick="validar()" class="btn text-danger text-xl py-0 px-1" data-toggle="tooltip" data-placement="top" title="Eliminar">';
                  html+= '<i class="fa fa-trash"></i>';
               html+= '</button>';
            html+= '</form>';

            return html;
         }
      }
   ],
   order: [
      [ 0, 'desc' ]
   ]
});

$(document).ready(function() {
   $('.publish_prod').on('change', function() {
      var productId = $(this).data('id');
      var status = $(this).prop('checked') ? 1 : 0;
      $.ajax({
         url: '/blogs/' + productId + '/status',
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