@extends('template')
@section('content')
    <div class="row mt-6 mx-3 text-sm text-muted pr-3">
        <div class="col-sm-12 pt-3 pb-2 d-flex bg-success shadow rounded my-3 ml-3 mr-12">
            <h1 class="lead text-white">Importación de Productos</h1>
            <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i
                    class="fa fa-arrow-circle-left"></i></a>
        </div>
        <div class="col-sm-12 pt-3 pb-2 bg-white shadow rounded mb-3 ml-3 mr-12 row">
            <div class="col-6">
                <h1 class="lead mb-2 border-bottom pb-2">Manejo de inventario:</h1>
                <p>1 = Gestión por defecto de la empresa</p>
                <p>2 = No usar gestión de stock</p>
                <p>3 = No vender si no hay stock (Propio o del proveedor)</p>
                <p>4 = No vender si no hay stock (Propio)</p>
                <p>5 = El pedido se puede atrasar</p>
            </div>
            <div class="col-6">
                <h1 class="lead mb-2 border-bottom pb-2">Mínimo columnas para la creación:</h1>
                <p>- SKU, SKU Padre y la Referencia</p>
                <p>- Tipo, Nombre producto</p>
                <p>- Marca y proveedor (Creados previamente)</p>
                <h1 class="lead mt-2 mb-2 border-bottom pb-2">Mínimo columnas para la actualización:</h1>
                <p>- SKU, tipo</p>
            </div>
        </div>
        <div class="col-sm-12 bg-white rounded shadow mb-3 ml-3 p-0">
            <form id="formImport" action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mx-3 p-0">
                    <div class="col-sm-4 p-0">
                        <div class="px-3 py-2 border-b border-gray-200">
                            <h1 class="text-lg">Subir Fichero</h1>
                        </div>
                        <div
                            class="fileUploadContainer flex items-center justify-center max-w-lg mx-auto w-full sm:items-start sm:pt-5 pb-3">
                            <label for="cover-photo"
                                class="block text-sm font-medium text-gray-700 sm:mt-px sm:pt-2"></label>
                            <div class="mt-1 sm:col-span-2 sm:mt-0 w-full">
                                <div
                                    class="previewContainer relative flex max-w-lg mx-auto justify-center rounded-md border-2 border-dashed border-gray-300 p-3">
                                    <div class="space-y-1 text-center">
                                        <svg class="topIcon mx-auto h-12 w-12 text-gray-400" stroke="currentColor"
                                            fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 !mt-0">
                                            <div class="form-input relative" style="display: none;">
                                                <div class="previewTopContainer rounded-md">
                                                    <div>
                                                        <span style="font-size: 16px;"
                                                            class="previewFileName font-medium text-white"></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <label for="fileImport"
                                                class="fileImport relative cursor-pointer rounded-md bg-white font-medium text-indigo-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-offset-2 hover:text-indigo-500">
                                                <span>Upload a file</span>
                                                <input id="fileImport" name="fileImport" type="file" class="sr-only"
                                                    accept=".csv" onchange="showPreview(event);">
                                            </label>
                                            <p class="drag-and-drop-message pl-1">or drag and drop</p>
                                        </div>
                                        <p class="metaInfo text-sm text-gray-500">csv, .xls o .xlsx</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="display: none;"
                            class="invalidFormatMessage text-sm text-red-500 text-center font-medium pb-8">
                            <span>El formato de archivo es invalido, por favor seleccione un archivo .csv</span>
                        </div>
                        <div style="display: none;" class="fileDataContainer pb-4 bg-white rounded-b-md">
                            <div class="flex items-center justify-between max-w-lg mx-auto bg-gray-100 p-6 rounded-md">
                                <div class="flex items-center gap-4">
                                    <div>
                                        <img style="max-width: 28px;" src="{{ config('app.url') }}/images/account.png"
                                            alt="">
                                    </div>
                                    <div>
                                        <p class="displayFileName leading-none text-md text-gray-600 font-medium"></p>
                                        <span class="displayFileSize leading-none text-sm text-gray-600"></span>
                                    </div>
                                </div>
                                <div
                                    class="removeFile w-8 h-8 rounded-md text-md cursor-pointer p-1 flex items-center justify-center border border-red-600 box-border bg-red-600 text-white">
                                    <i class="fas fa-trash-alt"></i>
                                </div>
                            </div>
                        </div>
                        <div class="pt-3 mb-3">
                            <p class="text-md mb-3">Puedes utilizar ficheros en formato .csv o excel (.xls o .xlsx),
                                siguiendo la estructura especificada en la 'Hoja de cálculo de ejemplo'.</p>
                            <a href="{{ route('example-simple') }}" class="btn btn-sm btn-light w-100">Descargar Template
                                Simple <i class="fa-solid fa-file-export"></i></a>
                        </div>
                        <div class="px-0 mb-3">
                            <a id="btn-undo" type="button" href="/imports/products"
                                class="btn btn-sm btn-secondary w-100 mb-2">Resetear <i class='fas fa-undo'></i></a>
                            <button id="btn-upload" type="button" class="btn btn-sm btn-outline-success w-100">Subir <i
                                    class="fas fa-cloud-upload-alt"></i></button>
                            <button id="btn-process" type="submit"
                                class="btn btn-sm btn-outline-success w-100 hidden">Procesar Importación <i
                                    class="fa fa-gear ml-2"></i></button>
                        </div>
                    </div>
                    <div class="col-sm-8 pl-3 pr-0">
                        <div class="px-3 py-2 border-b border-gray-200">
                            <h1 class="text-lg">Valores del select son las columnas del EXCEL a importar.</h1>
                        </div>
                        <div id="div-dataimport" class="px-4 py-3 sm:p-0"></div>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-sm-12 ml-3 p-3 bg-white shadow rounded mb-3">
            <h3 class="mb-3 lead text-danger">
                <i class="fa fa-info-circle"></i> Errores:
                <small class="text-muted">Para ubicar errores filtrar por la palabara "incompleto"</small>
            </h3>
            <table id="tableProductImports" class="table display nowrap w-100">
                <thead class="bg-success text-white">
                    <tr>
                        <th class="col-1">Proceso</th>
                        <th class="col-3 text-left">Usuario</th>
                        <th class="col-3 text-center">Estatus</th>
                        <th class="col-2 text-center">Porcentaje</th>
                        <th class="col-1 text-left">Informe</th>
                        <th class="col-1 text-center">Fecha</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div id="reportImportModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title lead">Informe de Importación <span class="id"></span></h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="col-sm-12 p-3">
                        <table id="tableReport" class="table display nowrap w-100">
                            <thead class="bg-success text-white">
                                <tr>
                                    <th class="col-2 text-left">SKU</th>
                                    <th class="col-3 text-center">Producto</th>
                                    <th class="col-1 text-center">Categoria</th>
                                    <th class="col-1 text-center">Proveedor<br>Marca</th>
                                    <th class="col-1 text-center">Estatus<br>Reporte</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-size" data-dismiss="modal">Aceptar
                        <i class="fa fa-hand-peace-o"></i></button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .fileContainer {
            display: flex;
            justify-content: space-between;
        }

        .inputFileContainer {
            display: grid;
            align-items: center;
            grid-template-columns: 1fr 2fr 40px;
        }
    </style>
    <script>
        new DataTable('#tableProductImports', {
            ajax: {
                type: 'GET',
                url: '/import/json'
            },
            columns: [{
                className: 'text-center',
                data: 'id'
            }, {
                data: 'user_name'
            }, {
                className: 'text-center',
                data: 'status',
                render: function(data) {
                    if (data === 1)
                        var html =
                            '<span class="px-6 py-0 rounded-xl bg-success text-sm text-white">Completado</span>';
                    else var html =
                        '<span class="px-6 py-0 rounded-xl bg-danger text-sm text-white">Informe de errores</span>';

                    return html;
                }
            }, {
                className: 'text-center',
                data: 'percentage',
                render: function(data, type, row) {
                    var html = '';
                    html += '<div class="progress">';
                    if (row.status === 1)
                        html +=
                        '<div class="progress-bar bg-success" role="progressbar" style="width: ' +
                        data + '%" aria-valuenow="' + data + '" aria-valuemin="0" aria-valuemax="' +
                        data + '">' + data + '%</div>';
                    else html +=
                        '<div class="progress-bar bg-danger" role="progressbar" style="width: ' + data +
                        '%" aria-valuenow="' + data + '" aria-valuemin="0" aria-valuemax="' + data +
                        '">' + data + '%</div>';
                    html += '</div>';

                    return html;
                }
            }, {
                className: 'text-center',
                data: 'status',
                render: function(data, type, row) {
                    if (data === 1)
                        var html = '<a href="javascript:void(0)" onclick="report_import(' + row.id +
                            ')"><i class="fa fa-eye text-success"></i></a>';
                    else var html = '<a href="javascript:void(0)" onclick="report_import(' + row.id +
                        ')"><i class="fa fa-eye text-danger"></i></a>';

                    return html;
                }
            }, {
                className: 'text-center',
                data: 'created_at',
                render: function(data) {
                    const htmlDate = new Date(data);

                    return htmlDate.toLocaleDateString('es-ES');
                }
            }],
            responsive: true,
            order: [
                [0, 'desc']
            ]
        });

        function showPreview(event) {
            if (event.target.files.length > 0) {
                let sizeKB = event.target.files[0].size / 1024;
                document.querySelector(".fileDataContainer").style.display = 'block';
                document.querySelector(".displayFileName").innerHTML = event.target.files[0].name;
                document.querySelector(".displayFileSize").innerHTML = sizeKB.toFixed(1) + 'KB';
                console.log(event.target.files[0].type)
            }
        }

        document.querySelector(".removeFile").addEventListener("click", () => {
            document.querySelector(".fileDataContainer").style.display = 'none';
            document.querySelector("#fileImport").value = '';
        })

        function readfiles(files) {
            for (var i = 0; i < files.length; i++) {
                if (files[i].type !== 'text/csv') {
                    document.querySelector(".invalidFormatMessage").style.display = 'block';
                } else {
                    document.querySelector(".invalidFormatMessage").style.display = 'none';
                    let sizeFileKB = files[i].size / 1024;
                    document.querySelector('.displayFileName').innerHTML = files[i].name;
                    document.querySelector('.displayFileSize').innerHTML = sizeFileKB.toFixed(1) + 'KB';
                    document.querySelector(".fileDataContainer").style.display = 'block';
                    reader = new FileReader();
                    reader.readAsDataURL(files[i]);
                }
            }
        }

        var holder = document.querySelector('.previewContainer');

        holder.ondragover = function() {
            this.classList.add = 'hover';
            return false;
        };

        holder.ondragend = function() {
            this.classList.add = '';
            return false;
        };

        holder.ondrop = function(e) {
            e.preventDefault();
            readfiles(e.dataTransfer.files);
        }
    </script>
    <script>
        $('#btn-upload').on('click', function() {
            if ($('#fileImport').val() == '') {
                $.confirm({
                    title: 'Mundoenverde.com!',
                    content: 'Seleccione un archivo!',
                    buttons: {
                        aceptar: {
                            btnClass: 'btn btn-success btn-sm btn-size border-success'
                        }
                    }
                });

                return false;
            }

            var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
            var data = new FormData();
            var form_file = $('#formImport').serializeArray();
            var file_data = $('#fileImport')[0].files;

            $.each(form_file, function(key, input) {
                data.append(input.name, input.value);
            });

            for (var i = 0; i < file_data.length; i++) {
                data.append('book[]', file_data[i]);
            }

            $.ajax({
                url: '/form_import',
                type: 'POST',
                data: data,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    loadingModal.show();
                },
                success: function(html) {
                    $('#div-dataimport').append(html);
                    $('#btn-upload').hide();
                    $('#btn-process').show();
                },
                complete: function() {
                    loadingModal.hide();
                },
                error: function(xhr, status) {
                    console.log(xhr + ' ' + status);
                }
            });
        });

        function report_import(import_id) {
            var loadingModal = new bootstrap.Modal(document.getElementById('loading'));
            var reportImportModal = new bootstrap.Modal(document.getElementById('reportImportModal'));

            if ($.fn.dataTable.isDataTable('#tableReport')) {
                var t = $('#tableReport').DataTable();
                t.destroy();
            }

            reportImportModal.show();

            var table = $('#tableReport').DataTable({
                ajax: {
                    type: 'POST',
                    url: '/import/report',
                    data: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'import_id': import_id
                    },
                    beforeSend: function() {
                        loadingModal.show();
                    },
                    complete: function() {
                        loadingModal.hide();
                    },
                },
                responsive: true,
                pageLength: 5,
                lengthMenu: [5, 10, 25, 50, 100],
                columns: [{
                    className: 'text-left',
                    data: 'sku'
                }, {
                    data: 'product'
                }, {
                    data: 'categories',
                    render: function(data, type, row) {
                        if (data === null) return '';
                        return data.name;
                    }
                }, {
                    data: 'supplier',
                    render: function(data, type, row) {
                        var html = '';

                        if (data !== null) {
                            html = '<p>' + data.name + '</p>';
                            html += '<p>' + row.brand.name + '</p>';
                        }

                        return html;
                    }
                },  {
                    data: 'status',
                    render: function(data, type, row) {
                        var html = '<p>';
                        if (row.status === 1)
                            html +=
                            '<span class="px-1 rounded-xl bg-success text-sm text-white w-100">Completado</span>';
                        else html +=
                            '<span class="px-1 rounded-xl bg-danger text-sm text-white w-100">Incompleto</span>';
                        html += '</p>';
                        html += '<p >' + row.report + '</p>';
                        return html;
                    }
                }],
                order: []
            });

        }
    </script>
@endsection
