@extends('template')
@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
            <h1 class="lead">Modificar <small class="lead">el cupon</small></h1>
            <a href="{{ route('coupons.index') }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
                Volver al listado <i class="fa fa-arrow-circle-left"></i>
            </a>
        </div>
        <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 sm:px-6 lg:px-8">
            <div class="bg-white rounded shadow p-3">
                <form action="{{ route('coupons.update', $coupon) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3 d-flex">
                        <h4 class="text-lg font-normal text-gray-900">Datos del Cupón</h4>
                        <button type="submit" class="btn btn-sm btn-outline-success btn-size ml-auto">
                            Guardar <i class="fa fa-save"></i>
                        </button>
                    </div>
                    <hr class="mb-3">
                    <div class="form-group row">
                        <label for="discount_type" class="col-sm-4 col-form-label text-right">Tipo de Descuento</label>
                        <div class="col-sm-3">
                            <select name="discount_type" id="discount_type" class="form-control form-control-sm">
                                <option value="percent" @if ($coupon->discount_type === 'percent') selected @endif>Porcentaje
                                </option>
                                <option value="fixed_cart" @if ($coupon->discount_type === 'fixed_cart') selected @endif>Descuento Fijo
                                    Carrito</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="code">Código</label>
                        <div class="col-sm-2">
                            <input type="text" name="code" id="code" class="form-control form-control-sm"
                                value="{{ old('name', $coupon->code) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="name">Nombre: </label>
                        <div class="col-sm-4">
                            <input type="text" name="name" id="name" class="form-control form-control-sm"
                                value="{{ old('name', $coupon->name) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="amount">Nº usos global: </label>
                        <div class="col-sm-2">
                            <input type="number" name="global_use" id="global_use" class="form-control form-control-sm"
                                value="{{ old('name', $coupon->global_use) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="amount">Descuento: </label>
                        <div class="col-sm-2">
                            <div class="input-group input-group-sm mb-3">
                                <input type="number" name="amount" id="amount" step=".01"
                                    class="form-control form-control-sm" value="{{ old('name', $coupon->amount) }}"
                                    aria-describedby="inputGroup-sizing-sm">
                                <div class="input-group-append">
                                    <span class="input-group-text text-success" id="inputGroup-sizing-sm"><strong>
                                            @if ($coupon->discount_type === 'percent')
                                                {{ '%' }}
                                            @elseif ($coupon->discount_type === 'fixed_cart')
                                                {{ '€' }}
                                            @endif
                                        </strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="individual_use" class="col-sm-4 col-form-label text-right">Un solo uso por
                            usuario</label>
                        <div class="col-sm-3">
                            <select name="individual_use" id="individual_use" class="form-control form-control-sm">
                                <option value="true" @if ($coupon->individual_use === 'true') selected @endif>Sí</option>
                                <option value="false" @if ($coupon->individual_use === 'false') selected @endif>No</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="exclude_sale_items" class="col-sm-4 col-form-label text-right">Excluir productos en
                            oferta: </label>
                        <div class="col-sm-3">
                            <select name="exclude_sale_items" id="exclude_sale_items" class="form-control form-control-sm">
                                <option value="true" @if ($coupon->exclude_sale_items === 'true') selected @endif>Sí</option>
                                <option value="false" @if ($coupon->exclude_sale_items === 'false') selected @endif>No</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label text-right" for="minimum_amount">Importe mínimo: </label>
                        <div class="col-sm-2">
                            <input type="number" name="minimum_amount" id="minimum_amount" step=".01"
                                class="form-control form-control-sm" value="{{ old('name', $coupon->minimum_amount) }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="end_date" class="col-sm-4 col-form-label text-right">Fecha expiración: </label>
                        <div class="col-sm-2">
                            <input type="date" name="end_date" id="end_date" class="form-control form-control-sm"
                                value="{{ $coupon->end_date }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="estado" class="col-sm-4 col-form-label text-right">Estado:</label>
                        <div class="col-sm-3">
                            <select name="estado" id="estado" class="form-control form-control-sm">
                                <option value="activo" @if ($coupon->estado === 'activo') selected @endif>Activo</option>
                                <option value="inactivo" @if ($coupon->estado === 'inactivo') selected @endif>Inactivo
                                </option>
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
