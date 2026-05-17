<!doctype html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <style>
      p {
         font-size: 12px;
      }
      .signature {
         font-style: italic;
      }
   </style>
</head>
<body>
<div>
   <table>
      <tbody>
         <tr>
            <td>Fecha: </td>
            <td>{{ $fecha }}</td>
         </tr>
         <tr>
            <td>Nombre: </td>
            <td>{{ $name }}</td>
         </tr>
         <tr>
            <td>Correo: </td>
            <td>{{ $email }}</td>
         </tr>
      </tbody>
   </table>
   <div>{!! $body !!}</div>
   @if (isset($url))
      <div><a href="{{ $url }}">{{ $url }}</a></div>
   @endif
</div>
</body>
</html>