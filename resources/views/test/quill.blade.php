<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="csrf-token" content="{{csrf_token()}}">
   
      <title>Quill with Bootstrap 4</title>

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

      <link href="/styles.css" rel="stylesheet" />
      <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
      <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css" />
      <script src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css" />   
   </head>
   <body class="bg-bodyBG" style="overflow-x: hidden!important;">
      <div class="container">
         <div class="row mb-3">
            <div class="col-12 mt-9">
               <h4>Quill</h4>
            </div>
         </div>
         <div class="row mb-3">
            <div class="col-12">
               <div class="form-floating mb-3">
                  <p id="texto" class="bg-white border" style="height: 500px;">Texto a mostrar</p>
               </div>
               <button id="show" type="button" class="btn btn-primary">Mostrar</button>
            </div>
         </div>
         <div class="row">
            <div class="col-12">
               <div id="toolbar-container">
                  <span class="ql-formats">
                     <select class="ql-font"></select>
                     <select class="ql-size"></select>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-bold"></button>
                     <button class="ql-italic"></button>
                     <button class="ql-underline"></button>
                     <button class="ql-strike"></button>
                  </span>
                  <span class="ql-formats">
                     <select class="ql-color"></select>
                     <select class="ql-background"></select>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-script" value="sub"></button>
                     <button class="ql-script" value="super"></button>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-header" value="1"></button>
                     <button class="ql-header" value="2"></button>
                     <button class="ql-blockquote"></button>
                     <button class="ql-code-block"></button>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-list" value="ordered"></button>
                     <button class="ql-list" value="bullet"></button>
                     <button class="ql-indent" value="-1"></button>
                     <button class="ql-indent" value="+1"></button>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-direction" value="rtl"></button>
                     <select class="ql-align"></select>
                  </span>
                  <span class="ql-formats">
                     <button class="ql-link"></button>
                     <button class="ql-image"></button>
                     <button class="ql-video"></button>
                     <button class="ql-formula"></button>
                  </span>
                  <span class="ql-formats">
                       <button class="ql-clean"></button>
                  </span>
               </div>
               <div id="editor"></div>
               <script>
                  const quill = new Quill('#editor', {
                    modules: {
                      syntax: true,
                      toolbar: '#toolbar-container',
                    },
                    placeholder: 'Compose an epic...',
                    theme: 'snow',
                  });

                  const target = 'line 50';
                  const bounds = quill.selection.getBounds(
                     text.indexOf(target),
                     target.length
                  );
                  if (bounds) {
                     quill.scrollRectIntoView(bounds);
                  }                  

                  $('#show').on('click', function(){
                     var body_category = quill.container.firstChild.innerHTML;
                     $('#texto').html(body_category);
                  });
               </script>
            </div>
            <style>

            </style>
         </div>
      </div>
   </body>
</html>