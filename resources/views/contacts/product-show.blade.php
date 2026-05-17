<div class="container text-muted">
    <div class="row">
        <div class="col-12 mb-4">
            <h3 class="lead">
                <strong>Detalles del Producto.</strong>
            </h3>
        </div>
        <div class="col-6">
            <label>IMAGEN:</label>
            <figure class="figure">
                <img src="{{$data['product_image'] ?? ''}}" class="figure-img img-fluid rounded" alt="Imagen">
            </figure>            
        </div>
        <div class="col-6">
            <label for="product_name">TIPO:</label>
            <p class="lead">{{ strtoupper($data['product_type']) ?? '' }}</p>
            <label class="mt-4" for="product_name">SKU:</label>
            <p class="lead">{{$data['product_sku'] ?? ''}}</p>
            <label class="mt-4" for="product_name">NOMBRE:</label>
            <p class="lead">{{$data['product_name'] ?? ''}}</p>
            @if (isset($data['variation_name']))
                <label class="mt-4" for="variation_name">VARIACIÓN:</label>
                <p class="lead">{{$data['variation_name'] ?? ''}}</p>
            @endif
        </div>
    </div>
</div>
