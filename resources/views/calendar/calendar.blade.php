@extends('template')

@section('content')
<div class="mt-10 text-sm text-muted">
    <div class="px-3 pt-3 pb-2 d-flex text-white bg-success shadow-md rounded-md mx-6 my-3">
        <h1 class=" lead">Calendario de Festivos</h1>
        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm mr-1 btn-size ml-auto">Atras <i class="fa fa-arrow-circle-left"></i></a>
    </div>
    <div class="mb-3 sm:px-6 md:px-6 bg-bgGray max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-6 sm:px-6 lg:px-6">
        <div class="p-3 bg-white shadow-md rounded-md">
            <form action="{{route('calendar.store')}}" method="post">
                @csrf
                <div class="row mb-3">
                    <div class="form-group col-md-4 row">
                        <label class="col-md-3 text-right" for="fecha">Fecha</label>
                        <div class="col-md-9">
                            <input type="date" name="fecha" id="fecha" class="form-control">
                        </div>
                    </div>
                    <div class="form-group col-md-8 row">
                        <label class="col-md-2 text-right" for="concepto">Concepto</label>
                        <div class="col-md-10">
                            <input type="text" name="concepto" id="concepto" class="form-control">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-sm btn-outline-success btn-size">Guardar <i class='fas fa-save'></i></button>
            </form>
        </div>
    </div>

    <div class="mb-3 sm:px-6 md:px-6 bg-bgGray max-w-screen-2xl w-full mx-auto sm:px-6 lg:px-6 sm:px-6 lg:px-6">
        <div class="p-3 bg-white shadow-md rounded-md">
            <table class="table table-sm">
                <thead class="bg-success text-white">
                    <tr>
                        <th scope="col-1"></th>
                        <th scope="col-1">Id</th>
                        <th scope="col-1">Fecha</th>
                        <th scope="col">Festivo</th>
                        <th scope="col-1">Modificar</th>
                    </tr>
                </thead>
                <tbody>
                    @if (Count($festivos) > 0)
                    @foreach ($festivos as $festivo)
                    <tr>
                        <td class="cursor-pointer"><i class="fas fa-arrows-alt-v"></i></td>
                        <td>{{ $festivo->id }}</td>
                        <td>{{ date_format(date_create($festivo->fecha), "d/m/Y") }}</td>
                        <td>{{ $festivo->concepto }}</td>
                        <td>
                            <form action="{{ route('calendar.destroy') }}" method="POST">
                                @csrf
                                <input name="id" value="{{ $festivo->id }}" class="hidden" type="text" readonly>
                                <button type="submit" onclick="return confirm('¿Seguro que desea eliminar el festivo?')"><i class="far fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="6" class="w-full whitespace-nowrap px-3 py-4 text-md text-gray-900 text-center">
                            <span>No existen categorías con estos criterios de búsqueda.</span>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection