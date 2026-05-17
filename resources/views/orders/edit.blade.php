@extends('template')
@section('content')
    <div class="editOrderContainer bg-gray-100 mt-3 text-muted text-sm">


            <div class="container">
                <div class="flex flex-col pt-4 ml-2 mr-2 max-w-full overflow-hidden mb-3">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                                @livewire('order-status-manager', ['order' => $order], key($order->id))
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <form id="formOrderUpdate" action="{{ route('orders.update', $order) }}" method="POST">
            <input type="hidden" name="order_user_id" class="editOrderUserID">
            <input type="hidden" name="product_order_id" value="{{ $order->id }}">
            @csrf
            @method('PUT')
            <div class="container">
                <div class="row ml-2 mr-2">
                    <div class="col-sm-12 mb-3 bg-white rounded-lg px-0 shadow-lg">
                        <div class="col-sm-12 py-3 d-flex">
                            <button type="button"
                                class="showEditUserModal btn btn-sm btn-outline-success ml-auto btn-size">Editar Usuario <i
                                    class='fas fa-user-edit'></i></button>
                            <button type="button"
                                class="showEditBillingModal btn btn-sm btn-outline-success ml-1 btn-size">Datos Facturación
                                <i class='fas fa-user-edit'></i></button>
                            <button type="button"
                                class="showDelegarPedidoModal btn btn-sm btn-danger ml-1 btn-size">Delegar Pedido <i
                                    class='fas fa-id-badge'></i></button>
                            @include('livewire.button-previous')
                        </div>
                        <div class="col-sm-12">
                            <ul class="nav nav-tabs text-sm text-muted" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="order-tab" data-toggle="tab" href="#order"
                                        role="tab" aria-controls="order" aria-selected="false">Datos del pedido</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="user-tab" data-toggle="tab" href="#user" role="tab"
                                        aria-controls="user" aria-selected="true">Datos del cliente</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="notify-tab" data-toggle="tab" href="#notify" role="tab"
                                        aria-controls="notify" aria-selected="true">Notificaciones al cliente</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="record-tab" data-toggle="tab" href="#record" role="tab"
                                        aria-controls="record" aria-selected="true">Historial de cambios</a>
                                </li>
                            </ul>
                            <div class="tab-content border-left border-right border-bottom mb-3 text-muted"
                                id="myTabContent">
                                <div class="tab-pane fade p-3 show active" id="order" role="tabpanel"
                                    aria-labelledby="order-tab">
                                    <div class="bg-white rounded-xl col-span-2">
                                        <div class="mb-4">
                                            <h4 class="lead">Datos Generales: </h4>
                                        </div>
                                        <div class="px-9 mb-4">
                                            <div class="max-w-md grid grid-cols-5 items-center justify-between mb-1 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Número de pedido</h4>
                                                <span class="text-md col-span-2">{{ $order->id }}</span>
                                            </div>
                                            <div class="max-w-md grid grid-cols-5 items-center justify-between mb-1 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Método de pago</h4>
                                                <span class="text-md col-span-2">{{ $order_billing->payment }}</span>
                                            </div>
                                            <div class="max-w-md grid grid-cols-5 items-center justify-between mb-1 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Fecha de creación</h4>
                                                <span
                                                    class="text-md col-span-2">{{ date_format($order->created_at, 'Y/m/d') }}</span>
                                            </div>

                                            <div
                                                class="max-w-md grid grid-cols-5 items-center justify-between mb-1 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Fecha de envío</h4>
                                                <span class="text-md col-span-2">{{ $order->date_completed ? date_format(date_create($order->date_completed), 'Y/m/d') : '-' }}</span>
                                            </div>
                                            <div
                                                class="max-w-md grid grid-cols-5 items-center justify-between mb-1 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Previsión inicial de entrega
                                                </h4>
                                                <span
                                                    class="text-md col-span-2">{{ $order->delivery_fore_cast ? date_format(date_create($order->delivery_fore_cast), 'Y/m/d') : '-' }}</span>
                                            </div>
                                            {{-- <div
                                                class="max-w-md grid grid-cols-5 items-center justify-between mt-6 gap-10">
                                                <h4 class="text-md font-medium col-span-3">Estado</h4>
                                                <select name="order_status" id="order_status"
                                                    class="border border-gray-300 w-full py-1 px-3 col-span-2">
                                                    <option {{ $order->status == 'publicado' ? 'selected' : '' }}
                                                        value="publicado">Publicado</option>
                                                    <option {{ $order->status == 'pendiente' ? 'selected' : '' }}
                                                        value="pendiente">Pendiente</option>
                                                    <option {{ $order->status == 'processing' ? 'selected' : '' }}
                                                        value="processing">En Proceso</option>
                                                    <option {{ $order->status == 'completed' ? 'selected' : '' }}
                                                        value="completed">Completado</option>
                                                </select>
                                            </div> --}}
                                        </div>
                                        <div class="mb-2 d-flex">
                                            <h4 class="mr-auto lead">Detalle de Pedido: </h4>
                                            <button type="button" class="btn btn-sm btn-outline-success btn-size"
                                                data-toggle="modal" data-target="#newProductModal">Incluir producto <i
                                                    class="fa fa-newspaper-o"></i></button>
                                            <button type="button" class="btn btn-sm btn-warning ml-1 btn-size"
                                                data-toggle="modal" data-target="#notifyClientModal">Notificar cliente <i
                                                    class='fas fa-inbox'></i></button>
                                        </div>
                                        <div class="mb-4 p-0">
                                            <table id="tabProducts" name="tabProducts"
                                                class="table border-bottom text-muted">
                                                <thead class="bg-light text-sm">
                                                    <tr>
                                                        <th class="text-center p-1"><i class="fa fa-shopping-basket"></i>
                                                        </th>
                                                        <th class="col-1 text-center p-1">Acción</th>
                                                        <th class="col-2 p-1" scope="col">Sku</th>
                                                        <th class="col-1 p-1" scope="col">Imagen</th>
                                                        <th class="p-1" scope="col">Nombre</th>
                                                        <th class="col-1 text-center p-1" scope="col">Cantidad</th>
                                                        <th class="col-1 text-center p-1" scope="col">Precio</th>
                                                        <th class="col-1 text-center p-1" scope="col">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        $subtotal = 0;
                                                        $descuento = $order->discount_total ?? 0;
                                                        $gastosenvio = $order->shipping_total ?? 0;
                                                        $total = 0;
                                                    @endphp
                                                    @foreach ($order_products as $key => $row)
                                                        <tr class="product text-sm" id="{{ $row['id'] }}">
                                                            <td class="text-center">
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" name="del[]"
                                                                        type="checkbox" id="cb-{{ $row['id'] }}"
                                                                        value="{{ $row['id'] }}">
                                                                </div>
                                                            </td>
                                                            <td class="text-left">
                                                                <a href="javascript:void()"
                                                                    id="btnEdit{{ $row['id'] }}"
                                                                    onclick="edit({{ $row['id'] }})"
                                                                    class="btn-outline-success p-1 rounded"><i
                                                                        class="fa fa-edit"></i></a>
                                                                <a href="javascript:void()"
                                                                    id="btnCancel{{ $row['id'] }}"
                                                                    onclick="cancel({{ $row['id'] }})"
                                                                    class="btn-outline-danger p-1 rounded hidden"><i
                                                                        class="fa fa-undo"></i></a>
                                                                <a href="javascript:void()"
                                                                    id="btnSave{{ $row['id'] }}"
                                                                    onclick="save({{ $row['id'] }})"
                                                                    class="btn-outline-danger p-1 rounded hidden"><i
                                                                        class="fa fa-save"></i></a>
                                                            </td>
                                                            <td>
                                                                {{ $row['sku'] }}
                                                                <input type="number" name="idProduct[]"
                                                                    class="form-control hidden"
                                                                    value="{{ $row['id'] }}">
                                                            </td>
                                                            <td>
                                                                <img src="{{ explode(',', $row['image'])[0] }}"
                                                                    class="img-fluid" alt="Responsive image">
                                                            </td>
                                                            <td>{{ $row['name'] }}</td>
                                                            <td class="text-center">
                                                                <p class="qty-{{ $row['id'] }}">{{ $row['qty'] }}
                                                                </p>
                                                                <input type="number" name="qty[]"
                                                                    class="form-control hidden text-center input-group-sm"
                                                                    id="qty-{{ $row['id'] }}"
                                                                    value="{{ $row['qty'] }}">
                                                            </td>
                                                            <td class="text-right">
                                                                <p class="price-{{ $row['id'] }}">{{ $row['price'] }}
                                                                    €</p>
                                                            </td>
                                                            <td class="text-right">
                                                                <p class="qtyXprice-{{ $row['id'] }}">
                                                                    {{ $row['qty'] * $row['price'] }} €</p>
                                                            </td>
                                                        </tr>
                                                        @php
                                                            $subtotal += $row['qty'] * $row['price'];
                                                        @endphp
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        @php
                                            $total = $subtotal - $descuento + $gastosenvio;
                                        @endphp
                                        <div class="grid grid-cols-8 d-flex justify-content-end mb-1 gap-10 mr-3">
                                            <h4 class="text-md font-medium col-span-3">Sub total</h4>
                                            <span class="text-md col-span-2 w-25 text-end">{{ $subtotal }} €</span>
                                        </div>
                                        <div class="grid grid-cols-8 d-flex justify-content-end mb-1 gap-10 mr-3">
                                            <h4 class="text-md font-medium col-span-3">Descuento</h4>
                                            <span class="text-md col-span-2 w-25 text-end">{{ $descuento }} €</span>
                                        </div>
                                        <div class="grid grid-cols-8 d-flex justify-content-end mb-1 gap-10 mr-3">
                                            <h4 class="text-md font-medium col-span-3">Gastos envío</h4>
                                            <span class="text-md col-span-2 w-25 text-end">{{ $gastosenvio }} €</span>
                                        </div>
                                        <div class="grid grid-cols-8 d-flex justify-content-end mb-1 gap-10 mr-3">
                                            <h4 class="text-md font-medium col-span-3">Total</h4>
                                            <span class="text-md col-span-2 w-25 text-end">{{ $total }} €</span>
                                        </div>
                                        <div class="mb-2 d-flex">
                                            <a href="{{ url()->previous() }}"
                                                class="btn btn-secondary btn-sm mr-1 btn-size">Atras <i
                                                    class="fa fa-arrow-circle-left"></i></a>
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-success mr-auto btn-size">Guardar <i
                                                    class="fa fa-save ml-1"></i></button>
                                        </div>
                                        <script>
                                            function edit(id) {
                                                $('.qty-' + id.toString()).toggle();
                                                $('#qty-' + id.toString()).toggle();

                                                $('#btnErase' + id.toString()).toggle();
                                                $('#btnEdit' + id.toString()).toggle();
                                                $('#btnCancel' + id.toString()).toggle();
                                                $('#btnSave' + id.toString()).toggle();
                                            }

                                            function cancel(id) {
                                                $('.qty-' + id.toString()).toggle();
                                                $('#qty-' + id.toString()).toggle();

                                                $('#btnErase' + id.toString()).toggle();
                                                $('#btnEdit' + id.toString()).toggle();
                                                $('#btnCancel' + id.toString()).toggle();
                                                $('#btnSave' + id.toString()).toggle();
                                            }

                                            function save(id) {
                                                var qty = $('#qty-' + id.toString()).val();
                                                var price = $('.price-' + id.toString()).text();
                                                var qtyXprice = parseFloat(qty) * parseFloat(price);

                                                $('.qty-' + id.toString()).text(qty.toString() + ' €');
                                                $('.price-' + id.toString()).text(price.toString() + ' €');
                                                $('.qtyXprice-' + id.toString()).text(qtyXprice.toString() + ' €');

                                                $('.qty-' + id.toString()).toggle();
                                                $('#qty-' + id.toString()).toggle();

                                                $('#btnErase' + id.toString()).toggle();
                                                $('#btnEdit' + id.toString()).toggle();
                                                $('#btnCancel' + id.toString()).toggle();
                                                $('#btnSave' + id.toString()).toggle();
                                            }
                                        </script>
                                    </div>
                                </div>

                                <div class="tab-pane fade bg-white p-3" id="user" role="tabpanel"
                                    aria-labelledby="user-tab">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-6 border-r">
                                                <div class="flex items-center mb-4">
                                                    <h4 class="lead">Datos Generales: </h4>
                                                    <i class="fas fa-info-circle ml-2 text-sm" aria-hidden="true"></i>
                                                </div>
                                                <div class="px-9 mb-4">
                                                    {{-- <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Es cliente registrado</h4>
                                                        <span class="text-md">No</span>
                                                    </div> --}}
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Nombre completo</h4>
                                                        <span
                                                            class="text-md uppercase">{{ $customer->billing_first_name }} {{ $order_billing->billing_last_name ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Correo Electrónico</h4>
                                                        <span class="text-md">{{ $customer->billing_email }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Teléfono</h4>
                                                        <span class="text-md">{{ $customer->billing_phone }}</span>
                                                    </div>
                                                </div>
                                                <div class="flex items-center mb-4">
                                                    <h4 class="lead">Datos de Facturación: </h4>
                                                </div>
                                                <div class="px-9 mb-4">
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Nombre</h4>
                                                        <span
                                                            class="text-md uppercase">{{ $order_billing->billing_first_name ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Apellido</h4>
                                                        <span
                                                            class="text-md uppercase">{{ $order_billing->billing_last_name ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Dirección</h4>
                                                        <span
                                                            class="text-md">{{ $order_billing->billing_address_1 ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Código postal</h4>
                                                        <span
                                                            class="text-md">{{ $order_billing->billing_postcode ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Ciudad</h4>
                                                        <span class="text-md">{{ $order_billing->province ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">País</h4>
                                                        <span class="text-md">{{ $order_billing->country ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Teléfono</h4>
                                                        <span
                                                            class="text-md">{{ $order_billing->billing_phone ?? '' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="flex items-center mb-4">
                                                    <h4 class="lead">Dirección de Envío: </h4>
                                                </div>
                                                <div class="px-9 mb-4">
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Nombre</h4>
                                                        <span
                                                            class="text-md uppercase">{{ $order_customer->shipping_first_name ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Apellido</h4>
                                                        <span
                                                            class="text-md uppercase">{{ $order_customer->shipping_last_name ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Dirección</h4>
                                                        <span
                                                            class="text-md">{{ $order_customer->shipping_address_1 ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Código postal</h4>
                                                        <span
                                                            class="text-md">{{ $order_customer->shipping_postcode ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Ciudad</h4>
                                                        <span class="text-md">{{ $order_customer->city ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">País</h4>
                                                        <span class="text-md">{{ $order_customer->country ?? '' }}</span>
                                                    </div>
                                                    <div class="max-w-md flex items-center justify-between mb-1">
                                                        <h4 class="text-md font-medium">Teléfono</h4>
                                                        <span
                                                            class="text-md">{{ $order_customer->shipping_phone ?? '' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane bg-white p-3" id="notify" role="tabpanel"
                                    aria-labelledby="notify-tab">
                                    <div class="mb-3 bg-white flex items-center justify-between">
                                        <h4 class="lead">Notificaciones al Cliente: </h4>
                                    </div>
                                    <div class="px-9 mb-3">
                                        @foreach ($notifys_client as $row)
                                            <div class="jumbotron shadow py-3 px-3 mb-3 bg-light">
                                                <div class=" container-fluid">
                                                    <div class="row">
                                                        <div class="col-5 border-r pl-0">
                                                            <div class="col-md-12 p-0 d-flex">
                                                                <h1 class="lead">{{ $row->affair }}</h1>
                                                                @if ($row->status === 1)
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-success ml-auto"
                                                                        disabled>Enviado</button>
                                                                @else
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-warning  ml-auto">Reenviar</button>
                                                                @endif
                                                            </div>
                                                            <p>Fecha: {{ $row->created_at }}</p>
                                                            <p>Remitente: {{ $row->sender }}</p>
                                                            <p>Para: {{ $row->for }}</p>
                                                            <p>CC: {{ $row->with_copy }}</p>
                                                        </div>
                                                        <div class="col-7">
                                                            <p>{!! $row->body !!}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="tab-pane fade bg-white p-3" id="record" role="tabpanel"
                                    aria-labelledby="record-tab">
                                    <div class="mb-3 bg-white flex items-center justify-between">
                                        <h4 class="lead">Historial de Cambios: </h4>
                                        <button type="button" class="showAddNoteModal btn btn-sm btn-outline-success"><i
                                                class="fa fa-plus"></i></button>
                                    </div>
                                    <div class="px-9 mb-3">
                                        @foreach ($order_notes as $note)
                                            <nav aria-label="breadcrumb">
                                                <ol class="breadcrumb d-flex bg-light shadow">
                                                    <li class="breadcrumb-item">
                                                        {{ App\Models\User::where('id', $note->user_id)->first()->name }}
                                                    </li>
                                                    <li class="breadcrumb-item active mr-auto" aria-current="page">
                                                        {{ $note->note }}</li>
                                                    <li class="breadcrumb-item" aria-current="page">
                                                        {{ $note->updated_at }}</li>
                                                </ol>
                                            </nav>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div
                class="Content__editUserData bg-black/40 absolute top-0 overflow-y-auto min-h-screen left-0 duration-300 w-full flex items-center justify-center py-2 hidden invisible">
                <div class="container max-w-3xl w-full bg-white rounded-md shadow bg-success">
                    <div
                        class="Content__editUserData--top py-2 px-3 flex items-center justify-between text-white bg-success -mx-4">
                        <h2 class="lead">Edición de los datos del usuario: <strong>Dirección de envío.</strong></h4>
                            <div class="cursor-pointer closeEditUserModal">X</div>
                    </div>
                    <div class="Content__editUserData--body mx-6 pb-3 pt-6 mb-3 border-b border-gray-200">
                        <div class="Content__editUserData--body-form flex flex-col gap-3">
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="email">Correo electrónico</label>
                                <input type="email" name="email" id="email"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_email }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="firstName">Nombre</label>
                                <input type="text" name="firstName" id="firstName"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_first_name }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="lastName">Apellidos</label>
                                <input type="text" name="lastName" id="lastName"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_last_name }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="post_code">Código Postal</label>
                                <input type="text" name="post_code" id="post_code"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_postcode }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="country">País</label>
                                <select name="country" id="country"
                                    class="form-control border border-gray-300 w-full rounded-sm py-1 px-2 box-border">
                                    @foreach ($countries as $key => $row)
                                        @if (is_null($order_customer->shipping_country))
                                            <option value="{{ $row->code }}">{{ $row->name }}</option>
                                        @else
                                            <option {{ $row->code == $order_customer->shipping_country ? 'selected' : '' }}
                                                value="{{ $row->code }}">{{ $row->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="address">Dirección</label>
                                <input type="text" name="address" id="address"
                                    class="form-control border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_address_1 }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="city">Ciudad</label>
                                <input type="text" name="city" id="city"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_city }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="province">Provincia</label>
                                <input type="text" name="province" id="province"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_state }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="phone">Teléfono</label>
                                <input type="tel" name="phone" id="phone"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_phone }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="bussinesName">Nombre de la
                                    empresa</label>
                                <input type="text" name="bussinesName" id="bussinesName"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_company }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="nif">NIF <span
                                        class="text-xs font-light">(Introduce el NIF / DNI / NIE / Pasaporte si deseas
                                        factura del pedido.)</span></label>
                                <input type="text" name="nif" id="nif"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_customer->shipping_nif }}">
                            </div>
                            <div class="Content__editUserData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="observations">Observaciones</label>
                                <textarea name="observations" id="observations"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border">{{ $order_customer->shipping_observations }}</textarea>
                            </div>
                            <div class="Content__editUserData--body-input flex items-center mt-6 hidden">
                                <label class="w-56 pr-12 box-border text-sm" for="saveAddress">Guardar esta dirección de
                                    envío en ‘Mis direcciones’ para usarla en próximos pedidos.</label>
                                <input type="checkbox" name="saveAddress" id="saveAddress" class="w-4 h-4">
                            </div>
                        </div>
                    </div>
                    <div class="Content__editUserData--footer px-6 pb-3 pt-6 mb-3 border-b border-gray-200 hidden">
                        <div class="Content__editUserData--body-input flex items-center">
                            <label class="w-56 pr-12 box-border text-sm" for="motivo">Motivo <span
                                    class="text-xs font-light">(Sólo si quieres mantener un seguimiento en la
                                    timeline)</span></label>
                            <textarea name="motivo" id="motivo" class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"></textarea>
                        </div>
                    </div>
                    <div class="Content__editUserData--buttons pb-4 px-6 d-flex">
                        <button type="button" class="closeEditUserModal btn btn-sm btn-secondary mr-1 btn-size">Cerrar <i
                                class="fa fa-arrow-circle-left"></i></button>
                        <button class="saveEditUserButton btn btn-sm btn-outline-success mr-auto btn-size">Guardar <i
                                class="fa fa-save ml-1"></i></button>
                    </div>
                </div>
            </div>

            <div
                class="Content__editBillingData bg-black/40 absolute top-0 overflow-y-auto min-h-screen left-0 duration-300 w-full flex items-center justify-center py-2 hidden invisible">
                <div class="container max-w-3xl w-full bg-white rounded-md shadow bg-success">
                    <div
                        class="Content__editBillingData--top py-2 px-3 flex items-center justify-between text-white bg-success -mx-4">
                        <h2 class="lead">Edición de los datos del usuario: <strong>Datos de facturación.</strong></h4>
                            <div class="cursor-pointer closeEditUserModal">X</div>
                    </div>
                    <div class="Content__editBillingData--body mx-6 pb-3 pt-6 mb-3 border-b border-gray-200">
                        <div class="Content__editBillingData--body-form flex flex-col gap-3">
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_email">Correo
                                    electrónico</label>
                                <input type="billing_email" name="billing_email" id="billing_email"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_email ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_first_Name">Nombre</label>
                                <input type="text" name="billing_first_name" id="billing_first_name"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_first_name ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_last_name">Apellidos</label>
                                <input type="text" name="billing_last_name" id="billing_last_name"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_last_name ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_postcode">Código Postal</label>
                                <input type="text" name="billing_postcode" id="billing_postcode"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_postcode ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="country">País</label>
                                <select name="country" id="country"
                                    class="form-control border border-gray-300 w-full rounded-sm py-1 px-2 box-border">
                                    @foreach ($countries as $key => $row)
                                        @if (is_null($order_billing->billing_country))
                                            <option value="{{ $row->code }}">{{ $row->name }}</option>
                                        @else
                                            <option {{ $row->code == $order_billing->billing_country ? 'selected' : '' }}
                                                value="{{ $row->code }}">{{ $row->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="address">Dirección</label>
                                <input type="text" name="billing_address_1" id="billing_address_1"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_address_1 ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_city">Ciudad</label>
                                <input type="text" name="billing_city" id="billing_city"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_city ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_state">Provincia</label>
                                <input type="text" name="billing_state" id="billing_state"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_state ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_phone">Teléfono</label>
                                <input type="tel" name="billing_phone" id="billing_phone"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_phone ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_company">Nombre de la
                                    empresa</label>
                                <input type="text" name="billing_company" id="billing_company"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_company ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm" for="billing_nif">NIF <span
                                        class="text-xs font-light">(Introduce el NIF / DNI / NIE / Pasaporte si deseas
                                        factura del pedido.)</span></label>
                                <input type="text" name="billing_nif" id="billing_nif"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"
                                    value="{{ $order_billing->billing_nif ?? '' }}">
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center">
                                <label class="w-56 pr-12 box-border text-sm"
                                    for="billing_observations">Observaciones</label>
                                <textarea name="billing_observations" id="billing_observations"
                                    class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border">{{ $order_billing->billing_observations ?? '' }}</textarea>
                            </div>
                            <div class="Content__editBillingData--body-input flex items-center mt-6 hidden">
                                <label class="w-56 pr-12 box-border text-sm" for="saveAddress">Guardar esta dirección de
                                    facturación en ‘Mis direcciones’ para usarla en próximos pedidos.</label>
                                <input type="checkbox" name="saveAddress" id="saveAddress" class="w-4 h-4">
                            </div>
                        </div>
                    </div>
                    <div class="Content__editBillingData--footer px-6 pb-3 pt-6 mb-3 border-b border-gray-200 hidden">
                        <div class="Content__editBillingData--body-input flex items-center">
                            <label class="w-56 pr-12 box-border text-sm" for="motivo">Motivo <span
                                    class="text-xs font-light">(Sólo si quieres mantener un seguimiento en la
                                    timeline)</span></label>
                            <textarea name="motivo" id="motivo" class="border border-gray-300 w-full rounded-sm py-1 px-2 box-border"></textarea>
                        </div>
                    </div>
                    <div class="Content__editBillingData--buttons pb-4 px-6 d-flex">
                        <button type="button" class="closeEditBillingModal btn btn-sm btn-secondary mr-1 btn-size">Cerrar
                            <i class="fa fa-arrow-circle-left"></i></button>
                        <button class="saveEditBillingButton btn btn-sm btn-outline-success mr-auto btn-size">Guardar <i
                                class="fa fa-save ml-1"></i></button>
                    </div>
                </div>
            </div>

        </form>
    </div>

    @include('livewire.new-product-modal')
    @livewire('order-shipping-modal')
    @include('livewire.notify-client-modal')

    <div
        class="Content__addNoteModal bg-black/40 absolute top-0 overflow-y-auto min-h-screen left-0 duration-300 w-full flex items-center justify-center py-8 invisible opacity-0">
        <div class="container  max-w-xl w-full bg-white rounded-md shadow">
            <form action="{{ route('order_notes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="product_order_id" value="{{ $order->id }}">
                <div class="Content__addNoteModal--title py-3 px-3 text-white bg-success -mx-4 d-flex">
                    <h2 class="text-md">Agregar nota a paquete</h2>
                    <div class="cursor-pointer closeAddNoteModal ml-auto">X</div>
                </div>
                <div class="Content__addNoteModal--body mx-6 pb-10 pt-6 mb-10 border-b border-gray-200">
                    <div class="Content__addNoteModal--body-input flex flex-col">
                        <label class="w-56 pr-12 box-border text-sm mb-2" for="order_note">Nota</label>
                        <div class="flex items-center">
                            <textarea name="order_note" id="order_note"
                                class="border h-24 border-gray-300 w-full rounded-sm py-1 px-3 box-border"></textarea>
                        </div>
                    </div>
                </div>
                <div class="Content__addNoteModal--footer pb-4 px-6 flex items-center justify-end">
                    <button type="button"
                        class="closeAddNoteModal px-4 py-2 rounded-md text-sm border closeEditUserButton border-gray-200 mr-3 duration-300 btn-size">Cerrar
                        <i class="fa fa-arrow-circle-left"></i></button>
                    <button type="submit" style="background-color: #34bfa3;"
                        class="saveEditUserButton px-4 duration-300 py-2 rounded-md text-sm text-white btn-size">Guardar <i
                            class="fa fa-save ml-1"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div
        class="Content__DelegarPedidoModal text-muted bg-black/40 absolute top-0 overflow-y-auto min-h-screen left-0 duration-300 w-full flex items-center justify-center py-8 invisible opacity-0">
        <div class="container  max-w-xl w-full bg-white rounded-sm shadow">
            <form action="{{ route('orders.update', $order) }}" method="POST">
                <input type="hidden" name="">
                <input type="hidden" name="email" id="email"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_email }}">
                <input type="hidden" name="firstName" id="firstName"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_first_name }}">
                <input type="hidden" name="lastName" id="lastName"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_last_name }}">
                <input type="hidden" name="post_code" id="post_code"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_postcode }}">
                <input type="hidden" name="address" id="address"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_address_1 }}">
                <input type="hidden" name="city" id="city"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_city }}">
                <input type="hidden" name="province" id="province"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_state }}">
                <input type="hidden" name="phone" id="phone"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_phone }}">
                <input type="hidden" name="bussinesName" id="bussinesName"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_company }}">
                <input type="hidden" name="nif" id="nif"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_nif }}">
                <input type="hidden" name="observations" id="observations"
                    class="border border-gray-300 w-full rounded-sm py-1 px-3 box-border"
                    value="{{ $customer->billing_observations }}">

                @csrf
                @method('PUT')

                <input type="hidden" name="product_order_id" value="{{ $order->id }}">
                <div class="Content__DelegarPedidoModal--title py-2 px-3 bg-danger -mx-4 d-flex">
                    <h2 class="lead">Delegar Pedido a Usuario</h2>
                    <div class="cursor-pointer closeDelegarPedidoModal ml-auto">X</div>
                </div>
                <div class="Content__DelegarPedidoModal--body-input flex flex-col mb-3">
                    <label class="w-56 pr-12 box-border text-sm mt-3 mb-2" for="order_note">Usuario</label>
                    <div class="flex items-center">
                        <select name="order_user_id" id="order_user_id"
                            class="border border-gray-300 w-full py-1 px-3 col-span-2">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ $user->id == $order->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="Content__DelegarPedidoModal--footer d-flex mb-3">
                    <button type="button"
                        class="closeDelegarPedidoModal btn btn-sm btn-secondary text-sm mr-2 btn-size">Cerrar <i
                            class="fa fa-arrow-circle-left"></i></button>
                    <button type="submit" class="btn btn-sm btn-outline-danger text-sm mr-auto btn-size">Guardar <i
                            class="fa fa-save ml-1"></i></button>
                </div>
            </form>
        </div>
    </div>
    <style>
        .Content__editUserData--body-input label,
        .Content__editBillingData--body-input label,
        .Content__editPedidosData--body-input label {
            line-height: 1.1;
        }

        .saveEditUserButton:hover,
        .saveEditBillingButton:hover,
        .saveEditPedidosButton:hover {
            background-color: #2ca189 !important;
            transition: .3s ease-in-out;
        }

        .closeEditUserButton:hover,
        .closeEditBillingButton:hover,
        .closeEditPedidoButton:hover {
            background-color: #f4f5f8;
            transition: .3s ease-in-out;
        }
    </style>
    <script>
        $('#order_user_id').select2();

        document.querySelector(".editOrderUserID").value = document.querySelector("#order_user_id").value;

        document.querySelector(".showEditUserModal").addEventListener("click", () => {
            document.querySelector(".Content__editUserData").classList.replace("invisible", "visible");
            document.querySelector(".Content__editUserData").classList.replace("hidden", "flex");
        })
        let closeUserDataModal = document.querySelectorAll(".closeEditUserModal");
        closeUserDataModal.forEach((close) => {
            close.addEventListener("click", () => {
                document.querySelector(".Content__editUserData").classList.replace("visible", "invisible");
                document.querySelector(".Content__editUserData").classList.replace("flex", "hidden");
            })
        })

        document.querySelector(".showEditBillingModal").addEventListener("click", () => {
            document.querySelector(".Content__editBillingData").classList.replace("invisible", "visible");
            document.querySelector(".Content__editBillingData").classList.replace("hidden", "flex");
        })
        let closeUserBillingModal = document.querySelectorAll(".closeEditBillingModal");
        closeUserBillingModal.forEach((close) => {
            close.addEventListener("click", () => {
                document.querySelector(".Content__editBillingData").classList.replace("visible",
                    "invisible");
                document.querySelector(".Content__editBillingData").classList.replace("flex", "hidden");
            })
        })

        document.querySelector(".showDelegarPedidoModal").addEventListener("click", () => {
            document.querySelector(".Content__DelegarPedidoModal ").classList.replace("invisible", "visible");
            document.querySelector(".Content__DelegarPedidoModal").classList.replace("opacity-0", "opacity-1");
        })
        let closeDelegarPedidoModal = document.querySelectorAll(".closeDelegarPedidoModal");
        closeDelegarPedidoModal.forEach((close) => {
            close.addEventListener("click", () => {
                document.querySelector(".Content__DelegarPedidoModal").classList.replace("visible",
                    "invisible");
                document.querySelector(".Content__DelegarPedidoModal").classList.replace("opacity-1",
                    "opacity-0");
                location.reload();
            })
        })

        document.querySelector(".showAddNoteModal").addEventListener("click", () => {
            document.querySelector(".Content__addNoteModal").classList.replace("invisible", "visible");
            document.querySelector(".Content__addNoteModal").classList.replace("opacity-0", "opacity-1");
        })
        let closeAddNoteModal = document.querySelectorAll(".closeAddNoteModal");
        closeAddNoteModal.forEach((close) => {
            close.addEventListener("click", () => {
                document.querySelector(".Content__addNoteModal").classList.replace("visible", "invisible");
                document.querySelector(".Content__addNoteModal").classList.replace("opacity-1",
                    "opacity-0");
            })
        })
    </script>
@endsection
