<div class="modal fade" id="notifyClientModal" tabindex="-1" role="dialog" data-backdrop="static"
    aria-labelledby="notifyClientModalLabel" aria-labelledby="notifyClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg text-muted text-sm" role="document">
        <div class="modal-content pr-0">
            <form id="formNotifyClient" method="POST" action="{{ route('send_notify_client') }}"
                class="needs-validation" novalidate>
                <div class="modal-header bg-warning lead py-2">
                    <h5 class="modal-title" id="notifyClientModalLabel">Enviar notificación al cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body text-muted mb-0">
                    <div class="form-group form-group-sm row mb-2">
                        <label for="affair" class=" col-sm-2 col-form-label">Tipo: </label>
                        <div class=" col-sm-6">
                            <select name="type_notify_id" id="type_notify_id" onchange="get_notifys_types()"
                                class="form-control form-control-sm" required>
                                <option>Seleccione</option>
                                @foreach ($notifys_types as $row)
                                    <option value="{{ $row->id }}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                            <div class="valid-feedback">Bien!</div>
                            <div class="invalid-feedback">Seleccione el tipo de notificación.</div>
                        </div>
                    </div>
                    <div class="form-group form-group-sm row mb-2">
                        <div class=" col-sm-12">
                            <hr>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="sender" class=" col-sm-2 col-form-label">Remitente: </label>
                        <div class=" col-sm-10">
                            <input id="sender" name="sender" type="text" readonly
                                class="form-control form-control-sm" value="ventasproductos3i@gmail.com" required>
                            <div class="valid-feedback">Bien!</div>
                            <div class="invalid-feedback">Introduzca el correo remitente.</div>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="for" class=" col-sm-2 col-form-label">Para: </label>
                        <div class=" col-sm-10">
                            <input id="for" name="for" type="text" class="form-control form-control-sm"
                                value="{{ $customer->billing_email }}" required>
                            <div class="valid-feedback">Bien!</div>
                            <div class="invalid-feedback">Introduzca el destinatario.</div>
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="with_copy" class=" col-sm-2 col-form-label">CC: </label>
                        <div class=" col-sm-10">
                            <input id="with_copy" name="with_copy" type="text" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="affair" class=" col-sm-2 col-form-label">Asunto: </label>
                        <div class="col-sm-10">
                            <input id="affair" name="affair" type="text" class="form-control form-control-sm"
                                required>
                            <div class="valid-feedback">Bien!</div>
                            <div class="invalid-feedback">Introduzca el asunto.</div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-sm-12" style="max-height: 600px!important; height: 350px!important;">
                            <iframe id="iframe_editor" class="w-100 h-100" src="{{ env('APP_URL') }}/jodit?height=330"
                                title="Jodit"></iframe>
                            <textarea name="body" id="body" class="form-control hidden" cols="30" rows="20" required></textarea>
                            <div class="valid-feedback">Bien!</div>
                            <div class="invalid-feedback">Introduzca el mensaje de correo a enviar.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex">
                    @csrf
                    <input name="order_id" type="hidden" class="form-control" value="{{ $order->id }}" required>
                    <button type="button" class="activar btn btn-sm btn-secondary btn-size" data-dismiss="modal">Cerrar
                        <i class="fa fa-arrow-circle-left"></i></button>
                    <button id="guardar" type="button"
                        class="activar btn btn-sm btn-outline-warning mr-auto btn-size" disabled>Enviar <i
                            class="fa fa-send"></i></button>
                </div>
            </form>
            <script>
                let body;

                $('.activar').attr("disabled", "disabled");

                $('#guardar').on('click', function() {
                    let body = $('#iframe_editor').contents().find('.editor').val();
                    $('#body').html(body);

                    $("#formNotifyClient").trigger("submit");
                });

                function get_notifys_types() {
                    var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
                    var _token = document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content");
                    var id = $("#type_notify_id option:selected").val();
                    $('.activar').removeAttr("disabled");
                    $.ajax({
                        type: 'GET',
                        url: '/get_notifys_types/' + id,
                        headers: {
                            "X-CSRF-TOKEN": _token,
                        },
                        data: {
                            _token: _token
                        },
                        beforeSend: function() {
                            loadingModal.show();
                        },
                        success: function(data) {
                            // body.setData(data.body);
                            $('#affair').val(data.name);

                        },
                        complete: function() {
                            loadingModal.hide();
                        },
                        error: function(xhr, status) {
                            console.log(xhr + ' ' + status);
                        }
                    });
                }
            </script>
        </div>
    </div>
</div>
