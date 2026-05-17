<form id="formCreate" method="POST" action="{{ route('logistics_group.store') }}" class="text-muted">
    @csrf

    <h4 class="h4">Crear Grupo Logístico</h4>
    <div class="form-group">
        <label for="name">Nombre:</label>
        <input name="name" class="form-control" type="text" placeholder="Nombre">
    </div>
</form>