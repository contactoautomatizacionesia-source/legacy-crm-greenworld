<form id="formAddMenu" method="POST" action="{{ route('pages/store-menu') }}">
    @csrf

    <div class="form-group row px-3">
        <label for="published" class="text-left col-mb">Publicado</label>
        <div class="col-md-9">
            <div class="w-full">
                <label class="switch">
                    <input class="form-check-input" type="checkbox" name="publish" id="publish">
                    <span class="slider round"></span>
                </label>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label for="type">Tipo:</label>
        <select name="type" class="form-control h4" id="type">
            @if ($type === 'header')
                <option value="header">Header</option>
            @else
                <option value="footer">Footer</option>
            @endif
        </select>
    </div>
    <div class="form-group">
        <label for="name">Título:</label>
        <input name="name" id="name" class="form-control" type="text" placeholder="Nombre">
    </div>
    <div class="form-group">
        <label for="order">Orden:</label>
        <input name="order" id="order" class="form-control" type="text" placeholder="Orden">
    </div>
    <div class="form-group">
        <label for="url">Url:</label>
        <input value="{{$url ?? ''}}" name="url" id="url" class="form-control" type="text" placeholder="Url">
    </div>
    @if ($type==='footer')
        <div class="form-group">
            <label for="group">Grupo:</label>
            <select name="group" class="form-control" id="group">
                <option>Seleccione ...</option>
                <option value="mycount">Mi cuenta</option>
                <option value="contact">Contactame</option>
                <option value="others">Otros</option>
            </select>
        </div>
    @endif
</form>