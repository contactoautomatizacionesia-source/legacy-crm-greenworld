<table>
    <thead>
    <tr>
        <th>Orden ID</th>
        <th>Fecha de Creacion</th>
        <th>Estado</th>
        <th>Moneda</th>
        <th>Delegado</th>
        <th>Discount Total</th>
        <th>Shipping Total</th>
        <th>Productos</th>
        <th>Payment Method</th>
        <th>Shipping Method</th>
        <th>Customer Nombre</th>
        <th>Customer Apellido</th>
        <th>Customer Compañia</th>
        <th>Customer Direccion</th>
        <th>Customer Ciudad</th>
        <th>Customer Estado</th>
        <th>Customer Codigo Postal</th>
        <th>Customer Pais</th>
        <th>Customer Email</th>
        <th>Customer Telefono</th>
        <th>Customer NIF</th>
        <th>Customer Obersvaciones</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
            <?php 
                $order_products = App\Models\ProductOrder::where("order_id", $order->id)->get(); 
                $customer = App\Models\Customer::where("id", $order->customer->id)->first();
                $order_status = App\Models\OrderStatus::where("id", $order->status_id)->first();
                $delegado = App\Models\User::where("id", $order->user_id)->first();
            ?>
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at }}</td>
                <td>{{ $order_status->name  }}</td>
                <td>{{ $order->currency }}</td>
                <td> {{ $delegado->name }} </td>
                <td>{{ $order->discount_total }}</td>
                <td>{{ $order->shipping_total }}</td>
                <td>
                    @foreach ($order_products as $order_product)
                        {{$order_product->name}}, 
                    @endforeach
                </td>
                <td>{{ $order->payment_method }}</td>
                <td>{{ $order->shipping_method }}</td>
                <td>{{ $customer->billing_first_name }}</td>
                <td>{{ $customer->billing_last_name }}</td>
                <td>{{ $customer->billing_company }}</td>
                <td>{{ $customer->billing_address_1 }}</td>
                <td>{{ $customer->billing_city }}</td>
                <td>{{ $customer->billing_state }}</td>
                <td>{{ $customer->billing_postcode }}</td>
                <td>{{ $customer->billing_country }}</td>
                <td>{{ $customer->billing_email }}</td>
                <td>{{ $customer->billing_phone }}</td>
                <td>{{ $customer->billing_nif }}</td>
                <td>{{ $customer->billing_observations }}</td>
            </tr>
        @endforeach
        
    </tbody>
</table>