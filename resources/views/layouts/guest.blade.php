<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
   <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <title>CRM Mundoenverde</title>

      <script src="https://cdn.tailwindcss.com"></script>
      <script>
         tailwind.config = {
            theme: {
               extend: {
                  colors: {
                     clifford: '#da373d',
                     bodyBG: '#f4f8fb',
                     borderPrimary: '#6375ff',
                     cardIconBG: '#fbfbfb',
                     searchBG: '#f5f5f7',
                     dashboardHover: '#efefef',
                     greenPrimary: '#43c68e',
                     yellowPrimary: '#e7993a',
                     skyBlue: '#7ac4e8',
                     darkGreen: '#1f9764',
                     mundoVerdeGreen: '#3d9266',
                     mundoVerdeDarkGreen: '#2c6e4c',
                     grayTopBar: '#a7b1b3',
                     bodyTableBG: '#f7f7f7',
                     labelFilterBorder: '#ebedf2',
                     labelFilterBG: '#f4f5f8',
                     reloadButtonBG: '#9d9dbd',
                     reloadButtonHoverBG: '#70709e',
                     stockBGTransparent: '#3d92662a',
                     stockBorderGreen: '#3d926652',
                     redPriceColor: '#d64b4b',
                     agotadoBG: '#ec9f9a',
                     agotadoColor: '#df3131',
                     agotadoBorderColor: '#ce736d',
                  },
                  spacing: {
                     '10px': '10px',
                     '14px': '14px',
                     '15px': '15px',
                     '16px': '16px',
                     '20px': '20px',
                     '23px': '23px',
                     '24px': '24px',
                     '25px': '25px',
                     '30px': '30px',
                     '32px': '32px',
                     '35px': '35px',
                     '42px': '42px',
                     '50px': '50px',
                     '60px': '60px',
                     '70px': '70px',
                     '80px': '80px',
                     '100px': '100px',
                     '120px': '120px',
                     '130px': '130px',
                     '140px': '140px',
                     '150px': '150px',
                     '170px': '170px',
                     '206px': '206px',
                     '220px': '220px',
                     '500px': '500px'
                  },
                  fontSize: {
                     '11px': '11px',
                  },
               }
            }
         }
      </script>
      <link rel="stylesheet" href="{{config('app.url')}}/css/app.css">
   
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
   
      <script src="https://apis.google.com/js/platform.js" async defer></script>

      <!-- Fonts -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

      <!-- Styles -->
      <link rel="stylesheet" href="{{ mix('css/app.css') }}">

      <!-- Scripts -->
      <script src="{{ mix('js/app.js') }}" defer></script>
   </head>
   <body>
      <div class="font-sans text-gray-900 antialiased">{{ $slot }}</div>
   </body>
</html>
