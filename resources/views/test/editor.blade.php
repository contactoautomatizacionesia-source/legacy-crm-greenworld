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

      <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

      <link href="https://unpkg.com/quill-better-table@1.2.10/dist/quill-better-table.css" rel="stylesheet">
      <script src="https://unpkg.com/quill-better-table@1.2.10/dist/quill-better-table.min.js"></script>
   </head>
   <body class="bg-bodyBG" style="overflow-x: hidden!important;">
      <div class="container">
         <div class="row">
            <div class="col-12 mt-9">
               <h4>Quill</h4>
            </div>
         </div>
         <div class="row">
            <div class="col-12 mt-9">
               <div class="mb-1">
                  <button id="insert-table" type="button" class="btn btn-sm btn-secondary py-0">Insertar tabla</button>
                  <button id="get-table" type="button" class="btn btn-sm btn-secondary py-0">Get table</button>
                  <button id="get-contents" type="button" class="btn btn-sm btn-secondary py-0">Get contents</button>
               </div>
               <div id="editor"></div>
               <p id="delta-view"></p>
               <script>
                  const toolbarOptions = [
                     ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                     ['blockquote', 'code-block'],
                     ['link', 'image', 'video', 'formula'],

                     [{ 'header': 1 }, { 'header': 2 }],               // custom button values
                     [{ 'list': 'ordered'}, { 'list': 'bullet' }, { 'list': 'check' }],
                     [{ 'script': 'sub'}, { 'script': 'super' }],      // superscript/subscript
                     [{ 'indent': '-1'}, { 'indent': '+1' }],          // outdent/indent
                     [{ 'direction': 'rtl' }],                         // text direction

                     [{ 'size': ['small', false, 'large', 'huge'] }],  // custom dropdown
                     [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

                     [{ 'color': [] }, { 'background': [] }],          // dropdown with defaults from theme
                     [{ 'font': [] }],
                     [{ 'align': [] }],
                     
                     ['clean'],                            // remove formatting button
                     ['undo' , 'redo' ]
                  ];

                  Quill.register({
                     'modules/better-table': quillBetterTable
                  }, true);

                  const quill = new Quill('#editor', {
                     modules: {
                        toolbar: toolbarOptions,
                        'better-table': {
                           operationMenu: {
                              items: {
                                 unmergeCells: {
                                    text: 'Another unmerge cells name'
                                 }
                              },
                              color: {
                                 colors: ['green', 'red', 'yellow', 'blue', 'white'],
                                 text: 'Background Colors:'
                              }
                           }
                        },
                        history: {
                           delay: 2000,
                           maxStack: 500,
                           userOnly: true
                        }
                     },
                     theme: 'snow',
                  });

                  quill.history.undo();
                  quill.history.redo();

                  let tableModule = quill.getModule('better-table')

                  document.body.querySelector('#insert-table').onclick = () => {
                     tableModule.insertTable(2, 2)
                  }
                  document.body.querySelector('#get-table').onclick = () => {
                     console.log(tableModule.getTable())
                  }
                  document.body.querySelector('#get-contents').onclick = () => {
                     updateDeltaView(quill)
                  }

                  function updateDeltaView (quill) {
                     document.body.querySelector('#delta-view').innerHTML = JSON.stringify(quill.getContents())
                  }
               </script>
            </div>
            <style>
               #show li {
                  text-align:-webkit-match-parent; 
                  display:list-item;
                  text-indent: 1em; 
                  list-style: inside;
               }
               #show ul, ol{ 
                  margin-left: -30px !important;
               }
           </style>
         </div>
         <div class="row">
            <div class="col-12">
               <button type="button" class="btn btn-primary btn-md"></button>
            </div>
            <div class="col-12">
               
            </div>
         </div>
      </div>
   </body>
</html>