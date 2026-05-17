@extends('template')

@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
            <h1 class="lead">Sedes de recogida</h1>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i
                    class="fa fa-arrow-circle-left"></i></a>
        </div>
        <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="p-3 bg-white shadow-md rounded-md mb-3">
                <div class="mb-3">
                    <h3 class="lead">Operaciones <small>de creación y edición de sedes de recogidas</small>.</h3>
                </div>
                <form class="needs-validation" novalidate
                    action="/shippingsede{{ $operation === 'edit' ? '/' . $sede['id'] : '' }}" method="POST">
                    @csrf
                    @if ($operation === 'edit')
                        @method('PUT')
                    @endif
                    <div class="form-row">
                        <div class="form-group col-md-1 d-none">
                            <label for="id">Id</label>
                            <input name="id" type="hidden" value="{{ $sede['id'] ?? '' }}"
                                class="form-control form-control-sm" id="id" placeholder="NEW: {{ $new_id }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="provider_name">Nombre del proveedor</label>
                            <div class="input-group">
                                <input name="provider_name" type="text" value="{{ $sede['provider_name'] ?? '' }}"
                                    size="45" class="form-control form-control-sm" id="provider_name"
                                    placeholder="altadex" required>
                                <div class="invalid-feedback">Introduzca el nombre del proveedor.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="pickup_address">Dirección recogida</label>
                            <div class="input-group">
                                <input name="pickup_address" type="text" value="{{ $sede['pickup_address'] ?? '' }}"
                                    size="45" class="form-control form-control-sm" id="pickup_address"
                                    placeholder="C/ oro 18" required>
                                <div class="invalid-feedback">Introduzca la dirección recogida.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="pickup_city">Población recogida</label>
                            <div class="input-group">
                                <input name="pickup_city" type="text" value="{{ $sede['pickup_city'] ?? '' }}"
                                    size="45" class="form-control form-control-sm" id="pickup_city"
                                    placeholder="Mataro" required>
                                <div class="invalid-feedback">Introduzca la población recogida.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="pickup_province">Provincia recogida</label>
                            <div class="input-group">
                                <input name="pickup_province" type="text" value="{{ $sede['pickup_province'] ?? '' }}"
                                    size="45" class="form-control form-control-sm" id="pickup_province"
                                    placeholder="Madrid" required>
                                <div class="invalid-feedback">Introduzca la provincia recogida.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="postal_code">CP (Código postal)</label>
                            <div class="input-group">
                                <input name="postal_code" type="text" value="{{ $sede['postal_code'] ?? '' }}"
                                    size="45" class="form-control form-control-sm" id="postal_code" placeholder="28778"
                                    required>
                                <div class="invalid-feedback">Introduzca el código postal.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="country">País (entrar solo iniciales)</label>
                            <div class="input-group">
                                <input name="country" type="text" value="{{ $sede['country'] ?? '' }}" size="45"
                                    class="form-control form-control-sm" id="country" placeholder="ES" required>
                                <div class="invalid-feedback">Introduzca el país.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="phone">Teléfono</label>
                            <div class="input-group">
                                <input name="phone" type="text" value="{{ $sede['phone'] ?? '' }}" size="45"
                                    class="form-control form-control-sm" id="phone" placeholder="34567894" required>
                                <div class="invalid-feedback">Introduzca el teléfono.</div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-success btn-sm btn-size">Guardar <i
                            class='fas fa-save'></i></button>
                    @if ($operation == 'edit')
                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm btn-size">Cancelar <i
                                class="fa fa-arrow-circle-left"></i></a>
                    @endif
                </form>
            </div>
        </div>
        <div class="px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="p-3 bg-white shadow-md rounded-md">
                <div class="mb-3">
                    <h3 class="lead">Listado <small class="text-muted">de sedes de recogida</small>.</h3>
                </div>
                <div class="mb-3 bg-light rounded-md">
                    <form id="formFilter" action="/shippingsede" method="get">
                        <div class="mb-3 input-group-sm row p-1">
                            <div class="col-md-1 text-center d-flex align-items-center"><span>Filtro: </span></div>
                            <div class="col-md-3"><input type="text" name="filter_provider" id="filter_provider"
                                    value="{{ $filter_provider }}" class="form-control form-control-sm border-0"
                                    placeholder="Proveedor"></div>
                            <div class="col-md-3"><input type="text" name="filter_city" id="filter_city"
                                    value="{{ $filter_city }}" class="form-control form-control-sm border-0"
                                    placeholder="Ciudad"></div>
                            <div class="col-md-4"><input type="text" name="filter_province" id="filter_province"
                                    value="{{ $filter_province }}" class="form-control form-control-sm border-0"
                                    placeholder="Provincia"></div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-sm btn-outline-success px-1" data-toggle="tooltip"
                                    data-placement="top" title="Filtrar"><i class="fas fa-filter"></i></button>
                                <a href="/shippingsede" class="btn btn-sm btn-secondary px-1" data-toggle="tooltip"
                                    data-placement="top" title="Reiniciar"><i class="fa fa-rotate-left"></i></a>
                            </div>
                        </div>
                    </form>
                </div>
                <table class="table table-sm">
                    <thead class="bg-success text-white">
                        <tr>
                            <th scope="col" class="col-1">ID</th>
                            <th scope="col" class="col-2">Proveedor</th>
                            <th scope="col" class="col-2">Ciudad</th>
                            <th scope="col" class="col-2">Provincia</th>
                            <th scope="col" class="col-2">Dirección</th>
                            <th scope="col" class="col-1">CP</th>
                            <th scope="col" class="col-1">País</th>
                            <th scope="col" class="col-1">Teléfono</th>
                            <th scope="col" class="col-1">Operación</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sedes as $row)
                            <tr>
                                <th scope="row">{{ $row['id'] }}</th>
                                <td>{{ $row['provider_name'] }}</td>
                                <td>{{ $row['pickup_city'] }}</td>
                                <td>{{ $row['pickup_province'] }}</td>
                                <td>{{ $row['pickup_address'] }}</td>
                                <td>{{ $row['postal_code'] }}</td>
                                <td>{{ $row['country'] }}</td>
                                <td>{{ $row['phone'] }}</td>
                                <td>
                                    <div class="row m-0">
                                        <div class="col-md-6 p-0">
                                            <form id="formEdit" class="p-0"
                                                action="/shippingsede/{{ $row['id'] }}/edit" method="GET">
                                                <button type="submit" class="btn btn-sm text-success"
                                                    data-toggle="tooltip" data-placement="left" title="Editar"><i
                                                        class='fas fa-edit'></i></button>
                                            </form>
                                        </div>
                                        <div class="col-md-6 p-0">
                                            <form id="formDestroy" class="p-0"
                                                action="/shippingsede/{{ $row['id'] }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-danger"
                                                    data-toggle="tooltip" data-placement="left" title="Borrar"><i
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
@endsection
