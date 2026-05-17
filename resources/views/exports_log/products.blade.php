@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class=" lead">Exportaciones Anteriores</h1>
      <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="p-3 text-white bg-white shadow rounded mx-6 my-3">
      <table id="tableProductExports" class="table display nowrap w-100 border-bottom border-bottom-1">
         <thead class="bg-mundoVerdeGreen text-white">
            <tr>
               <th class="col-1">Nº</th>
               <th class="col-1">Fecha</th>
               <th class="col-3 text-left">Tipo</th>
               <th class="col-3 text-center">Productos</th>
               <th class="col-2 text-center">Descargar</th>
            </tr>
         </thead>
     </table>
   </div>
</div>
<script>

   new DataTable('#tableProductExports', {
      ajax: { 
         type: 'POST',
         url: '/exports/products',
         data: { 
            '_token': $('meta[name="csrf-token"]').attr('content'), 
            'type': 'Productos' 
         }
      },
      columns: [
         { 
            className: 'text-center',
            data: 'id', 
            render: function( data, type, row ){
               var html = data;
               return html;
            }
         },{ 
            className: 'text-center',
            data: 'created_at', 
            render: function( data, type, row ){
               const htmlDate = new Date(data);
               return htmlDate.toLocaleDateString('es-ES');
            }
         },{ 
            className: 'text-center',
            data: 'type'
         },{ 
            className: 'text-center',
            data: 'quantity' 
         },{ 
            className: 'text-center',
            data: 'file_name',
            render: function( data, type, row ){
               var html = '';

               html+= '<a href="/storage/exports/products/"'+ data +'"';
                  html+= 'download class="px-3 py-2 bg-mundoVerdeGreen text-white text-xs max-w-fit rounded">';
                  html+= '<i class="fas fa-cloud-download-alt"></i>';
               html+= '</a>';

               return html;
            }
         }
      ],
      order: [
         [ 0, 'desc' ]
      ]
   });

</script>
@endsection
