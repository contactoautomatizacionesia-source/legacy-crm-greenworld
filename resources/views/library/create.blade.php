@extends('template')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.5.0/dropzone.js"></script>
<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
<style>
    .footer {
        position: fixed;
        left: 0;
        bottom: 0;
        width: 100%;
        background-color: #9C27B0;
        color: white;
        text-align: center;
    }

    body {
        background-color: #EDF7EF
    }
    
    .dropzone {
        border: 2px dashed rgba(0,0,0,0.3);
        background-color: transparent;
        min-height: 30vh;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        justify-content: center;
    }

    .dropzone .dz-preview.dz-image-preview {
        background: transparent !important;
    }
</style>
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3 mb-3">
      <h2 class="text-xl">Libreria de medios:</h2>
      <a class="btn btn-outline-light btn-sm btn-size ml-auto mr-2" href="{{ route('library.index') }}" title="Upload files">
         Regresar <i class="fa fa-plus"></i>
      </a>
   </div>
   <div class="px-3 pt-3 pb-2 d-flex bg-white shadow rounded mx-6 my-3 mb-3">
      <h2 class="text-xl">Subir imagenes a la galeria | Arrastra y suelta o dale click al recuadro.</h2>
   </div>
   <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="row max-w-full"></div>
      <form method="post" action="{{route('library.store')}}" enctype="multipart/form-data" class="dropzone max-w-full" id="dropzone">
         @csrf
      </form>
   </div>
</div>
<script type="text/javascript">
   Dropzone.options.dropzone = {
      maxFilesize: 12,
      resizeQuality: 1.0,
      acceptedFiles: ".jpeg,.jpg,.png,.gif,.webp,.pdf",
      addRemoveLinks: true,
      timeout: 60000,
      removedfile: function(file) {
         var name = file.upload.filename;
         $.ajax({
            headers: {
               'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            type: 'DELETE',
            url: '{{url("library/destroy")}}',
            data: {filename: name},
            success: function (data) {
               console.log("File has been successfully removed!!");
            },
            error: function(e) {
               console.log(e);
            }
         });

         var fileRef;
         return (fileRef = file.previewElement) != null ? 
         fileRef.parentNode.removeChild(file.previewElement) : void 0;
      },
      success: function (file, response) {
         console.log(response);
      },
      error: function (file, response) {
         return false;
      }
   };
</script>
@endsection