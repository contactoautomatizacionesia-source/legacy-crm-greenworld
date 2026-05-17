@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow rounded mx-6 my-3">
      <h1 class="lead">Crear página</h1>
      <a href="{{ route('pages.index') }}" class="btn btn-outline-light btn-sm mr-1 btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div class="bg-white rounded shadow p-3">
         <form id="formPage" action="{{$option==="create" ? route('pages.store'):route('pages.update', $page->id)}}" method="POST" class="needs-validation" novalidate>
            @csrf

            @if ($option === "edit")
               @method('PUT')
            @endif

            <div class="d-flex mb-3">
               <h3 class="lead">Datos de página</h3>
               <button type="button" class="btn btn-success btn-size ml-auto" data-bs-toggle="tooltip" data-bs-placement="top" 
                  data-bs-custom-class="custom-tooltip" data-bs-title="Crear nueva página" id="guardar">
                  Guardar <i class="fa fa-save"></i>
               </button>
            </div>

            <div class="row">
               <div class="col-2">
                  <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                     <button class="nav-link active text-left" id="v-pills-config-tab" data-toggle="pill" data-target="#v-pills-config" type="button" role="tab" aria-controls="v-pills-config" aria-selected="true">Configuración</button>
                     <button class="nav-link text-left" id="v-pills-body-tab" data-toggle="pill" data-target="#v-pills-body" type="button" role="tab" aria-controls="v-pills-body" aria-selected="false">Contenido</button>                     
                  </div>
               </div>
               <div class="col-10">
                  <div class="tab-content" id="v-pills-tabContent">
                     <div class="tab-pane fade show active" id="v-pills-config" role="tabpanel" aria-labelledby="v-pills-config-tab">
                        <div class="form-group row px-3">
                           <label for="published" class="text-left col-mb">Publicado</label>
                           <div class="col-md-9">
                              <div class="w-full">
                                 <label class="switch">
                                    <input {{ $page->published ? 'checked' : '' }} class="form-check-input" type="checkbox" name="published" id="published">
                                    <span class="slider round"></span>
                                 </label>
                              </div>
                           </div>
                        </div>
                        <div class="mb-6">
                           <label for="title" class="form-label">Título:</label>
                           <input type="text" class="form-control" id="title" name="title" value="{{ $page->title ?? '' }}" required>
                        </div>
                        <div class="mb-6">
                           <label for="url" class="form-label">Url:</label>
                           <input type="text" class="form-control" id="url" name="url" value="{{ $page->url ?? '' }}" required>
                        </div>
                        <div class="mb-4 row">
                           <div class="form-check mb-3 col-12">
                              <input {{trim($page->location)==='body' ? 'checked':''}} class="form-check-input" type="radio" name="location" id="locationB" value="body">
                              <label class="form-check-label lead" for="container">
                                 Cuerpo página.
                              </label>
                           </div>
                           <div class="mb-3 col-12">
                              <label for="position" class="form-label">Posición (XPath):</label>
                              <input type="text" class="form-control" id="position" name="position" value="{{ $page->position ?? '' }}">
                           </div>
                        </div>
                        <div class="mb-3 d-flex px-0">
                           <div class="form-check mb-3 px-0">
                              <input {{trim($page->location)==='head' ? 'checked':''}} class="form-check-input" type="radio" name="location" id="locationH" value="head">
                              <label class="form-check-label lead" for="container">Menú principal.</label>
                           </div>
                           <button onclick="add_menu('header')" type="button" class="btn btn-primary ml-auto">
                              <i class="fa fa-plus"></i>
                           </button>
                        </div>
                        <div class="mb-4">
                           <label><strong>Opciones de menú:</strong></label>
                           <table class="table table-striped mt-2">
                              <thead>
                                 <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" class="col-6">Nombre</th>
                                    <th scope="col" class="col-4">Url</th>
                                    <th scope="col" class="col-1">Estatus</th>
                                    <th scope="col" class="col-1">Orden</th>
                                    <th scope="col" class="bg-light">Opción</th>
                                 </tr>
                              </thead>
                              <tbody id="bodyH">
                                 @forelse ($header as $head)
                                    <tr>
                                       <td><i class="fa fa-arrows-h"></i></td>
                                       <td>{{$head['name']}}</td>
                                       <td>{{$head['url']}}</td>
                                       <td class="text-center">
                                          <span class="badge badge-{{$head['publish']===1 ? 'primary':'danger'}} px-2">{{ $head['publish']===1 ? 'Publicado':'Inactivo' }}</span>
                                       </td>
                                       <td class="text-center">{{$head['order']}}</td>
                                       <td class="bg-light text-center px-0">
                                          @if ($head['readonly']===0)
                                             <button onclick="edit_menu({{ $head['id'] }})" type="button" class="btn btn-sm text-primary p-0">
                                                <i class="fa fa-edit"></i>
                                             </button>
                                             <button onclick="destroy_menu({{ $head['id'] }})" type="button" class="btn btn-sm text-secondary p-0">
                                                <i class="fa fa-trash"></i>
                                             </button>
                                          @endif
                                       </td>
                                    </tr>
                                 @empty
                                    <p>Sin opciones de menú configuradas.</p>
                                 @endforelse
                              </tbody>
                           </table>
                        </div>
                        <div class="mb-3 d-flex px-0">
                           <div class="form-check mb-3 px-0">
                              <input {{trim($page->location)==='footer' ? 'checked':''}} class="form-check-input" type="radio" name="location" id="locationF" value="footer">
                              <label class="form-check-label lead" for="container">Menú Pie página.</label>
                           </div>
                           <button onclick="add_menu('footer')" type="button" class="btn btn-primary ml-auto">
                              <i class="fa fa-plus"></i>
                           </button>
                        </div>
                        <div class="mb-3">
                           <label><strong>Opciones de menú:</strong></label>
                           <table class="table table-striped mt-2">
                              <thead>
                                 <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" class="col-4">Nombre</th>
                                    <th scope="col" class="col-3">Url</th>
                                    <th scope="col" class="col-1">Grupo</th>
                                    <th scope="col" class="col-1">Estatus</th>
                                    <th scope="col" class="col-1">Modo</th>
                                    <th scope="col" class="col-1">Orden</th>
                                    <th class="bg-light">Opción</th>
                                 </tr>
                              </thead>
                              <tbody id="bodyF">
                                 @forelse ($footer as $foo)
                                    <tr>
                                       <td><i class="fa fa-arrows-h"></i></td>
                                       <td>{{$foo['name']}}</td>
                                       <td>{{$foo['url']}}</td>
                                       <td>{{$foo['group']}}</td>
                                       <td class="text-center">
                                          <span class="badge badge-{{$foo['publish']===1 ? 'primary':'danger'}} px-2">{{ $foo['publish']===1 ? 'Publicado':'Inactivo' }}</span>
                                       </td>
                                       <td class="text-center">
                                          <span class="badge badge-{{$foo['readonly']===1 ? 'success':'warning'}} px-3">{{$foo['readonly']===1 ? 'Lectura':'Editable'}}</span>
                                       </td>
                                       <td class="text-center">{{$foo['order']}}</td>
                                       <td class="bg-light text-center px-0">
                                          @if ($foo['readonly']===0)
                                             <button onclick="edit_menu({{ $foo['id'] }})" type="button" class="btn btn-sm text-primary p-0">
                                                <i class="fa fa-edit"></i>
                                             </button>
                                             <button onclick="destroy_menu({{ $foo['id'] }})" type="button" class="btn btn-sm text-secondary p-0">
                                                <i class="fa fa-trash"></i>
                                             </button>
                                          @endif
                                       </td>
                                    </tr>
                                 @empty
                                    <p>Sin opciones de menú configuradas.</p>
                                 @endforelse
                              </tbody>
                           </table>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="v-pills-body" role="tabpanel" aria-labelledby="v-pills-body-tab">
                        <div class="mb-3">
                           <div class="p-0" style="max-height: 800px!important; height: 800px!important;">
                              @if ($option==='edit')
                                 <iframe id="iframe_editor" class="w-100 h-100" src="{{env('APP_URL')}}/jodit?id={{$page->id}}&model=Page&column=body&height=770" title="Jodit"></iframe>
                              @else
                                 <iframe id="iframe_editor" class="w-100 h-100" src="{{env('APP_URL')}}/jodit?height=770" title="Jodit"></iframe>
                              @endif
                              <textarea class="form-control hidden" name="body" id="body" rows="20" required>{{ $page->body ?? '' }}</textarea>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

