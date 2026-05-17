@extends('template')
@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
            <h1 class="lead">Cupones</h1>
            <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
                Atras <i class="fa fa-arrow-circle-left"></i>
            </a>
        </div>
        <div
            class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <form action="{{ route('coupons.index') }}" method="get" class="flex items-center gap-5 w-full">
                <div class="bg-white shadow rounded mb-3 w-full">
                    <div class="p-3 border-b border-gray-200">
                        <h4 class="text-lg font-normal text-gray-900">Filtros</h4>
                    </div>
                    <div class="input-group p-3 w-50">
                        <div class="input-group-prepend">
                            <span class="input-group-text" id="code">Código</span>
                        </div>
                        <input type="text" name="code" id="code" class="form-control"
                            @if (isset($_GET['code'])) value="{{ $_GET['code'] }}" @endif>
                    </div>
                    <div class="p-3 flex items-center justify-end">
                        <button class="btn btn-sm btn-secondary btn-size mr-1">
                            <i class="fas fa-redo mr-1"></i> Reiniciar Búsqueda
                        </button>
                        <button type="submit" class="btn btn-sm btn-outline-success btn-size">
                            <i class="fas fa-search mr-1"></i></i> Buscar
                        </button>
                    </div>
                </div>
            </form>

            <div class="bg-white shadow rounded p-3">
                <div class="d-flex mb-3">
                    <h3 class="lead">Listado <small class="text-muted">de cupones</small>.</h3>
                    <a href="{{ route('coupons.create') }}" class="btn btn-outline-success btn-sm btn-size ml-auto">
                        <i class="fa fa-plus"></i>
                        Crear Cupón
                    </a>
                </div>
                <table id="tableCoupones" class="table">
                    <thead class="bg-mundoVerdeGreen text-white">
                        <tr>
                            <th class="py-2"></th>
                            <th scope="col" class="col-1 py-2">Tipo</th>
                            <th scope="col" class="col-2 py-2">Codigo</th>
                            <th scope="col" class="col-6 py-2">Nombre</th>
                            <th scope="col" class="col-1 py-2 text-center">Cantidad</th>
                            <th scope="col" class="col-1 py-2 text-center">Monto Minimo</th>
                            <th scope="col" class="col-1 py-2 text-center">Fecha Expira</th>
                            <th scope="col" class="col-1 py-2 text-center">Estado</th>
                            <th class="text-center bg-gray-200 text-muted">Acción</th>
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

        var table = $('#tableCoupones').DataTable({
            ajax: {
                type: 'GET',
                url: '/coupons/json',
                beforeSend: function() {
                    loadingModal.show();
                },
                complete: function() {
                    loadingModal.hide();
                },
            },
            columns: [{
                    className: 'text-left',
                    data: 'id',
                    render: function(data, type, row) {
                        var html = '<i class="fas fa-arrows-alt-v"></i>';
                        return html;
                    }
                },
                {
                    data: 'discount_type'
                },
                {
                    data: 'code'
                },
                {
                    data: 'name'
                },
                {
                    data: 'amount'
                },
                {
                    data: 'minimum_amount'
                },
                {
                    data: 'end_date',
                    render: function(data, type, row) {
                        var strDate = '';
                        if (data !== null) {
                            var date = new Date(data);
                            strDate = date.getDay().toString().padStart(2, '0') + '/' + (date.getMonth() +
                                1).toString().padStart(2, '0') + '/' + date.getFullYear();
                        }

                        return strDate;
                    }
                },
                {
                    data: 'estado',
                    className: 'text-center',
                    render: function(data, type, row) {
                        if (data === 'activo') {
                            return '<span class="badge bg-success">Activo</span>';
                        } else {
                            return '<span class="badge bg-danger">Inactivo</span>';
                        }
                    }
                },
                {
                    className: 'text-center d-flex justify-content-center bg-gray-200',
                    render: function(data, type, row) {
                        var html = '';

                        html += '<a href="/coupons/' + row.id +
                            '/edit" class="btn text-success text-xl" title="Editar" data-toggle="tooltip" data-placement="top">';
                        html += '<i class="fa fa-edit"></i>';
                        html += '</a>';

                        html += '<form id="formDestroy" action="/coupons/' + row.id + '" method="POST">';
                        html += '@csrf';
                        html += '@method('DELETE')';
                        html +=
                            '<button type="submit" onclick="validar()" class="btn text-danger text-xl" data-toggle="tooltip" data-placement="top" title="Eliminar">';
                        html += '<i class="fa fa-trash"></i>';
                        html += '</button>';
                        html += '</form>';

                        return html;
                    }
                }
            ],
            order: [
                [6, 'desc']
            ]
        });

        function validar() {
            if (confirm("¿Desea eliminar?") === false) event.preventDefault();
        }
    </script>
@endsection
