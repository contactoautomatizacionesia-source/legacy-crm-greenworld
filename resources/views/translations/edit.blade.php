@extends('template')
@section('content')

    
<div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8 mt-12">

    <form action="{{ route('translations.update', $translation) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="px-6 py-4 pr-0 mb-8 flex items-center justify-end">

            <div class="flex items-center justify-end">

                <a href="{{ route('translations.index') }}">
                    <button type="button" class="px-4 py-2 rounded bg-white mr-4 text-sm hover:bg-gray-100 duration-300">Volver al listado</button>
                </a>

                <button type="submit" class="px-6 text-white py-2 rounded text-sm bg-mundoVerdeGreen hover:bg-mundoVerdeDarkGreen duration-300">Guardar</button>

            </div>

        </div>

        <div class="bg-white rounded-md">

            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-normal text-gray-900">Editar Traduccion</h4>
            </div>

            <div class="p-6 grid grid-cols-1">
    
                <div class="flex justify-between px-6 py-8">
                    <label class="text-sm leading-thing w-100px" for="slug">Valor</label>
                    <div class="w-full">
                        <textarea class="w-full border border-gray-200 px-4 py-1 box-border text-sm" name="value_trad_edit" id="value_trad_edit" cols="30" rows="10">{{$translation->value}}</textarea>
                    </div>
                </div>


            </div>

        </div>

    </form>
    
</div>

<script src="https://cdn.ckbox.io/CKBox/1.1.0/ckbox.js"></script>
<!--
    The "super-build" of CKEditor 5 served via CDN contains a large set of plugins and multiple editor types.
    See https://ckeditor.com/docs/ckeditor5/latest/installation/getting-started/quick-start.html#running-a-full-featured-editor-from-cdn
-->
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/super-build/ckeditor.js"></script>

<script>

const editorFull = (selector) => {
    // This sample still does not showcase all CKEditor 5 features (!)
    // Visit https://ckeditor.com/docs/ckeditor5/latest/features/index.html to browse all the features.
    CKEDITOR.ClassicEditor.create(document.getElementById(selector), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
                'ckbox', 'uploadImage', '|',
                'findAndReplace', 'selectAll', '|',
                'heading', '|',
                'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                'bulletedList', 'numberedList', 'todoList', '|',
                'outdent', 'indent', '|',
                'undo', 'redo',
                '-',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                'alignment', '|',
                'link', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                'textPartLanguage', '|',
                'sourceEditing'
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
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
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
        // https://ckeditor.com/docs/ckeditor5/latest/features/editor-placeholder.html#using-the-editor-configuration
        placeholder: 'Welcome to CKEditor 5 + CKBox!',
        ckbox: {
            // The development token endpoint is a special endpoint to help you in getting started with
            // CKEditor Cloud Services.
            // Please note the development token endpoint returns tokens with the CKBox administrator role.
            // It offers unrestricted, full access to the service and will expire 30 days after being used for the first time.
            // -------------------------------------------------------------
            // !!! You should not use it on production !!!
            // -------------------------------------------------------------
            // Read more: https://ckeditor.com/docs/ckbox/latest/guides/configuration/authentication.html#token-endpoint

            // You need to provide your own token endpoint here
            tokenUrl: 'https://92415.cke-cs.com/token/dev/62bw6KDmglXIMsqs4RJH59zgigSo1qxoDO0r?limit=10'
        },
        // The "super-build" contains more premium features that require additional configuration, disable them below.
        // Do not turn them on unless you reqd the documentation and know how to configure them and setup the editor.
        removePlugins: [
            // These two are commercial, but you can try them out without registering to a trial.
            // 'ExportPdf',
            // 'ExportWord',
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
            // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
            // from a local file system (file://) - load this site via HTTP server if you enable MathType
            'MathType'
        ]
    });
}

editorFull("value_trad_edit");

</script>

@endsection