{{-- Modal para crear opción de menú.  --}}
<div id="modalAddMenu" class="modal" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header lead">
            <h5 class="modal-title">Crear Menú.</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body"></div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button id="btnStoreMenu" type="button" class="btn btn-success">Guardar</button>
         </div>
      </div>
   </div>
</div>

{{-- Modal para editar opción de menú.  --}}
<div id="modalEditMenu" class="modal" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header lead">
            <h5 class="modal-title">Editar Menú.</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body"></div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button id="btnUpdateMenu" type="button" class="btn btn-success">Actualizar</button>
         </div>
      </div>
   </div>
</div>

@include('loading-modal')

<script>
   var loadingModal = new bootstrap.Modal(document.getElementById('loading'));

   /**
    * Save page.
    */
   $('#guardar').on('click', function() {
      const title = $('#title').val().trim();
      if (title===''){
         alert('Introduzca el título de la página');
         $('#title').focus();
         return false;
      }

      var url = $('#url').val().trim();
      if (url===''){
         alert('Introduzca la url de la página');
         $('#url').focus();
         return false;
      }else{
         url = ('/pages/' + url.replace(/[^a-zA-Z0-9]/g, '')).toLowerCase();
      }

      let location = undefined;
      if ($("#locationB").is(':checked')) location = $('#locationB').val();
      if ($("#locationH").is(':checked')) location = $('#locationH').val();
      if ($("#locationF").is(':checked')) location = $('#locationF').val();
      if (location===undefined){
         alert('Configura la localización del link de la página');
         return false;
      }

      let position = $('#position').val().trim();
      if (location==='body'){
         if (position===''){
            alert('Introduzca la posición de la página');
            $('#position').focus();
            return false;
         }
      } else {
         position = 'NA';
      }
      
      const body = $('#iframe_editor').contents().find('.editor').val();
      if (body===''){
         alert('Introduzca el cuerpo de la página');
         return false;
      }

      if(validate_url(url, 'PP')){
         alert('Url duplicada, verifique!');
         return false;
      }

      $('#body').text(body);
      $("#formPage").trigger("submit");
   });

   /**
    * Menu validation.
    */
   function validate_url(url, type){
      $.ajax({
         async: false,
         type: "GET",
         url: "{{ route('pages/validate-url') }}",
         data: { type: type, url: url },
         dataType: "JSON",
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            return response.response;
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   }

   /**
    * Add options menu.
    */
   function add_menu(type){
      var url = $('#url').val().trim();

      $.ajax({
         type: "GET",
         url: "{{ route('pages/add-menu') }}",
         dataType: "HTML",
         data: { type: type, url: url },
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            $('#modalAddMenu .modal-body').empty();
            $('#modalAddMenu .modal-body').append(response);
            $('#modalAddMenu').modal('show');
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   }

   /**
    * Store options menu.
    */
   $('#btnStoreMenu').on('click', function(){
      let formData = $('#formAddMenu').serializeArray();

      const url = $('#modalAddMenu #url').val().trim();
      if(validate_url(url, 'MM')){
         alert('Url duplicada, verifique!');
         return false;
      }

      $.ajax({
         type: "POST",
         url: "{{ route('pages/store-menu') }}",
         dataType: "HTML",
         data: formData,
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            const data = JSON.parse(response);

            if (data.type === 'header'){
               $('#bodyH').empty();
               $('#bodyH').append(data.html);
            }
            if (data.type === 'footer'){
               $('#bodyF').empty();
               $('#bodyF').append(data.html);
            }

            $('#modalAddMenu').modal('hide');
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   });

   /**
    * Menu option edit.
    */
   function edit_menu(id){
      $.ajax({
         type: "GET",
         url: "{{ route('pages/edit-menu') }}",
         dataType: "HTML",
         data: { id: id },
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            $('#modalEditMenu .modal-body').empty();
            $('#modalEditMenu .modal-body').append(response);
            $('#modalEditMenu').modal('show');
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   }

   /**
    * Update options menu.
    */
   $('#btnUpdateMenu').on('click', function(){
      let formData = $('#formEditMenu').serializeArray();

      const url = $('#modalEditMenu #url').val().trim();
      if(validate_url(url, 'MM')){
         alert('Url duplicada, verifique!');
         return false;
      }

      $.ajax({
         type: "POST",
         url: "{{ route('pages/update-menu') }}",
         dataType: "HTML",
         data: formData,
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            const data = JSON.parse(response);

            if (data.type === 'header'){
               $('#bodyH').empty();
               $('#bodyH').append(data.html);
            }
            if (data.type === 'footer'){
               $('#bodyF').empty();
               $('#bodyF').append(data.html);
            }

            $('#modalEditMenu').modal('hide');
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   });

   /**
    * Menu delete.
    */
   function destroy_menu(id){
      $.ajax({
         type: "GET",
         url: "{{ route('pages/destroy-menu') }}",
         dataType: "HTML",
         data: { id : id },
         beforeSend: function() {
            loadingModal.show();
         },
         complete: function() {
            loadingModal.hide();
         },
         success: function(response){
            const data = JSON.parse(response);

            if (data.type === 'header'){
               $('#bodyH').empty();
               $('#bodyH').append(data.html);
            }
            if (data.type === 'footer'){
               $('#bodyF').empty();
               $('#bodyF').append(data.html);
            }
         },
         error: function(error){
            console.log('Error:' + error);
         }
      });
   }

   /**
    * Url auto generate.
    */
   $('#title').on('change', function(){
      const title = $('#title').val();
      const url = ('/pages/' + title.replace(/[^a-zA-Z0-9]/g, '')).toLowerCase();

      $('#url').val(url);
   });

</script>
@endsection