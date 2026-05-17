@extends('template')

@section('content')
    <div class="mt-10 text-sm text-muted">
        <div class="px-3 pt-3 pb-2 d-flex text-white bg-mundoVerdeGreen shadow-md rounded-md mx-6 my-3">
            <h1 class="lead">Reglas del Método de Envío Nº: <small class="lead">{{ $method_id }} -
                    {{ $zonem['title'] }}</small></h1>
            <a href="/shippingzonemethods" class="btn btn-light btn-sm mr-1 btn-size ml-auto">
                Volver al listado <i class="fa fa-arrow-circle-left"></i>
            </a>
        </div>
        <div
            class="mb-3 px-3 sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <div class="p-3 bg-white shadow-md rounded-md">
                <div class="mb-3">
                    <h3 class="lead">Operaciones <small class="text-muted">de creación y edición de reglas de
                            envío</small>.</h3>
                </div>
                <form class="needs-validation" novalidate
                    action="/shippingmethodsrules{{ $operation === 'edit' ? '/' . $rule['method_id'] : '' }}" method="POST">
                    @csrf
                    @if ($operation === 'edit')
                        @method('PUT')
                    @endif
                    <div class="form-row">
                        <div class="form-group col-md-1">
                            <label for="id">Id</label>
                            <input name="id" type="text" value="{{ $rule['id'] ?? '' }}"
                                class="form-control form-control-sm" id="id" placeholder="N: {{ $new_id }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="class_id">Clases</label>
                            <div class="input-group">
                                <select name="class_id" class="form-select" id="class_id" data-placeholder="mistral"
                                    required>
                                    <option></option>
                                    @foreach ($classes as $row)
                                        <option value="{{ $row['id'] }}"
                                            {{ isset($rule['class_id']) ? ($rule['class_id'] == $row['id'] ? 'selected' : '') : '' }}>
                                            {{ $row['class'] }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Seleccione la clase.</div>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="class_id">Condición</label>
                            <div class="input-group">
                                <select name="condition" class="form-select" id="condition" data-placeholder="Precio"
                                    required>
                                    <option></option>
                                    @foreach ($conditions as $row)
                                        <option value="{{ $row['id'] }}"
                                            {{ isset($rule['condition']) ? ($rule['condition'] == $row['id'] ? 'selected' : '') : '' }}>
                                            {{ $row['name'] }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Seleccione la condición</div>
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <label for="rango_min">R. Mínimo</label>
                            <div class="input-group">
                                <input name="rango_min" type="text" value="{{ $rule['rango_min'] ?? '' }}"
                                    size="45" class="form-control form-control-sm text-right" id="rango_min"
                                    placeholder="0.00" required>
                                <div class="invalid-feedback">Introduzca el rango mínimo</div>
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <label for="rango_max">R. Máximo</label>
                            <div class="input-group">
                                <input name="rango_max" type="text" value="{{ $rule['rango_max'] ?? '' }}"
                                    size="45" class="form-control form-control-sm text-right" id="rango_max"
                                    placeholder="0.00" required>
                                <div class="invalid-feedback">Introduzca el rango máximo</div>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="coste">Coste</label>
                            <div class="input-group">
                                <input name="coste" type="text" value="{{ $rule['coste'] ?? '' }}" size="45"
                                    class="form-control form-control-sm text-right" id="coste" placeholder="0.00"
                                    required>
                                <div class="invalid-feedback">Introduzca el costo</div>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="coste_unit">Coste x und. adicional</label>
                            <div class="input-group">
                                <input name="coste_unit" type="text" value="{{ $rule['coste_unit'] ?? '' }}"
                                    size="45" class="form-control form-control-sm text-right" id="coste_unit"
                                    placeholder="0.00" required>
                                <div class="invalid-feedback">Introduzca el costo por unidad adicional.</div>
                            </div>
                        </div>
                    </div>
                    <input name="method_id" type="hidden" value="{{ $method_id }}" class="form-control form-control-sm"
                        id="method_id" readonly>
                    <button type="submit" class="btn btn-outline-success btn-sm btn-size">Guardar <i
                            class='fas fa-save'></i></button>
                </form>
            </div>
        </div>

        <div class="sm:px-6 md:px-8 bg-bgGray py-1 max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
            <div class="p-3 bg-white shadow-md rounded-md d-flex">
                <h3 class="lead">Listado <small class="text-muted">de reglas del envío</small>.</h3>
                <button onclick="importModal()" type="submit"
                    class="btn btn-sm btn-outline-success btn-sm ml-auto btn-size">Importar <i
                        class="fa fa-upload"></i></button>
            </div>
            <table class="table table-sm">
                <thead class="bg-mundoVerdeGreen text-white">
                    <tr>
                        <th scope="col" class="col-1">Id</th>
                        <th scope="col" class="col-2">Clase de envío</th>
                        <th scope="col" class="col-2">Condición</th>
                        <th scope="col" class="col-2 text-center">Rango</th>
                        <th scope="col" class="col-2 text-center">Coste</th>
                        <th scope="col" class="col-2 text-center">Coste por unidad adicional</th>
                        <th scope="col" class="col-1">Operación</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rules as $row)
                        <tr>
                            <td>{{ $row['id'] }}</td>
                            <td>{{ $row['nameClass'] }}</td>
                            <td class="text-center">{{ $row['nameCondition'] }}</td>
                            <td class="text-center">{{ $row['rango_min'] }} - {{ $row['rango_max'] }}</td>
                            <td class="text-center">{{ $row['coste'] }}</td>
                            <td class="text-center">{{ $row['coste_unit'] }}</td>
                            <td>
                                <div class="row m-0">
                                    <div class="col-md-6 p-0">
                                        <form id="formEdit" class="p-0"
                                            action="/shippingmethodsrules/{{ $row['id'] }}-{{ $method_id }}/edit"
                                            method="GET">
                                            <button type="submit" class="btn btn-sm text-success" data-toggle="tooltip"
                                                data-placement="left" title="Editar"><i class='fas fa-edit'></i></button>
                                        </form>
                                    </div>
                                    <div class="col-md-6 p-0">
                                        <form id="formDestroy" class="p-0"
                                            action="/shippingmethodsrules/{{ $row['id'] }}-{{ $method_id }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger" data-toggle="tooltip"
                                                data-placement="left" title="Borrar"><i
                                                    class='fas fa-eraser'></i></button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="importModal" tabindex="-1" data-backdrop="static" role="dialog"
        aria-labelledby="importModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h5 class="modal-title text-white text-bold" id="importModalLabel">Importar reglas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('dropzone.store') }}"
                        class="dropzone overflow-visible p-3 border border-success" id="formDropzone" method="POST"
                        enctype="multipart/form-data" novalidate>
                        <div class="row">
                            <div class="col mb-3">
                                @csrf
                                <input name="method_id" type="hidden" value="{{ $method_id }}"
                                    class="form-control form-control-sm" id="method_id" readonly>
                                <div class="form-group mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="replace_rules" name="replace_rules">
                                        <label class="form-check-label" for="replace_rules">
                                            Reemplazar todas la reglas
                                        </label>
                                        <small id="replaceLegend" class="text-danger ml-2 d-none">
                                            Si se marca, borrará las reglas que había antes.
                                        </small>
                                    </div>
                                </div>
                                <div class="form-group d-flex">
                                    <button class="btn btn-sm btn-outline-success btn-size ml-auto" id="formSubmit"
                                        type="submit">Enviar <i class="fa fa-send"></i></button>
                                </div>
                                <div class="dz-message text-muted opacity-50" data-dz-message>
                                    <span>Arrastra el archivo aquí para procesarlo</span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Mostrar/ocultar leyenda según el checkbox
        $(document).on('change', '#replace_rules', function() {
            if ($(this).is(':checked')) {
                $('#replaceLegend').removeClass('d-none');
            } else {
                $('#replaceLegend').addClass('d-none');
            }
        });
    </script>
    <script>
        Dropzone.autoDiscover = false;

        $('#formDropzone').dropzone({
            url: "{{ route('dropzone.store') }}",
            addRemoveLinks: true,
            autoProcessQueue: false,
            uploadMultiple: false,
            parallelUploads: 1,
            maxFiles: 1,
            acceptedFiles: '.csv',
            timeout: 0,
            init: function() {
                myDropzone = this;
                this.on('addedfile', function(file) {
                    $('.dropzone-drag-area').removeClass('is-invalid').next('.invalid-feedback').hide();
                });
            },
            success: function(file, response) {
                $('#formDropzone').fadeOut(600);
                setTimeout(function() {
                    $('#successMessage').removeClass('d-none');
                }, 600);
            }
        });

        $('#formSubmit').on('click', function(event) {
            event.preventDefault();

            var $this = $(this);
            $this.children('.spinner-border').removeClass('d-none');

            if ($('#formDropzone')[0].checkValidity() === false) {
                event.stopPropagation();

                $('#formDropzone').addClass('was-validated');
                $this.children('.spinner-border').addClass('d-none');
                if (!myDropzone.getQueuedFiles().length > 0) {
                    $('.dropzone-drag-area').addClass('is-invalid').next('.invalid-feedback').show();
                }
            } else {
                myDropzone.processQueue();
                setInterval(() => {
                    location.reload();  
                }, 2000);
            }
        });
    </script>
    </div>
    </div>
    </div>

    <script type="text/javascript">
        Dropzone.autoDiscover = false;

        function importModal() {
            $('form#bookUpload').trigger("reset");
            $('#importModal').modal('toggle');
        }

        function fileValidation() {
            var fileInput = document.getElementById('book_file_csv');
            var filePath = fileInput.value;
            var allowedExtensions = /(.csv)$/i;
            if (!allowedExtensions.exec(filePath)) {
                alert('Cargue el archivo que tenga extensiones .csv únicamente.');
                fileInput.value = '';
                return false;
            }
        }

        $('#class_id').select2({
            theme: "bootstrap-5",
            containerCssClass: "select2--small",
            dropdownCssClass: "select2--small",
        });

        $('#condition').select2({
            theme: "bootstrap-5",
            containerCssClass: "select2--small",
            dropdownCssClass: "select2--small",
        });

        // $('#formDestroy').on('submit', function (e){
        //    debugger;

        //    $.confirm({
        //       title: 'CRM Mundoenverde',
        //       content: 'Desea eliminar el registro?',
        //       type: 'green',
        //       buttons: {
        //          cancel: function(){
        //             e.preventDefault();
        //          },
        //          ok: {
        //             text: "ok!",
        //             btnClass: 'btn-primary',
        //             keys: ['enter'],
        //             action: function(){
        //                debugger;
        //                //$('#formDestroy'+id).submit();
        //             }
        //          }
        //       }
        //    });
        // });
    </script>
@endsection
