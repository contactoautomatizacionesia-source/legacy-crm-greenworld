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
            @php
               if (isset($_GET['id'])) {
                  switch ($_GET['model']) {
                     case 'Blog':
                        $data = json_decode(App\Models\Blog::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'BlogCategory':
                        $data = json_decode(App\Models\BlogCategory::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'Product':
                        $data = json_decode(App\Models\Product::select('short_description', 'description')->where('id', $_GET['id'])->first(), true);
                        break;
                     case 'Categories':
                        $data = json_decode(App\Models\Categories::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'Supplier':
                        $data = json_decode(App\Models\Supplier::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'NotifysType':
                        $data = json_decode(App\Models\NotifysType::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'Selection':
                        $data = json_decode(App\Models\Selection::where('id', $_GET['id'])->first(), true);
                        break;
                     case 'BlogConfig':
                        $options = json_decode(App\Models\Option::where("id", $_GET['id'])->where("active", 1)->first());
                        $data = json_decode($options->blog_config, true);
                        break;
                     case 'Page':
                        $data = json_decode(App\Models\Page::where('id', $_GET['id'])->first(), true);
                        break;
                  }
               }
            @endphp
            <textarea id="editor" name="editor" class="editor">{!! isset($_GET['column']) ? ($data[$_GET['column']] ?? '') : '' !!}</textarea>
            <script>
               var height = {{ isset($_GET['height']) ? $_GET['height'] : 530 }};

               const editor = Jodit.make("#editor", {
                  cleanHTML: {
                     denyTags: [],
                     replace: [],
                     removeEmptyAttributes: [],
                     removeEmptyElements: false,
                  },
                  allowTags: ['script'],
                  disablePlugins: ['wrapNodes'],
                  iframe: false,
                  safeMode: false,
                  textIcons: false,
                  iframeStyle: '*,.jodit-wysiwyg {color:red;}',
                  height: height,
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
                  },
               });
            </script>
         </div>
      </div>
   </div>
</body>
</html>