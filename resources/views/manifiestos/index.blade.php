@extends('template')

@section('content')
{{-- <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">
    <h1 class="text-lg">Manifiestos</h1>
</div> --}}
<?php use Carbon\Carbon; ?>
<div class="mt-6 p-4 pb-6 max-w-screen-2xl mx-auto sm:px-6 lg:px-8 mt-8">
    <div class="flex items-center justify-between">

        <div>
            <p>Manifiestos a Generar: {{$orders->count()}}</p>
        </div>

        <div class="flex items-center">
            <div>
                <button onclick="selectedManifiestos()" type="button" class="inline-flex items-center h-30px box-border mr-3 px-3 py-2 border border-transparent text-xs leading-4 font-medium rounded-sm shadow-sm text-white bg-gray-500 hover:bg-gray-700 duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Exportar Selecionados
                </button>
            </div>
            <div>
                <a href="{{route('manifiestos.all')}}" type="button" class="inline-flex items-center h-30px box-border mr-3 px-3 py-2 border border-transparent text-xs leading-4 font-medium rounded-sm shadow-sm text-white bg-gray-500 hover:bg-gray-700 duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    Exportar Todos los Manifiestos
                </a>
            </div>
            <div>
              <div>
                  <button id="btn-exclude" type="button" class="inline-flex items-center h-30px box-border mr-3 px-3 py-2 border border-transparent text-xs leading-4 font-medium rounded-sm shadow-sm text-white bg-gray-500 hover:bg-gray-700 duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                      Excluir Selecionados
                  </button>
              </div>
          </div>
        </div>

    </div>

    <div>
        <div class="flex flex-col mt-4">
            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
              <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                  <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-mundoVerdeGreen border-t border-gray-200">
                      <tr>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            <input class="pointer h-6 w-6 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" type="checkbox" id="selectedAll">
                          </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                          Creado
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                          Estado
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            #Pedido
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            Cliente
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            Total
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            Metodo Envio
                        </th>
                        <th scope="col" class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                            Tipo de pago
                        </th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($orders as $order)
                        <tr>
                            <td class="pl-3 pt-1">
                                <input class="pointer h-6 w-6 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 secundaryCheckboxes" type="checkbox" name="selected_orders[]" id="" value="{{$order->order_id}}">
                            </td>
                          <td class="px-3 py-2 whitespace-nowrap text-sm">
                            <p>{{Carbon::parse($order->created_at)->diffForHumans()}}</p> 
                          </td>
                          <td class="status px-3 py-2 whitespace-nowrap">
                              <div class="gap-2">
                                  <span class="text-blue-600 font-bold"> {{$order->status}}</span>
                              </div>
                          </td>
                          <td class="px-3 py-2 whitespace-nowrap text-blue-800 text-sm">
                              <a href="{{ route('orders.edit', $order->order_id) }}">
                                {{$order->order_id}}
                              </a>
                          </td>
                          <td class="px-3 py-2 whitespace-nowrap">
                              <div class="text-sm cursor-pointer">
                                  {{$order->billing_first_name}} {{$order->billing_last_name}}
                              </div>
                          </td>
                          <td class="px-3 py-2 whitespace-nowrap">
                              <div class="flex items-center">
                                  <div class="text-sm mr-2">
                                    ${{$order->total}}
                                  </div>
                                  <div class="cursor-pointer w-30px h-30px flex items-center justify-center rounded-full border border-mundoVerdeGreen text-xs text-mundoVerdeGreen hover:bg-indigo-500 hover:text-white duration-200">
                                      <i class="fas fa-undo-alt" aria-hidden="true"></i>
                                  </div>
                              </div>
                          </td>
                          <td class="px-3 py-2 whitespace-nowrap text-sm">
                            {{$order->payment_method}}
                          </td>
                          <td class="px-3 py-2 whitespace-nowrap text-sm">
                            {{$order->payment_method_title}}
                          </td>
                        </tr>         
                        @endforeach
                    <!-- More people... -->
                </tbody>
                  </table>
                </div>
              </div>
            </div>
        </div>

    </div>

</div>

<div class="loading">
  <img src="{{config('app.url')}}/images/loading.png" alt="">
  <span>Cargando...</span>
  <p>Esto puede demorar un poco</p>
</div>

<style>

  .loading {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      overflow: hidden;
      background-color: #000;
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 25px;
      transition: .6s ease-in-out;
  }
  .loadingActive {
      display: flex;
      transition: .6s ease-in-out;
  }
  .loading img {
      max-width: 64px;
      animation-name: loading;
      animation-duration: 2s;
      animation-iteration-count: infinite;
  }
  .loading span {
      font-size: 18px;
      color: #fff;
  }
  .loading p {
      font-size: 16px;
      color: #fff;
  }

  @keyframes loading {
      0% {
          transform: rotate(360deg);
      }
      100% {
          transform: rotate(720deg);
      }
  }

</style>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>

$(document).ready(function() {
  var $checkAll = $('#selectedAll');
  var $checkBoxes = $('.secundaryCheckboxes');

  $checkAll.click(function() {
    $checkBoxes.prop('checked', $checkAll.prop('checked'));
  });

  $checkBoxes.click(function() {
    var allChecked = true;
    $checkBoxes.each(function() {
      if (!this.checked) {
        allChecked = false;
      }
    });
    $checkAll.prop('checked', allChecked);
  });
});

  

  $(document).ready(function() {
        $('#btn-exclude').click(function() {
            var selected_orders = $('input[type=checkbox]:checked').map(function() {
                return $(this).val();
            }).get();
            if (selected_orders.length > 0) {
                $('.loading').addClass('loadingActive');
                $.ajax({
                    url: "{{ route('excluir-manifiesto') }}",
                    type: 'POST',
                    data: {
                      selected_orders: selected_orders,
                      _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log('Registros actualizados correctamente');
                        location.reload();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Error al actualizar registros');
                    }
                });
            } else {
                alert("Debe seleccionar al menos 1 registro");
            }
        });
    });

</script>

@endsection