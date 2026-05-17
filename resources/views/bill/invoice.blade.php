<!DOCTYPE html>
<html lang="en">
<head>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
   <style>
      .w33 { width: 33%; }
      .w34 { width: 34%; }
      .w50 { width: 50%; }
      .w100 { width: 100%; }
      .bglight { background-color:#f2f3f4; }
      .textStart { text-align: left; }
      .textCenter { text-align: center; }
      .textEnd { text-align: right; }
      .textMuted { color: gray; }
      .font { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" }
      .p10 { padding: 10px; }
      .p20 { padding: 20px; }
      .p30 { padding: 30px; }
      .pt10 { padding-top: 10px; }
      .pt20 { padding-top: 20px; }
      .pt30 { padding-top: 30px; }
      .pb10 { padding-bottom: 10px; }
      .pb20 { padding-bottom: 20px; }
      .pb30 { padding-bottom: 30px; }
      .m10 { margin: 10px; }
      .m20 { margin: 20px; }
      .m30 { margin: 30px; }
      .mt10 { margin-top: 10px; }
      .mt20 { margin-top: 20px; }
      .mt30 { margin-top: 30px; }
      .mb10 { margin-bottom: 10px; }
      .mb20 { margin-bottom: 20px; }
      .mb30 { margin-bottom: 30px; }
      .ps10 { padding-left: 10px; }
      .pe10 { padding-right: 10px; }
      .iTop { vertical-align: top; }
      .textTop { vertical-align: text-top; }
      .textColorMV { color: #6eb356; }
      .lead { font-size: 20px; }

      html {
         min-height: 100%;
         position: relative;
      }
      body {
         margin: 0;
         margin-bottom: 40px;
      }
      footer {
         position: absolute;
         bottom: 0;
         width: 100%;
         height: 40px;
      }
   </style>
</head>
<body class="textMuted font">
   @php
       $number = new NumberFormatter('de_DE', NumberFormatter::CURRENCY);
   @endphp
   <table class="w100 mt30 mb30">
      <tr>
         <td class="w34 iTop">
            <img class="w50" alt="logo" src="data:image/jpeg;base64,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">
         </td>
         <td class="w33 textTop">
            <div>
               <div><span class="lead">Cliente:</span></div>
               <div><strong class="textColorMV">{{$order->shipping_first_name}} {{$order->shipping_last_name}}</strong></div>
            </div>
            <div>
               <div>{{$order->shipping_address_1}}, {{$order->city}}</div>
               <div>{{$order->shipping_postcode}} {{$order->province}}</div>
               <div>{{$order->country}}</div>
               <div><strong>NIF:</strong> {{$order->shipping_nif}}</div>
               <div><strong>Tlfno:</strong> {{$order->shipping_phone}}</div>
            </div>
         </td>
         <td class="w33 textTop">
            <div>
               <div class="lead">Factura:</div>
               <div><strong>Nº:</strong> {{$invoice_number}}</div>
               <div><strong>Fecha:</strong> {{$date}}</div>
               <div><strong>Estatus:</strong> Pagada</div>
            </div>
         </td>
      </tr>
   </table>
   <table class="w100">
      <head>
         <tr>
            <td class="bglight pt10 pb10">Descripción</td>
            <td class="bglight textCenter pt10 pb10">Cantidad</td>
            <td class="bglight textCenter pt10 pb10">Precio</td>
            <td class="bglight textEnd pt10 pb10">Precio total</td>
         </tr>
      </head>
      <body>
         @php
            $tax = 0;
            $iva = 0;
            $subtotal = 0;
         @endphp
         @foreach ($products as $item)
            <tr>
               <td class="pt10 pb10">{{$item->name}}</td>
               <td class="textCenter pt10 pb10">{{$item->qty}}</td>
               <td class="textEnd pt10 pb10">{{$number->formatCurrency($item->price, "EUR")}}</td>
               <td class="textEnd pt10 pb10">{{$number->formatCurrency($item->priceSIva, "EUR")}}</td>
            </tr>
         @endforeach
      </body>
   </table>
   <hr />
   <table class="w100 mt10 mb30">
      <tr>
         <td class="w50 textTop">Gracias por su pedido</td>
         <td class="w33 textEnd">
            <table class="w100">
               <tr>
                  <td class="textEnd pe10 pt10 pb10">Sub total</td>
                  <td class="textEnd ps10 pt10 pb10 lead">{{$number->formatCurrency($subtotal, "EUR")}}</td>
               </tr>
               <tr>
                  <td class="textEnd pe10 pt10 pb10">Impuesto Iva ({{$iva}}%)</td>
                  <td class="textEnd ps10 pt10 pb10 lead">{{$number->formatCurrency($tax, "EUR")}}</td>
               </tr>
               <tr>
                  <td class="textEnd pe10 pt10 pb10">Total</td>
                  <td class="textEnd ps10 pt10 pb10 lead">{{$number->formatCurrency($order->total, "EUR")}}</td>
               </tr>
            </table>
         </td>
      </tr>
   </table>
   <footer class="textCenter">
      <div class="my-1">{{$options->company_name}} - {{$options->address}} - {{$options->postal_code}} {{$options->city}} - {{$options->province}}, {{$options->country}}</div>
      <div class="my-1">E-mail: <span class="textColorMV">{{$options->email}}</span> - Tels: {{$options->telephone}}</div>
   </footer>
</body>
</html>
