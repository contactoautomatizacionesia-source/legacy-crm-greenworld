@extends('template')
@section('content')
<div class="mt-10 text-sm text-muted">
   <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 mt-3">
      <h1 class="lead">Programación de Promociones</h1>
      <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm btn-size ml-auto">
         Atras <i class="fa fa-arrow-circle-left"></i>
      </a>
   </div>
   <div class="px-4 sm:px-6 md:px-8 bg-bgGray py-3 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 sm:px-6 lg:px-8">
      <div id='programming'></div>
   </div>
</div>

<script type="text/javascript">
  
   $(document).ready(function () {
      /*------------------------------------------
      --------------------------------------------
      CSRF Token Setup
      --------------------------------------------
      --------------------------------------------*/
      $.ajaxSetup({
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
         }
      });
         
      /*------------------------------------------
      --------------------------------------------
      FullCalender JS Code
      --------------------------------------------
      --------------------------------------------*/
      var calendar = $('#programming').fullCalendar({
         editable: true,
         events: "{{ route('programming') }}", 
         displayEventTime: false,
         editable: true,
         eventRender: function (event, element, view) {
            debugger;
            if (event.allDay === 'true') {
               event.allDay = true;
            } else {
               event.allDay = false;
            }
         },
         selectable: true,
         selectHelper: true,
         select: function (start, end, allDay) {
            debugger;
            var title = prompt('Título del evento:');
            if (title) {
               var start = $.fullCalendar.formatDate(start, "Y-MM-DD");
               var end = $.fullCalendar.formatDate(end, "Y-MM-DD");
               $.ajax({
                  url: "{{ route('programming.ajax') }}", 
                  data: {
                     title: title,
                     start: start,
                     end: end,
                     type: 'add'
                  },
                  type: "POST",
                  success: function (data) {
                     displayMessage("Evento creado exitosamente!");
                     calendar.fullCalendar('renderEvent', {
                        id: data.id,
                        title: title,
                        start: start,
                        end: end,
                        allDay: allDay
                     },true);

                     calendar.fullCalendar('unselect');
                  }
               });
            }
         },
         eventDrop: function (event, delta) {
            var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD");
            var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD");
            $.ajax({
               url: "{{ route('programming.ajax') }}", 
               data: {
                  title: event.title,
                  start: start,
                  end: end,
                  id: event.id,
                  type: 'update'
               },
               type: "POST",
               success: function (response) {
                  displayMessage("Evento actualizado exitosamente!");
               }
            });
         },
         eventClick: function (event) {
            var deleteMsg = confirm("¿Realmente quieres eliminar?");
            if (deleteMsg) {
               $.ajax({
                  type: "POST",
                  url: "{{ route('programming.ajax') }}", 
                  data: {
                     id: event.id,
                     type: 'delete'
                  },
                  success: function (response) {
                     calendar.fullCalendar('removeEvents', event.id);
                     displayMessage("Evento eliminado exitosamente!");
                  }
               });
            }
         }
      });
   });
         
   /*------------------------------------------
   --------------------------------------------
   Toastr Success Code
   --------------------------------------------
   --------------------------------------------*/
   function displayMessage(message) {
      toastr.success(message, 'Event');
   } 
    
</script>
@endsection