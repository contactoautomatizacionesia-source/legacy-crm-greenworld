@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
      <h1 class=" lead">Configuraciónes Generales</h1>
      <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="px-3 pt-3 bg-white shadow-md rounded-md mb-3">
         <div class="row mb-3">
            <div class="col-3">
               <div class="nav flex-column nav-pills mb-6" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                  <a class="nav-link active" id="v-pills-options-tab" data-toggle="pill" href="#v-pills-options" role="tab" aria-controls="v-pills-options" aria-selected="true">Opciones Generales</a>
                  <a class="nav-link" id="v-pills-pages-tab" data-toggle="pill" href="#v-pills-pages" role="tab" aria-controls="v-pills-pages" aria-selected="false">Configuración de Pagos</a>
                  <a class="nav-link" id="v-pills-categories-tab" data-toggle="pill" href="#v-pills-categories" role="tab" aria-controls="v-pills-categories" aria-selected="false">Reglas para Ventas</a>
                  <a class="nav-link" id="v-pills-topbar-tab" data-toggle="pill" href="#v-pills-topbar" role="tab" aria-controls="v-pills-topbar" aria-selected="false">Notificaciones Top Bar</a>
                  <a class="nav-link" id="v-pills-newletter-tab" data-toggle="pill" href="#v-pills-newletter" role="tab" aria-controls="v-pills-newletter" aria-selected="false">Suscripción Newletter</a>
               </div>
            </div>
            <div class="col-9 mb-3">
               <div class="tab-content" id="v-pills-tabContent">
                  <div class="tab-pane fade {{ session('option')!==null ? (session('option')==='general-options' ? 'show active' : '') : 'show active' }}" id="v-pills-options" role="tabpanel" aria-labelledby="v-pills-options-tab">
                     @include('settings.general-options')
                  </div>
                  <div class="tab-pane fade {{ session('option')!==null ? (session('option')==='config-pages' ? 'show active' : '') : '' }}" id="v-pills-pages" role="tabpanel" aria-labelledby="v-pills-pages-tab">
                     @include('settings.config-pages')
                  </div>
                  <div class="tab-pane fade {{ session('option')!==null ? (session('option')==='category-rules' ? 'show active' : '') : '' }}" id="v-pills-categories" role="tabpanel" aria-labelledby="v-pills-categories-tab">
                     @include('settings.category-rules')
                  </div>
                  <div class="tab-pane fade {{ session('option')!==null ? (session('option')==='notif-topbar' ? 'show active' : '') : '' }}" id="v-pills-topbar" role="tabpanel" aria-labelledby="v-pills-topbar-tab">
                     @include('settings.notif-topbar')
                  </div>
                  <div class="tab-pane fade {{ session('option')!==null ? (session('option')==='suscriber-newletter' ? 'show active' : '') : '' }}" id="v-pills-newletter" role="tabpanel" aria-labelledby="v-pills-newletter-tab">
                     @include('settings.suscriber-newletter')
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@endsection