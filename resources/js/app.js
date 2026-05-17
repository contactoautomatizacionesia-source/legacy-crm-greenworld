import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

$(function () {
   $('[data-toggle="tooltip"]').tooltip()
});
