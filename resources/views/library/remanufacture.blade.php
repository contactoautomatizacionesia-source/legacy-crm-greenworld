@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3 mb-3">
      <h2 class="text-xl">Remanufacturar imagenes:</h2>
      <a class="btn btn-outline-light btn-sm btn-size ml-auto" href="{{ route('library.index') }}" title="return to index">
         Regresar <i class="fa fa-arrow-circle-o-left"></i>
      </a>
   </div>
   <div class="p-3 bg-white shadow rounded mx-6 my-3 mb-3">
      <div class="d-flex mb-3">
         <h2 class="text-xl">Listado de recursos.</h2>
         <a class="btn btn-outline-success btn-sm btn-size ml-auto mr-1" href="{{route('library.process')}}" title="Procesar">
            Procesar <i class="fa fa-cogs"></i>
         </a>
         <a class="btn btn-outline-secondary btn-sm btn-size" href="{{route('library.backup')}}" title="Backup">
            Backup <i class="fa fa-cloud"></i>
         </a>
      </div>
      <div class="table-responsive-sm ">
         <table id="tableImagens" class="table">
            <thead class="bg-mundoVerdeGreen text-white">
               <tr>
                  <th scope="col" class="py-2">ID</th>
                  <th scope="col" class="col-1 py-2">Física</th>
                  <th scope="col" class="col-2 py-2">Sku</th>
                  <th scope="col" class="py-2">Imagenes</th>
                  <th scope="col" class="py-2">Imagenes Old</th>
               </tr>
            </thead>
            <tbody></tbody>
         </table>
      </div>
   </div>
</div>
@include('loading-modal')
<script>
var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

var table = $('#tableImagens').DataTable({
   ajax: { 
      type: 'GET',
      url: '/library/json',
      beforeSend: function() {
         loadingModal.show();
      },
      complete: function() {
         loadingModal.hide();
      },
   },
   columns: [
      { data: 'id' },
      { 
         className: 'text-center text-warning',
         data: 'id', 
         render: function(data, type, row) {
            var html = '<i class="fa fa-check"></i>';
            return html;
         }
      },      
      { data: 'sku' },
      {
         data: 'images', 
         render: function(data, type, row) {
            var images = data.split(',');
            var html = '';

            html+= '<ul class="list-unstyled">';
            images.forEach(element => {
               html+= '<li>'+element+'</li>';
            });
            html+= '</ul>';

            return html;
         }
      },{
         data: 'images', 
         render: function(data, type, row) {
            var html = '';

            html+= '<ul class="list-unstyled">';
            for(var i = 0; i <= 20; i++) {
               if(row['images_'+i] !== null) {
                  html+= '<li>'+row['images_'+i]+'</li>';
               }
            }
            html+= '</ul>';

            return html;
         }
      },
   ],
   order: []
});
</script>
@endsection