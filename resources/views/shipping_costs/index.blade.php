@extends('template')

@section('content')
<div class="mt-6">

   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-4 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-6 bg-white shadow-md">
         <h4>Gastos de Envío</h4>
      </div>
   </div>

   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-4 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-6 bg-white shadow-md">
         <form action="{{route('calendar.store')}}" method="post" class="flex items-center gap-5 w-full">
            @csrf
            <div class="bg-white rounded-xl">
               <div class="flex justify-between items-center">
                  <label class="text-md w-100px" for="fecha">Fecha</label>
                  <input type="date" name="fecha" id="fecha" class="w-full border border-gray-200 px-4 py-1 ml-16">
               </div>
            </div>
            <div class="bg-white rounded-xl">
               <div class="flex justify-between items-center">
                  <label class="text-md w-100px" for="concepto">Concepto</label>
                  <input type="text" name="concepto" id="concepto" class="w-full border border-gray-200 px-4 py-1 ml-16">
               </div>
            </div>
            <div class="bg-white rounded-xl">
               <div class="flex items-center justify-end">
                  <button type="button" onclick="test()" class="px-6 py-2 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
                  <span>Test</span>
                  </button>
                  <button type="submit" class="px-6 py-2 rounded bg-mundoVerdeGreen text-white flex items-center justify-center hover:bg-mundoVerdeDarkGreen duration-300">
                  <img class="w-16px mr-2" src="images/plus.png" alt="">
                  <span>Crear Festivo</span>
                  </button>
               </div>
            </div>
         </form>
      </div>
   </div>

   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-4 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
      <div class="p-6 bg-white shadow-md">
         <nav>
            <div class="nav nav-tabs" id="nav-tab" role="tablist">
               <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">Home</a>
               <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">Profile</a>
               <a class="nav-item nav-link" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="false">Contact</a>
            </div>
         </nav>
         <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">home</div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">profile</div>
            <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">contact</div>
         </div>
      </div>
   </div>

</div>
@endsection
