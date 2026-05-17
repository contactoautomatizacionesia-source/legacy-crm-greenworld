<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="csrf-token" content="{{csrf_token()}}">
      <link rel="stylesheet" href="jodit-pro/es2021/jodit.fat.min.css"/>
      <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300i,400,400i,700,700i" rel="stylesheet">
      <script src="jodit-pro/es2021/jodit.fat.min.js"></script>
      <script src="jodit-pro/assets/prism.js"></script>
   </head>
   <body class="bg-bodyBG" style="overflow-x: hidden!important;">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <textarea id="editor" name="editor">Jodit test</textarea>
               <script>
                  const editor = Jodit.make('#editor', {
                     textIcons: false,
                     toolbarButtonSize: 'small',
                     iframe: false,
                     iframeStyle: '*,.jodit-wysiwyg {color:red;}',
                     height: 530,
                     defaultMode: Jodit.MODE_WYSIWYG,
                        history: {
                        timeout: 100
                     },
                     uploader: {
                        "insertImageAsBase64URI": true
                     },
                     filebrowser: {
                        ajax: {
                           url: 'http://localhost:8181/index.php'
                        }
                     },
                     commandToHotkeys: {
                        'openreplacedialog': 'ctrl+p'
                     }
                  });
               </script>
            </div>
         </div>
      </div>
   </body>
</html>