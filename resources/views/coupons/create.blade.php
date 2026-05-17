@extends('template')
@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
            <h1 class="lead">Crear <small class="lead">cupon</small></h1>
            <a href="{{ route('coupons.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
                Volver al listado <i class="fa fa-arrow-circle-left"></i>
            </a>
        </div>
        <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 sm:px-6 lg:px-8">
            <div class="bg-white rounded shadow p-3">
                <form action="{{ route('coupons.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 d-flex">
                        <h4 class="text-lg font-normal text-gray-900">Crear Cupón</h4>
                        <button type="submit" class="btn btn-sm btn-outline-success btn-size ml-auto">
                            Guardar <i class="fa fa-save"></i>
                        </button>
                    </div>
                    <hr class="mb-3">
                    <div class="form-group row">
                        <label for="discount_type" class="col-sm-4 col-form-label text-right">Tipo de Descuento: </label>
                        <div class="col-sm-3">
                            <select name="discount_type" id="discount_type" class="form-control form-control-sm">
                                <option value="percent">Porcentaje</option>
                                <option value="fixed_cart">Descuento Fijo Carrito</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="code">Código: </label>
                        <div class="col-sm-3">
                            <input type="text" name="code" id="code" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="name">Nombre: </label>
                        <div class="col-sm-4">
                            <input type="text" name="name" id="name" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="amount">Nº usos global: </label>
                        <div class="col-sm-2">
                            <input type="number" name="global_use" id="global_use" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="amount">Descuento: </label>
                        <div class="col-sm-2">
                            <div class="input-group input-group-sm mb-3">
                                <input type="number" name="amount" id="amount" step=".01"
                                    class="form-control form-control-sm">
                                <div class="input-group-append">
                                    <span class="input-group-text text-success"
                                        id="inputGroup-sizing-sm"><strong>%</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="individual_use" class="col-sm-4 col-form-label text-right">Un solo uso por usuario:
                        </label>
                        <div class="col-sm-3">
                            <select name="individual_use" id="individual_use" class="form-control form-control-sm">
                                <option value="true">Sí</option>
                                <option value="false">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="exclude_sale_items" class="col-sm-4 col-form-label text-right">Excluir productos en
                            oferta: </label>
                        <div class="col-sm-3">
                            <select name="exclude_sale_items" id="exclude_sale_items" class="form-control form-control-sm">
                                <option value="true">Sí</option>
                                <option value="false">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="minimum_amount">Importe mínimo: </label>
                        <div class="col-sm-2">
                            <input type="number" name="minimum_amount" id="minimum_amount" step=".01"
                                class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="end_date" class="col-sm-4 col-form-label text-right">Fecha expiración: </label>
                        <div class="col-sm-2">
                            <input type="date" name="end_date" id="end_date" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="estado" class="col-sm-4 col-form-label text-right">Estado:</label>
                        <div class="col-sm-3">
                            <select name="estado" id="estado" class="form-control form-control-sm">
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('#discount_type').on('change', function() {
            if ($(this).val() === 'percent') $('#inputGroup-sizing-sm').html('<strong>%</strong>');
            if ($(this).val() === 'fixed_cart') $('#inputGroup-sizing-sm').html('<strong>€</strong>');
        });
    </script>
@endsection
