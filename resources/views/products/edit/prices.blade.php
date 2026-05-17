<div class="mt-3 mb-4">
   <h5 class="lead">Precios y Costos</h5>
</div>
<input type="hidden" id="problem_prices" name="problem_prices">

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>España</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="cost_price_prod">Precio Coste</label>
      <input value="{{ old('cost_price', $product->inventory->precio_de_costo) }}" name="cost_price" type="text" class="form-control" id="cost_price_prod">
   </div>
   <div class="col-2">
      <label for="precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="precio_de_costo_oferta" id="precio_de_costo_oferta_prod" class="form-control" 
         value="{{old('precio_de_costo_oferta', $product->inventory->precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="regular_price_prod">Precio</label>
      <input type="text" wire:model="regular_price" name="regular_price" id="regular_price_prod" class="regularPriceInput inputPrices form-control" 
         value="{{ old('sale_price', $product->inventory->regular_price) }}">
   </div>
   <div class="col-2">
      <label for="sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="sale_price" name="sale_price" id="sale_price_prod" class="inputPrices form-control" value="{{ old('sale_price', $product->inventory->sale_price) }}">
   </div>
   <div class="col-2">
      <label for="gestion_cost_prod">Gastos Gestión</label>
      <input type="text" name="gestion_cost" id="gestion_cost_prod" class="form-control" value="{{old('gestion_cost', $product->inventory->gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="transport_price_prod">Precio Transporte</label>
      <input type="text" name="transport_price" id="transport_price_prod" class="form-control" value="{{old('transport_price', $product->inventory->precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Francia</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_francia_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_francia_precio_de_costo', $product->inventory->_francia_precio_de_costo) }}" name="_francia_precio_de_costo" type="text" class="form-control" id="_francia_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="_francia_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_francia_precio_de_costo_oferta" id="_francia_precio_de_costo_oferta_prod" class="form-control" value="{{old('_francia_precio_de_costo_oferta', $product->inventory->_francia_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_francia_regular_price_prod">Precio</label>
      <input type="text" wire:model="_francia_regular_price" name="_francia_regular_price" id="_francia_regular_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_francia_regular_price', $product->inventory->_francia_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_francia_sale_price">Precio Oferta</label>
      <input type="text" wire:model="_francia_sale_price" name="_francia_sale_price" id="_francia_sale_price_prod" class="inputPrices internationalPrices border form-control"
         value="{{ old('_francia_sale_price', $product->inventory->_francia_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_francia_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_francia_gastos_de_gestion" id="_francia_gastos_de_gestion_prod" class="form-control" value="{{old('_francia_gastos_de_gestion', $product->inventory->_francia_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_francia_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_francia_precio_de_transporte" id="_francia_precio_de_transporte_prod" class="form-control" value="{{old('_francia_precio_de_transporte', $product->inventory->_francia_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Portugal</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_portugal_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_portugal_precio_de_costo', $product->inventory->_portugal_precio_de_costo) }}" name="_portugal_precio_de_costo" type="text" class="form-control" id="_portugal_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="_portugal_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_portugal_precio_de_costo_oferta" id="_portugal_precio_de_costo_oferta_prod" class="form-control" value="{{old('_portugal_precio_de_costo_oferta', $product->inventory->_portugal_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_portugal_regular_price_prod">Precio</label>
      <input type="text" wire:model="_portugal_regular_price" name="_portugal_regular_price" id="_portugal_regular_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_portugal_regular_price', $product->inventory->_portugal_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_portugal_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_portugal_sale_price" name="_portugal_sale_price" id="_portugal_sale_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_portugal_sale_price', $product->inventory->_portugal_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_portugal_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_portugal_gastos_de_gestion" id="_portugal_gastos_de_gestion_prod" class="form-control" value="{{old('_portugal_gastos_de_gestion', $product->inventory->_portugal_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_portugal_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_portugal_precio_de_transporte" id="_portugal_precio_de_transporte_prod" class="form-control" value="{{old('_portugal_precio_de_transporte', $product->inventory->_portugal_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Belgica</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_belgica_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_belgica_precio_de_costo', $product->inventory->_belgica_precio_de_costo) }}" name="_belgica_precio_de_costo" type="text" class="form-control" id="_belgica_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="_belgica_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_belgica_precio_de_costo_oferta" id="_belgica_precio_de_costo_oferta_prod" class="form-control" value="{{old('_belgica_precio_de_costo_oferta', $product->inventory->_belgica_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_belgica_regular_price_prod">Precio</label>
      <input type="text" wire:model="_belgica_regular_price" name="_belgica_regular_price" id="_belgica_regular_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_belgica_regular_price', $product->inventory->_belgica_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_belgica_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_belgica_sale_price" name="_belgica_sale_price" id="_belgica_sale_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_belgica_sale_price', $product->inventory->_belgica_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_belgica_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_belgica_gastos_de_gestion" id="_belgica_gastos_de_gestion_prod" class="form-control" value="{{old('_belgica_gastos_de_gestion', $product->inventory->_belgica_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_belgica_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_belgica_precio_de_transporte" id="_belgica_precio_de_transporte_prod" class="form-control" value="{{old('_belgica_precio_de_transporte', $product->inventory->_belgica_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Dinamarca</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_dinamarca_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_dinamarca_precio_de_costo', $product->inventory->_dinamarca_precio_de_costo) }}" name="_dinamarca_precio_de_costo" type="text" class="form-control" id="_dinamarca_precio_de_costo">
   </div>
   <div class="col-2">
      <label for="_dinamarca_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_dinamarca_precio_de_costo_oferta" id="_dinamarca_precio_de_costo_oferta_prod" class="form-control" value="{{old('_dinamarca_precio_de_costo_oferta', $product->inventory->_dinamarca_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_dinamarca_regular_price_prod">Precio</label>
      <input type="text" wire:model="_dinamarca_regular_price" name="_dinamarca_regular_price" id="_dinamarca_regular_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_dinamarca_regular_price', $product->inventory->_dinamarca_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_dinamarca_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_dinamarca_sale_price" name="_dinamarca_sale_price" id="_dinamarca_sale_price_prod" class="inputPrices internationalPrices form-control"
         value="{{ old('_dinamarca_sale_price', $product->inventory->_dinamarca_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_dinamarca_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_dinamarca_gastos_de_gestion" id="_dinamarca_gastos_de_gestion_prod" class="form-control" value="{{old('_dinamarca_gastos_de_gestion', $product->inventory->_dinamarca_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_dinamarca_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_dinamarca_precio_de_transporte" id="_dinamarca_precio_de_transporte_prod" class="form-control" value="{{old('_dinamarca_precio_de_transporte', $product->inventory->_dinamarca_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Irlanda</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_irlanda_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_irlanda_precio_de_costo', $product->inventory->_irlanda_precio_de_costo) }}" name="_irlanda_precio_de_costo" type="text" class="form-control" id="_irlanda_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="_irlanda_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_irlanda_precio_de_costo_oferta" id="_irlanda_precio_de_costo_oferta_prod" class="form-control" value="{{old('_irlanda_precio_de_costo_oferta', $product->inventory->_irlanda_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_irlanda_regular_price_prod">Precio</label>
      <input type="text" wire:model="_irlanda_regular_price" name="_irlanda_regular_price" id="_irlanda_regular_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_irlanda_regular_price', $product->inventory->_irlanda_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_irlanda_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_irlanda_sale_price" name="_irlanda_sale_price" id="_irlanda_sale_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_irlanda_sale_price', $product->inventory->_irlanda_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_irlanda_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_irlanda_gastos_de_gestion" id="_irlanda_gastos_de_gestion_prod" class="form-control" value="{{old('_irlanda_gastos_de_gestion', $product->inventory->_irlanda_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_irlanda_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_irlanda_precio_de_transporte" id="_irlanda_precio_de_transporte_prod" class="form-control" value="{{old('_irlanda_precio_de_transporte', $product->inventory->_irlanda_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Alemania</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_alemania_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_alemania_precio_de_costo', $product->inventory->_alemania_precio_de_costo) }}" name="_alemania_precio_de_costo" type="text" class="form-control" id="_alemania_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_alemania_precio_de_costo_oferta" id="_alemania_precio_de_costo_oferta_prod" class="form-control" value="{{old('_alemania_precio_de_costo_oferta', $product->inventory->_alemania_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_alemania_regular_price_prod">Precio</label>
      <input type="text" wire:model="_alemania_regular_price" name="_alemania_regular_price" id="_alemania_regular_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_alemania_regular_price', $product->inventory->_alemania_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_alemania_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_irlanda_sale_price" name="_alemania_sale_price" id="_alemania_sale_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_alemania_sale_price', $product->inventory->_alemania_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_alemania_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_alemania_gastos_de_gestion" id="_alemania_gastos_de_gestion_prod" class="form-control" value="{{old('_alemania_gastos_de_gestion', $product->inventory->_alemania_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_alemania_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_alemania_precio_de_transporte" id="_alemania_precio_de_transporte_prod" class="form-control" value="{{old('_alemania_precio_de_transporte', $product->inventory->_alemania_precio_de_transporte)}}">
   </div>
</div>

<div class="row mb-3">
   <div class="col-sm-12 mb-2">
      <small class="form-text text-muted"><strong>Italia</strong></small>
      <hr>
   </div>
   <div class="col-2">
      <label for="_italia_precio_de_costo_prod">Precio Coste</label>
      <input value="{{ old('_italia_precio_de_costo', $product->inventory->_italia_precio_de_costo) }}" name="_italia_precio_de_costo" type="text" class="form-control" id="_italia_precio_de_costo_prod">
   </div>
   <div class="col-2">
      <label for="_italia_precio_de_costo_oferta_prod">Precio Coste Oferta</label>
      <input type="text" name="_italia_precio_de_costo_oferta" id="_italia_precio_de_costo_oferta_prod" class="form-control" value="{{old('_italia_precio_de_costo_oferta', $product->inventory->_italia_precio_de_costo_oferta)}}">
   </div>
   <div class="col-2">
      <label for="_italia_regular_price_prod">Precio</label>
      <input type="text" wire:model="_italia_regular_price" name="_italia_regular_price" id="_italia_regular_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_italia_regular_price', $product->inventory->_italia_regular_price) }}">
   </div>
   <div class="col-2">
      <label for="_italia_sale_price_prod">Precio Oferta</label>
      <input type="text" wire:model="_italia_sale_price" name="_italia_sale_price" id="_italia_sale_price_prod" class="inputPrices internationalPrices form-control" 
         value="{{ old('_italia_sale_price', $product->inventory->_italia_sale_price) }}">
   </div>
   <div class="col-2">
      <label for="_italia_gastos_de_gestion_prod">Gastos Gestión</label>
      <input type="text" name="_italia_gastos_de_gestion" id="_italia_gastos_de_gestion_prod" class="form-control" value="{{old('_italia_gastos_de_gestion', $product->inventory->_italia_gastos_de_gestion)}}">
   </div>
   <div class="col-2">
      <label for="_italia_precio_de_transporte_prod">Precio Transporte</label>
      <input type="text" name="_italia_precio_de_transporte" id="_italia_precio_de_transporte_prod" class="form-control" value="{{old('_italia_precio_de_transporte', $product->inventory->_italia_precio_de_transporte)}}">
   </div>
</div>

<script>
   let costePrecio = document.querySelector("#cost_price_prod");
   let ventaPrecio = document.querySelector("#regular_price_prod");
   let ofertaPrecio = document.querySelector("#sale_price_prod");

   let franciaPrecio = document.querySelector("#_francia_regular_price_prod");
   let franciaPrecioOferta = document.querySelector("#_francia_sale_price_prod");

   let portugalPrecio = document.querySelector("#_portugal_regular_price_prod");
   let portugalPrecioOferta = document.querySelector("#_portugal_sale_price_prod");

   let belgicaPrecio = document.querySelector("#_belgica_regular_price_prod");
   let belgicaPrecioOferta = document.querySelector("#_belgica_sale_price_prod");

   let dinamarcaPrecio = document.querySelector("#_dinamarca_regular_price_prod");
   let dinamarcaPrecioOferta = document.querySelector("#_dinamarca_sale_price_prod");

   let irlandaPrecio = document.querySelector("#_irlanda_regular_price_prod");
   let irlandaPrecioOferta = document.querySelector("#_irlanda_sale_price_prod");

   let problemPrices = document.querySelector("#problem_prices");
   let internationalPrices = document.querySelectorAll(".internationalPrices");
   let inputs = document.querySelectorAll(".inputPrices");

   problemPrices.value = false;

   document.addEventListener('DOMContentLoaded', () => {
      costePrecio.value = costePrecio.value;
      ventaPrecio.value = ventaPrecio.value;
      ofertaPrecio.value = ofertaPrecio.value;

      franciaPrecio.value = franciaPrecio.value;
      franciaPrecioOferta.value = franciaPrecioOferta.value;

      portugalPrecio.value = portugalPrecio.value;
      portugalPrecioOferta.value = portugalPrecioOferta.value;

      belgicaPrecio.value = belgicaPrecio.value;
      belgicaPrecioOferta.value = belgicaPrecioOferta.value;

      dinamarcaPrecio.value = dinamarcaPrecio.value;
      dinamarcaPrecioOferta.value = dinamarcaPrecioOferta.value;
      
      irlandaPrecio.value = irlandaPrecio.value;
      irlandaPrecioOferta.value = irlandaPrecioOferta.value;

      if (parseFloat(costePrecio.value.replace(',', '.')) > parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(ofertaPrecio.value.replace(',', '.')) > parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(franciaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(franciaPrecioOferta.value.replace(',', '.')) > parseFloat(franciaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(portugalPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(portugalPrecioOferta.value.replace(',', '.')) > parseFloat(portugalPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(belgicaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(belgicaPrecioOferta.value.replace(',', '.')) > parseFloat(belgicaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(dinamarcaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(dinamarcaPrecioOferta.value.replace(',', '.')) > parseFloat(dinamarcaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(irlandaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else if (parseFloat(irlandaPrecioOferta.value.replace(',', '.')) > parseFloat(irlandaPrecio.value.replace(',', '.'))) {
         problemPrices.value = 1;
      } else {
         problemPrices.value = 0;
      }
   })

   inputs.forEach((input) => {
      input.addEventListener("input", () => {
         costePrecio.value = costePrecio.value;
         ventaPrecio.value = ventaPrecio.value;
         ofertaPrecio.value = ofertaPrecio.value;

         franciaPrecio.value = franciaPrecio.value;
         franciaPrecioOferta.value = franciaPrecioOferta.value;

         portugalPrecio.value = portugalPrecio.value;
         portugalPrecioOferta.value = portugalPrecioOferta.value;

         belgicaPrecio.value = belgicaPrecio.value;
         belgicaPrecioOferta.value = belgicaPrecioOferta.value;

         dinamarcaPrecio.value = dinamarcaPrecio.value;
         dinamarcaPrecioOferta.value = dinamarcaPrecioOferta.value;

         irlandaPrecio.value = irlandaPrecio.value;
         irlandaPrecioOferta.value = irlandaPrecioOferta.value;

         let margen = (parseFloat(ventaPrecio.value.replace(',', '.')) - parseFloat(costePrecio.value.replace(',', '.'))) / parseFloat(ventaPrecio.value.replace(',', '.'));
         if (parseFloat(costePrecio.value.replace(',', '.')) > parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(ofertaPrecio.value.replace(',', '.')) > parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(franciaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(franciaPrecioOferta.value.replace(',', '.')) > parseFloat(franciaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(portugalPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(portugalPrecioOferta.value.replace(',', '.')) > parseFloat(portugalPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(belgicaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(belgicaPrecioOferta.value.replace(',', '.')) > parseFloat(belgicaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(dinamarcaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(dinamarcaPrecioOferta.value.replace(',', '.')) > parseFloat(dinamarcaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(irlandaPrecio.value.replace(',', '.')) < parseFloat(ventaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else if (parseFloat(irlandaPrecioOferta.value.replace(',', '.')) > parseFloat(irlandaPrecio.value.replace(',', '.'))) {
            problemPrices.value = 1;
         } else {
            problemPrices.value = 0;
         }
      })
   })
</script>
