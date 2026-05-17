<form method="POST" action="/settings/{{ $options->id }}">
   @csrf
   @method('PUT')
   <input type="hidden" name="options" value="notif-topbar">

   <div class="mb-3 d-flex border-bottom pb-3">
      <h3 class="lead"><strong>Notificaciones Top Bar</strong></h3>
      <button type="submit" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">Guardar <i class="fa fa-save"></i></button>
   </div>

   <div class="px-3 pt-3 pb-1 rounded shadow-md mb-3">
      <div class="form-group row">
         <label for="notif_toolbar_status" class="col text-right">Estatus:</label>
         <div class="col">
            <select name="notif_toolbar_status" id="notif_toolbar_status" class="form-control form-control-sm">
               <option value="NULL">Desactivado</option>
               <option value="alert-primary" {{ $options->notif_toolbar_status == 'alert-primary' ? 'selected' : '' }} class="text-primary">Normal</option>
               <option value="alert-success" {{ $options->notif_toolbar_status == 'alert-success' ? 'selected' : '' }} class="text-success">Satisfactorio</option>
               <option value="alert-danger" {{ $options->notif_toolbar_status == 'alert-danger' ? 'selected' : '' }} class="text-danger">Danger</option>
               <option value="alert-warning" {{ $options->notif_toolbar_status == 'alert-warning' ? 'selected' : '' }} class="text-warning">Peligro</option>
            </select>
         </div>
      </div>
      <div class="form-group row">
         <div class="col-sm-12">
            <label for="notif_toolbar_text">Mensaje:</label>
            <textarea name="notif_toolbar_text" id="notif_toolbar_text" rows="2" class="form-control form-control-sm">{{ $options->notif_toolbar_text }}</textarea>
         </div>
      </div>
      @if (!is_null($options->notif_toolbar_status))
         <div class="form-group row">
            <div class="col-sm-12">
               <label for="notif_toolbar_text">Vista:</label>
               <div class="alert {!! $options->notif_toolbar_status !!} mb-0 text-center p-1" role="alert">{!! $options->notif_toolbar_text !!}</div>
            </div>
         </div>
      @endif
   </div>

</form>
<style>
   .ck-editor__editable_inline{
      min-height: 150px;
   }
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/super-build/ckeditor.js"></script>
<script>

   const editorFull = (selector) => {
      CKEDITOR.ClassicEditor.create(document.getElementById(selector), {
         toolbar: {
            items: [
               'findAndReplace', 'selectAll', '|',
               'heading', '|',
               'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
               'bulletedList', 'numberedList', 'todoList', '|',
               'outdent', 'indent', '|',
               '-',
               'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
               'alignment', '|',
               'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
               'specialCharacters', 'horizontalLine', 'pageBreak',
            ],
            shouldNotGroupWhenFull: true
         },
         list: {
            properties: {
               styles: true,
               startIndex: true,
               reversed: true
            }
         },
         heading: {
            options: [
               { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
               { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
               { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
               { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
               { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
               { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
               { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
            ]
         },
         placeholder: 'Notificación!',
         ckbox: {
            tokenUrl: 'https://102077.cke-cs.com/token/dev/Wp4ndrCdMaFAliLOAOExH5qmaSxaottOCAwo?limit=10'
         },
         removePlugins: [
            'EasyImage',
            'RealTimeCollaborativeComments',
            'RealTimeCollaborativeTrackChanges',
            'RealTimeCollaborativeRevisionHistory',
            'PresenceList',
            'Comments',
            'TrackChanges',
            'TrackChangesData',
            'RevisionHistory',
            'Pagination',
            'WProofreader',
            'MathType'
         ]
      });
   }

   editorFull("notif_toolbar_text");

</script>