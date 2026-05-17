<form id="formEdit" method="POST" action="{{route('logistics_group.update', $row->id)}}" class="text-muted">
    @csrf

    <h4 class="h4">Editar Grupo Logístico</h4>
    <div class="form-group">
        <label for="name">Nombre:</label>
        <input value="{{$row->name}}" name="name" class="form-control" type="text" placeholder="Nombre">
    </div>
    <input value="{{$row->id}}" name="id" class="form-control" type="hidden">
</form>