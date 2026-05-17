<form id="formEditMenu" method="POST" action="{{ route('pages/update-menu') }}">
    @csrf
    <input value="{{ $row->id }}" name="id" type="hidden">
    <input value="{{ $row->readonly }}" name="readonly" type="hidden">

    <div class="form-group row px-3">
        <label for="published" class="text-left col-mb">Publicado</label>
        <div class="col-md-9">
            <div class="w-full">
                <label class="switch">
                    <input {{ $row->publish ? 'checked' : '' }} class="form-check-input" type="checkbox" name="publish" id="publish">
                    <span class="slider round"></span>
                </label>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label for="type">Tipo:</label>
        <select name="type" class="form-control h4" id="type">
            @if (trim($row->type)==='header')
                <option value="header">Header</option>
            @else
                <option value="footer">Footer</option>
            @endif
        </select>
    </div>
    <div class="form-group">
        <label for="name">Título:</label>
        <input value="{{ $row->name }}" name="name" id="name" class="form-control" type="text" placeholder="Nombre">
    </div>
    <div class="form-group">
        <label for="order">Orden:</label>
        <input value="{{ $row->order }}" name="order" id="order" class="form-control" type="text" placeholder="Orden">
    </div>
    <div class="form-group">
        <label for="url">Url:</label>
        <input value="{{$row->url ?? ''}}" name="url" id="url" class="form-control" type="text" placeholder="Url">
    </div>
    @if (trim($row->type)==='footer')
        <div class="form-group">
            <label for="group">Grupo:</label>
            <select name="group" class="form-control" id="group">
                <option>Seleccione ...</option>
                <option {{ trim($row->group)==='mycount' ? 'selected' : '' }} value="mycount">Mi cuenta</option>
                <option {{ trim($row->group)==='contact' ? 'selected' : '' }} value="contact">Contactame</option>
                <option {{ trim($row->group)==='others' ? 'selected' : '' }} value="others">Otros</option>
            </select>
        </div>
    @endif
</form>