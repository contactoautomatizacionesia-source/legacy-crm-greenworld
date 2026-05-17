@extends('template')

@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
            <h1 class="lead">Métodos por Agencia de Envío</h1>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i
                    class="fa fa-arrow-circle-left"></i></a>
        </div>
        <form class="needs-validation" novalidate
            action="/shippingagencymethods{{ $operation === 'edit' ? '/' . $agencym['id'] : '' }}" method="POST">
            <div
                class="mb-3 px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
                <div class="px-3 pt-6 pb-3 bg-white shadow-md rounded-md">
                    <div class="mb-3">
                        <h3 class="lead">Operaciones <small class="text-muted">de creación y edición de métodos por
                                agencia
                                de envío</small>.</h3>
                    </div>

                    @csrf
                    @if ($operation === 'edit')
                        @method('PUT')
                    @endif
                    <div class="form-row">
                        <div class="form-group col-md-2">
                            <label for="id">Id</label>
                            <input name="id" type="text" value="{{ $agencym['id'] ?? '' }}"
                                class="form-control form-control-sm" id="id" placeholder="NEW: {{ $new_id }}"
                                readonly>
                        </div>
                        <div class="form-group col-md-8">
                            <label for="title">Titúlo</label>
                            <input name="title" type="text" value="{{ $agencym['title'] ?? '' }}"
                                class="form-control form-control-sm" id="title" placeholder="Shipping Agency">
                        </div>
                        <div class="form-group col-md-2 text-center">
                            <label for="is_enabled">Habilitado</label>
                            <div class="form-check text-center">
                                <input name="is_enabled" type="checkbox" class="form-check-input" id="is_enabled"
                                    {{ isset($agencym['is_enabled']) ? ($agencym['is_enabled'] == 1 ? 'checked' : '') : '' }}>
                                <div class="invalid-feedback">Seleccione la habilitación.</div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-success btn-sm btn-size">Guardar <i
                            class='fas fa-save'></i></button>
                    @if ($operation == 'edit')
                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm btn-size">Cancelar <i
                                class="fa fa-arrow-circle-left"></i></a>
                    @endif
                </div>
            </div>
        </form>

        <div
            class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <div class="p-3 bg-white shadow rounded">
                <div class="mb-3">
                    <h3 class="lead">Listado <small class="text-muted">de métodos por agencia de envío</small>.</h3>
                </div>
                <div class="bg-light rounded-md">
                    <form id="formFilter" action="/shippingagencymethods" method="get">
                        <div class="input-group-sm row p-1">
                            <div class="col-md-1 text-center d-flex align-items-center"><span>Filtro: </span></div>
                            <div class="col-md-8">
                                <input type="text" name="filter_title" id="filter_title" value=""
                                    class="form-control form-control-sm border-0" placeholder="Método de Agencia">
                            </div>
                            <div class="col-md-2 text-center d-flex align-items-center"> </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-sm btn-outline-success px-1" data-toggle="tooltip"
                                    data-placement="top" title="Filtrar"><i class="fas fa-filter"></i></i></button>
                                <a href="/shippingagencymethods" class="btn btn-sm btn-secondary px-1" data-toggle="tooltip"
                                    data-placement="top" title="Reiniciar"><i class="fa fa-rotate-left"></i></a>
                            </div>
                        </div>
                    </form>
                </div>

            <table class="table table-sm">
                <thead class=" bg-mundoVerdeGreen text-white">
                    <tr>
                        <th scope="col" class="col-1">ID</th>
                        <th scope="col" class="col-8">Método</th>
                        <th scope="col" class="col-2 text-center">Habilitado</th>
                        <th scope="col" class="col-1">Operación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agenciesm as $row)
                        <tr>
                            <th scope="row">{{ $row['id'] }}</th>
                            <td>{{ $row['title'] }}</td>
                            <td class="text-center" @disabled(true)><input type="checkbox" name="select"
                                    {{ $row['is_enabled'] == 1 ? 'checked' : '' }}></td>
                            <td>
                                <div class="row m-0">
                                    <div class="col-md-6 p-0">
                                        <form id="formEdit" class="p-0"
                                            action="/shippingagencymethods/{{ $row['id'] }}/edit" method="GET">
                                            <button type="submit" class="btn btn-sm text-success" data-toggle="tooltip"
                                                data-placement="left" title="Editar"><i class='fas fa-edit'></i></button>
                                        </form>
                                    </div>
                                    <div class="col-md-6 p-0">
                                        <form id="formDestroy" class="p-0"
                                            action="/shippingagencymethods/{{ $row['id'] }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger" data-toggle="tooltip"
                                                data-placement="left" title="Borrar"><i
                                                    class='fas fa-eraser'></i></button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
</div>
    </div>

    <script type="text/javascript">
        $('#method_id').select2({
            theme: "bootstrap-5",
            containerCssClass: "select2--small",
            dropdownCssClass: "select2--small",
        });

        // $('#formDestroy').on('submit', function (e){
        //    debugger;

        //    $.confirm({
        //       title: 'CRM Mundoenverde',
        //       content: 'Desea eliminar el registro?',
        //       type: 'green',
        //       buttons: {
        //          cancel: function(){
        //             e.preventDefault();
        //          },
        //          ok: {
        //             text: "ok!",
        //             btnClass: 'btn-primary',
        //             keys: ['enter'],
        //             action: function(){
        //                debugger;
        //                //$('#formDestroy'+id).submit();
        //             }
        //          }
        //       }
        //    });
        // });
    </script>
@endsection
