<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="{{csrf_token()}}">

   <title>Summernote with Bootstrap 4</title>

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

   <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
   
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

   <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
   <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

   <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.bootstrap4.css">
   <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
   <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap4.js"></script>

   <script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>
</head>
<body class="bg-bodyBG" style="overflow-x: hidden!important;">
   <div class="container">
      <div class="row">
         <div class="col-12 mt-9">
            <div id="carouselExampleDark" class="carousel carousel-dark slide">
               <div class="carousel-indicators">
                  <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
               </div>
               <div class="carousel-inner">
                  <div class="carousel-item active" data-bs-interval="10000">
                     <img src="imagen1.png" class="d-block w-100" alt="...">
                     <div class="carousel-caption d-none d-md-block">
                        <h5>First slide label</h5>
                        <p>Some representative placeholder content for the first slide.</p>
                     </div>
                  </div>
                  <div class="carousel-item" data-bs-interval="2000">
                     <img src="imagen2.png" class="d-block w-100" alt="...">
                     <div class="carousel-caption d-none d-md-block">
                        <h5>Second slide label</h5>
                        <p>Some representative placeholder content for the second slide.</p>
                     </div>
                  </div>
                  <div class="carousel-item">
                     <img src="imagen3.png" class="d-block w-100" alt="...">
                     <div class="carousel-caption d-none d-md-block">
                        <h5>Third slide label</h5>
                        <p>Some representative placeholder content for the third slide.</p>
                     </div>
                  </div>
               </div>
               <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
               </button>
               <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
               </button>
            </div>
         </div>
      </div>
   </div>
</body>
</html>