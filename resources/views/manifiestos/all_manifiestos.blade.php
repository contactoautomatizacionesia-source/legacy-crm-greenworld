<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    {{-- {{$orders}} --}}
    @if ($orders)
        @foreach ($orders as $order)
        <div class="Content__manifiestos" style="max-width: 700px; margin: 0 auto; min-height: 100%;">
            <div class="container">
    
                <div class="Content__manifiestos--title">
                    <h4>Numero de Orden: {{$order->order_id}}</h4>
                </div>
    
                <div class="Content__manifiestos--heading">
                    <table>
                        <thead>
                            <tr>
                                <th>Cant</th>
                                <th>Nombre</th>
                                {{-- <th>Sku</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (App\Models\OrderProduct::where('order_id', $order->order_id)->get() as $product)
                            {{-- {{$product}} --}}
                            <tr>
                                <td>{{$product->order_quantity}}</td>
                                <td style="width: 100%; text-align: center;">{{$product->name}}</td>
                                {{-- <td>{{$product->sku}}</td> --}}
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @php
                   
                    // print_r($logistics_fields);
                    // $data_api = array(
                    //     $logistics_fields->nombre => $order->billing_first_name
                    // );
                    if ($order->shipping_method == "onetime") {
                        // print_r($data_api);
                        $curl = curl_init();
                        curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://gtsontimepre.alertran.net/gts/seam/resource/restv1/auth/documentarEnvio/json',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS =>'{
                            "DOCUMENTAR_ENVIOS": {
                                "DOCUMENTAR_ENVIO": [
                                    {
                                    "CODIGO_ADMISION": "1001",
                                    "NUMERO_BULTOS": 1,
                                    "CLIENTE_REMITENTE": "02800000",
                                    "CENTRO_REMITENTE": "43",
                                    "NOMBRE_REMITENTE": "ONTIME MADRID INCIDENCIAS PROVEEDORES",
                                    "NOMBRE_DESTINATARIO":'. $order->billing_first_name . ' ' . $order->billing_last_name .',
                                    "DIRECCION_DESTINATARIO": '.$order->billing_address_1.',
                                    "PAIS_DESTINATARIO": "ES",
                                    "CODIGO_POSTAL_DESTINATARIO": '.$order->billing_postcode.',
                                    "POBLACION_DESTINATARIO":'.$order->billing_city.',
                                    "PERSONA_CONTACTO_DESTINATARIO": '.$order->billing_first_name . ' ' . $order->billing_last_name .',
                                    "TELEFONO_CONTACTO_DESTINATARIO": '.$order->billing_phone.',
                                    "EMAIL_DESTINATARIO": '.$order->billing_email.',
                                    "NIF_DESTINATARIO": '.$order->billing_nif.',
                                    "CODIGO_PRODUCTO_SERVICIO": "70",
                                    "KILOS": "303",
                                    "VOLUMEN": "0.5",
                                    "VALOR_MERCANCIA": '.$order->total.',
                                    "TIPO_PORTES": "P",
                                    "OBSERVACIONES1": '.$order->billing_observations.',
                                    "WEEX_DEVOLUCION_CONFORME": "S",
                                    "RETORNO":"N",
                                    "ENVIO_CON_RECOGIDA": "N",
                                    "IMPRIMIR_ETIQUETA": "N",
                                    "ENVIO_DEFINITIVO": "N",
                                    "TIPO_FORMATO": "PDF"
                                    }
                                ]
                            }
                        }',
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Basic cHJ1ZWJhc2phcmRpbmVyaWE6cHJ1ZWJhc2phcmRpbmVyaWE=',
                            'Cookie: BALANCEADORID=4-ac10038a-2353'
                        ),
                        ));

                        $response = curl_exec($curl);

                        curl_close($curl);
                        // echo $response;
                    }else if($order->shipping_method == "recibelo"){
                        $order_logistic = App\Models\logistics::where('conection_name', $order->shipping_method)->join('logistics_fields', 'logistics_fields.logistics_id', 'logistics.id')->first();
                        $logistics_fields = json_decode(json_decode($order_logistic['data']))[0];
                        $ch_recibelo = curl_init();
                        curl_setopt($ch_recibelo, CURLOPT_URL, $logistics_fields->endpoint);
                        curl_setopt($ch_recibelo, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Accept: application/json'));
                        curl_setopt($ch_recibelo, CURLOPT_POST, 1);
                        curl_setopt($ch_recibelo, CURLOPT_POSTFIELDS, json_encode(array(
                            $logistics_fields->order_id => $order->order_id,
                            $logistics_fields->city => $order->billing_city,
                            $logistics_fields->direccion => $order->billing_address_1,
                            $logistics_fields->comment => $order->billing_observations,
                            $logistics_fields->nombre => $order->billing_first_name,
                            $logistics_fields->apellido => $order->billing_last_name,
                            $logistics_fields->email => $order->billing_email,
                            $logistics_fields->telefono => $order->billing_phone
                        )));
                        // Receive server response ...
                        curl_setopt($ch_recibelo, CURLOPT_RETURNTRANSFER, true);
                        $server_output = curl_exec($ch_recibelo);
                        curl_close ($ch_recibelo);
                    }
                @endphp
                <div class="Content__recibeloBoleta">
                    {{-- <div class="Content__recibeloBoleta--top" style="margin-boton: -5px; position:relative;z-index:2;">
                        <div class="Content__recibeloBoleta--top-logo" style="height:57px; background-image: url({{public_path("images/recibelo-header-boleta.jpg")}}); background-size: cover; background-repeat: no-repeat;">
                        </div>
                    </div> --}}
                    <div class="Content__recibeloBoleta--body" style="margin-top: -5px;">
                        <div style="max-height: 480px;">
                            <div class="Content__recibeloBoleta--body-container" style="background-position: 0 -60px; height:520px; background-image: url({{ public_path('/images/recibeloBoletaBG.jpg')}}); background-size: contain; background-repeat: no-repeat;">
                                <div class="Content__recibeloBoleta--body-title">
                                    <h2>¡Gracias por comprar con nosotros <strong> {{ucfirst($order->billing_first_name)}}! </strong></h2>
                                </div>
                                <div class="Content__recibeloBoleta--body-code" style="text-align: center;">
                                    {!! DNS2D::getBarcodeHTML("$order->order_id", 'QRCODE', 9, 9) !!}
                                </div>
                                <div class="Content__recibeloBoleta--body-ubication">
                                    <h4>{{$order->billing_city}}</h4>
                                    <h4>{{$order->order_id}}</h4>
                                </div>
                            </div>
                        </div>

                        <div style="padding: 5px 30px; border-top: 2px solid #231f2094; border-bottom: 2px solid #231f2094;" class="Content__recibeloBoleta--body-firstTable">
                            <table>
                                <tr>
                                    <th>Destinatario:</th>
                                    <td>{{$order->billing_first_name}} {{$order->billing_last_name}}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="Content__recibeloBoleta--body-secondTable">
                            <table>
                                <tr>
                                    <th>Direción:</th>
                                    <td>{{$order->billing_address_1}}</td>
                                </tr>
                                <tr>
                                    <th>Referencia:</th>
                                    <td>{{$order->billing_observations}} ({{$order->billing_address_2}})</td>
                                </tr>
                                <tr>
                                    <th>Teléfono:</th>
                                    <td>{{$order->billing_phone}}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                        <div class="Content__recibeloBoleta--top" style="margin-boton: -5px; position:relative;z-index:2;">
                            <div class="Content__recibeloBoleta--top-logo" style="height:75px; background-image: url({{public_path("images/footer-manifiesto.jpg")}}); background-size: contain; background-repeat: no-repeat;">
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <?php 
            $update_order = App\Models\Order::where('id', $order->order_id)->first();
            $update_order->status = 3;
            $update_order->print_label = 1;
            $update_order->save();
        ?>
        @endforeach
    @endif
   
   


<style>
       /* Recibelo Styles */
        @import url('https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap');
        .container {
            max-width: 700px;
            min-width: 700px;
            padding: 30px 0px;
            box-sizing: border-box;
            margin: 0 auto;
        }
        * {
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
        }
        .Content__manifiestos {
            max-width: 700px;
            min-width: 700px;
        }
        .Content__manifiestos--title {
            margin-bottom: 10px;
            text-align: center;
        }
        .Content__manifiestos--title h4{
            font-size: 26px;
            font-weight: 600;
        }
        .Content__manifiestos--heading table {
            padding: 5px 20px;
            border: 1px solid #e4e4e4;
            background-color: #fafafa;
            width: 100%;
            margin-bottom: 20px;
        }
        .Content__manifiestos--heading table th {
            padding: 0px 10px;
            padding-bottom: 12px;
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            text-align: center;
            letter-spacing: 1.5px;
        }
        .Content__manifiestos--heading table td {
            padding: 0px 5px;
            text-align: center;
            font-size: 13px;
        }
        .Content__manifiestos--logo {
            padding: 50px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #000;
            text-align: center;
            position: relative;
        }
        .Content__manifiestos--table table {
            width: 100%;
            padding: 60px 10px;
            padding-bottom: 50px;
            border: 1px solid #000;
            border-bottom: 0;
            border-top: 0;
        }
        .Content__manifiestos--table table tr {
            margin-bottom: 10px;
        }
        .Content__manifiestos--table table th {
            text-align: left;
            text-transform: uppercase;
            width: 40%;
            font-size: 16px;
            font-weight: 600;
        }
        .Content__manifiestos--table table td {
            text-align: right;
            font-weight: 500;
        }
        .Content__manifiestos--tableBottom {
            text-align: center;
            border: 1px solid #000;
            border-top: 0;
            padding-bottom: 40px;
        }
        .Content__manifiestos--tableBottom-envio {
            font-size: 17px;
            font-weight: 400;
            line-height: 1;
            padding-top: 5px;
        }
        .Content__manifiestos--table th {
            padding: 5px 0;
        }
        .label-enviame {
            width: 100%;
            margin-top: -2px;
        }
      /* Recibelo */
       body {
            font-family: 'Poppins', sans-serif;
        }
        * {
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 588px;
            margin: 0 auto;
        }
        ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .Content__recibeloBoleta--top {
            height: 85px;
        }
        .Content__recibeloBoleta--top-logo {
            text-align: center;
            padding: 14px 0px;
        }
        .Content__recibeloBoleta--top-logo img {
            max-width: 195px;
            margin: 0 auto;
        }

        .Content__recibeloBoleta--footer {
            background-color: #000;
            color: #fff;
            padding: 20px 20px;
        }
        .Content__recibeloBoleta--footer ul a{
            color: #fff;
            text-decoration: none;
            font-size: 22px;
        }
        .Content__recibeloBoleta--footer ul img {
            max-width: 27px;
            margin-right: 10px;
        }
        .Content__recibeloBoleta--body {
            border: 2px solid #231F20;
        }
        .Content__recibeloBoleta--body-container {
            padding: 0px 25px;
            padding-top: 20px;
            background-size: cover;
        }
        .Content__recibeloBoleta--body-title {
            text-align: center;
            max-width: 300px;
            margin: 0 auto;
            margin-bottom: 25px;
        }
        .Content__recibeloBoleta--body-title h2 {
            font-size: 26px;
            font-weight: 500;
            line-height: 1.3;
        }
        .Content__recibeloBoleta--body-code {
            text-align: center;
            margin-bottom: 10px;
        }
        .Content__recibeloBoleta--body-code img {
            max-width: 148px;
        }
        .Content__recibeloBoleta--body-ubication {
            text-align: center;
        }
        .Content__recibeloBoleta--body-ubication h4 {
            font-size: 25px;
            line-height: 1.3;
            color: #231F20;
        }
        .Content__recibeloBoleta--body-cats {
            margin-top: -110px;
        }
        .recibeloBoleta__body--cats-catLeft img{
            width: 200px;
            margin-bottom: -6px;
        }
        .recibeloBoleta__body--cats-catRight img {
            width: 200px;
        }
        .Content__recibeloBoleta--body-addressee {
            padding: 20px 30px;
            border-top: 2px solid #231f2094;
            border-bottom: 2px solid #231f2094;
        }
        .Content__recibeloBoleta--body-addressee h4 {
            font-size: 20px;
            font-weight: 600;
            margin-right: 10px;
            color: #231F20;
        }
        .Content__recibeloBoleta--body-firstTable,
        .Content__recibeloBoleta--body-secondTable {
            padding: 10px 30px;
        }
        .Content__recibeloBoleta--body-firstTable table th,
        .Content__recibeloBoleta--body-secondTable table th {
            font-size: 20px;
            font-weight: 600;
            padding-right: 10px;
            color: #231F20;
            text-align: left;
        }
        .Content__recibeloBoleta--body-firstTable table td,
        .Content__recibeloBoleta--body-secondTable table td {
            font-size: 20px;
            color: #231F20;
            text-align: left;
            width: 100%;
        }
        .Content__recibeloBoleta--body-addressee p {
            font-size: 20px;
            color: #231F20;
        }
        .Content__recibeloBoleta--body-address {
            padding: 10px 30px;
            padding-bottom: 0;
            border-collapse: collapse;
        }
        .Content__recibeloBoleta--body-address h4,
        .Content__recibeloBoleta--body-reference h4,
        .Content__recibeloBoleta--body-phone h4 {
            font-size: 20px;
            font-weight: 600;
            margin-right: 10px;
            color: #231F20;
        }
        .Content__recibeloBoleta--body-address p,
        .Content__recibeloBoleta--body-reference p,
        .Content__recibeloBoleta--body-phone p {
            font-size: 20px;
            color: #231F20;
        }
        .Content__recibeloBoleta--body-reference,
        .Content__recibeloBoleta--body-phone {
            padding: 0px 30px;
            padding-bottom: 0;
            border-collapse: collapse;
        }
        .Content__recibeloBoleta--body-phone {
            padding-bottom: 20px;
        }
        .Content__recibeloBoleta--body-code div {
            margin: 0 auto;
        }
        /* Enviame */
        ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .Content__dustBoleta1 {
        padding: 40px 0px;
    }
    .Content__dustBoleta1--heading-title {
        text-align: center;
        margin-bottom: 10px;
    }
    .Content__dustBoleta1--heading-title h2 {
        font-size: 20px;
        font-weight: 600;
    }
    .Content__dustBoleta1--heading-data {
        padding: 4px 2px;
        border: 2px solid #c1c1c0ad;
        margin-bottom: 20px;
    }
    .Content__dustBoleta1--heading-data table {
        width: 100%;
        border-collapse: collapse;
    }
    .Content__dustBoleta1--heading-data table th {
        padding: 3px 8px;
        font-size: 16px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .Content__dustBoleta1--heading-data table td {
        padding: 3px 8px;
        font-size: 14px;
        text-align: center;
    }
    .dustBoleta1__body--logoContainer-background img {
        width: 100%;
    }
    .dustBoleta1__body--logoContainer-logo img {
        max-width: 195px;
    }
    .Content__dustBoleta1--body-boletaInfo {
        background-color: #ffbb01;
        background-size: contain;
        padding-bottom: 50px;
    }
    .dustBoleta1__body--boletaInfo-title {
        text-align: center;
        padding: 7px 0px;
    }
    .dustBoleta1__body--boletaInfo-title h4 {
        font-size: 17px;
        font-weight: 400;
    }
    .dustBoleta1__body--boletaInfo-container {
        margin: -3px 11px;
        padding-bottom: 10px;
    } 
    .dustBoleta1__body--boletaInfo-container img  {
        width: 100%;
    }
    .dustBoleta1__body--boletaInfo-heading table {
        width: 100%;
        margin-top: -3px;
        border-collapse: collapse;
    }
    .dustBoleta1__body--boletaInfo-heading table td {
        padding: 8px 8px;
        border-right: 1px solid #000;
        border-bottom: 1px solid #000;
    }
    .dustBoleta1__body--boletaInfo-barcode {
        text-align: center;
        padding-top: 10px;
    }
    .dustBoleta1__body--boletaInfo-barcode img {
        width: 60%;
    }
    .dustBoleta1__body--boletaInfo-barcode p {
        margin-top: -32px;
        text-align: left;
        padding-left: 14%;
        font-weight: 500;
    }
    .dustBoleta1__body--boletaInfo-priority table{
        width: 100%;
        border-collapse: collapse;
    }
    .dustBoleta1__body--boletaInfo-priority table td {
        padding: 8px 30px;
        border-top: 1px solid #000;
        border-right: 1px solid #000;
        border-bottom: 1px solid #000;
        text-transform: uppercase;
        line-height: 1;
    }
    .dustBoleta1__body--boletaInfo-from table {
        width: 100%;
        border-bottom: 1px solid #000;
        border-collapse: collapse;
    }
    .dustBoleta1__body--boletaInfo-from table td {
        padding: 3px 5px;
        font-size: 14px;
        text-transform: uppercase;
    }
    .dustBoleta1__body--boletaInfo-sender {
        padding: 3px 0px;
        border-bottom: 1px solid #000;
    }
    .dustBoleta1__body--boletaInfo-sender span {
        font-size: 14px;
        text-transform: uppercase;
    }
    .dustBoleta1__body--boletaInfo-secondBarCode {
        text-align: center;
    }
    .dustBoleta1__body--boletaInfo-secondBarCode img {
        width: 70%;
        max-height: 80px;
    }
    .dustBoleta1__body--boletaInfo-secondBarCode p {
        margin-top: -18px;
        font-size: 14px;
        font-weight: 400;
    }
    .dustBoleta1__body--boletaInfo-bottomTable table {
        width: 100%;
    }
    .dustBoleta1__body--boletaInfo-bottomTable table th {
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        line-height: 1;
        width: 110px;
        text-align: left;
        padding-left: 12px;
    }
    .dustBoleta1__body--boletaInfo-bottomTable table td {
        font-size: 14px;
        line-height: 1;
        text-transform: uppercase;
    }
    .Content__dustBoleta1--footer {
        background-color: #000;
        color: #fff;
        padding: 20px 20px;
    }
    .Content__dustBoleta1--footer ul {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .Content__dustBoleta1--footer ul a{
        display: flex;
        align-items: center;
        color: #fff;
        text-decoration: none;
        font-size: 22px;
    }
    .Content__dustBoleta1--footer ul img {
        max-width: 27px;
        margin-right: 10px;
    }
    </style>
   

</body>
</html>