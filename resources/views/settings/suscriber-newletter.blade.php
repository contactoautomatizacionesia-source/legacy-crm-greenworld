<form method="POST" action="/settings/{{ $options->id }}">
   @csrf
   @method('PUT')
   <input type="hidden" name="options" value="suscriber-newletter">

   <div class="mb-3 d-flex border-bottom pb-3">
      <h3 class="lead"><strong>Suscripción Newletter</strong></h3>
      <button type="submit" class="btn btn-outline-success btn-sm btn-size text-success ml-auto">
         Guardar <i class="fa fa-save"></i>
      </button>
   </div>
   <div class="px-3 pt-3 pb-1 rounded shadow-md mb-3">
      <div class="form-group row">
         <label for="suscriber_newletter_status" class="col-sm-3 text-right">Estatus:</label>
         <div class="col-sm-3">
            <select name="suscriber_newletter_status" id="suscriber_newletter_status" class="form-control form-control-sm">
               <option value="0" {{isset($suscriber_newletter['status']) ? ($suscriber_newletter['status']=='0' ? 'selected' : '') : ''}}>Desactivado</option>
               <option value="1" {{isset($suscriber_newletter['status']) ? ($suscriber_newletter['status']=='1' ? 'selected' : '') : ''}}>Activado</option>
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label for="suscriber_newletter_coupon" class="col-sm-3 text-right">Cupon:</label>
         <div class="col-sm-8">
            <select name="suscriber_newletter_coupon" id="suscriber_newletter_coupon" class="form-control form-control-sm">
               <option>Seleccione</option>
               @foreach ($coupons as $coupon)
                  @if ($suscriber_newletter['coupon']!==null)
                     @if ($suscriber_newletter['coupon']===strval($coupon->id))
                        <option value="{{$coupon->id}}" selected>{{$coupon->code}}</option>
                     @else
                        <option value="{{$coupon->id}}">{{$coupon->code}}</option>
                     @endif
                  @else
                     <option value="{{$coupon->id}}">{{$coupon->code}}</option>
                  @endif
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label for="suscriber_newletter_template" class="col-sm-3 text-right">Plantilla:</label>
         <div class="col-sm-8">
            <select name="suscriber_newletter_template" id="suscriber_newletter_template" class="form-control form-control-sm">
               <option>Seleccione</option>
               @foreach ($templates as $template)
                  @if ($suscriber_newletter['template']!==null)
                     @if ($suscriber_newletter['template']===strval($template->id))
                        <option value="{{$template->id}}" selected>{{$template->name}}</option>
                     @else
                        <option value="{{$template->id}}">{{$template->name}}</option>
                     @endif
                  @else
                     <option value="{{$template->id}}">{{$template->name}}</option>
                  @endif
               @endforeach
            </select>
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-3 text-right" for="send_conditions">Info newsletter (url):</label>
         <div class="col-sm-8">
            <input type="text" name="send_conditions" class="form-control form-control-sm" id="send_conditions" value="{{$suscriber_newletter['send_conditions'] ?? 'policies_/legal_notice_conditions_use'}}">
         </div>
      </div>
      <div class="form-group row">
         <label class="col-sm-3 text-right" for="privacy_policy">Políticas de privacidad (url):</label>
         <div class="col-sm-8">
            <input type="text" name="privacy_policy" class="form-control form-control-sm" id="privacy_policy" value="{{$suscriber_newletter['privacy_policy'] ?? 'policies_/privacy_policy'}}">
         </div>
      </div>
      <div class="form-group row">
         <label for="suscriber_newletter_template" class="col-sm-3 text-right">Textos:</label>
         <div class="col-sm-8">
            <nav>
               <div class="nav nav-tabs" id="nav-tab-lan" role="tablist">
                  @foreach($languajes as $key => $lan)
                     @if ($key==0)
                        <button class="nav-link show active" id="nav-{{$lan->code}}-tab" data-toggle="tab" data-target="#nav-{{$lan->code}}" type="button" role="tab" aria-controls="nav-{{$lan->code}}" aria-selected="true">
                     @else
                        <button class="nav-link" id="nav-{{$lan->code}}-tab" data-toggle="tab" data-target="#nav-{{$lan->code}}" type="button" role="tab" aria-controls="nav-{{$lan->code}}" aria-selected="true">
                     @endif
                        {{$lan->name}}
                     </button>
                  @endforeach
               </div>
            </nav>
            <div class="tab-content border-bottom border-left border-right" id="nav-tabContent-lan">
               @foreach($languajes as $key => $lan)
                  <div class="tab-pane fade {{$key==0 ? 'show active':''}} p-3" id="nav-{{$lan->code}}" role="tabpanel" aria-labelledby="nav-{{$lan->code}}-tab">
                     <div class="form-group">
                        <label for="subscribe_newsletter_{{$lan->code}}_1">Parte 1:</label>
                        <textarea rows="2" type="text" name="subscribe_newsletter_{{$lan->code}}_1" class="form-control form-control-sm" id="subscribe_newsletter_{{$lan->code}}_1">{{$suscriber_newletter['texts'][$lan->code][0] ?? $__lan[$lan->code][0]}}</textarea>
                     </div>
                     <div class="form-group">
                        <label for="subscribe_newsletter_{{$lan->code}}_2">Parte 2:</label>
                        <textarea rows="2" type="text" name="subscribe_newsletter_{{$lan->code}}_2" class="form-control form-control-sm" id="subscribe_newsletter_{{$lan->code}}_2">{{$suscriber_newletter['texts'][$lan->code][1] ?? $__lan[$lan->code][1]}}</textarea>
                     </div>
                     <div class="form-group">
                        <label for="subscribe_newsletter_{{$lan->code}}_3">Parte 3:</label>
                        <textarea rows="2" type="text" name="subscribe_newsletter_{{$lan->code}}_3" class="form-control form-control-sm" id="subscribe_newsletter_{{$lan->code}}_3">{{$suscriber_newletter['texts'][$lan->code][2] ?? $__lan[$lan->code][2]}}</textarea>
                     </div>
                  </div>
               @endforeach
            </div>
         </div>
      </div>
   </div>
</form>
<style>
   .ck-editor__editable_inline{
      min-height: 150px;
   }
</style>
<script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/super-build/ckeditor.js"></script>
<script>
   $('#nav-es-tab').tab('show')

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

   editorFull("suscriber_newletter_message");


</script>