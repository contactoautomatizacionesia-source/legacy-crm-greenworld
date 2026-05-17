@extends('template')

@section('content')
<div class="mt-6">
    <div class="overflow-hidden bg-white shadow sm:rounded-lg max-w-2xl mx-auto">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg font-medium leading-6 text-gray-900">Importacion de productos</h3>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">Valores del select son las columnas del EXCEL a importar.</p>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
            <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" class="sm:divide-y sm:divide-gray-200">
                @csrf
                <div class="py-4 sm:flex sm:py-3 sm:px-6">
                    <div class="input-group mb-3 col-sm-12">
                        <div class="custom-file">
                            <input type="file" value="{{ $fileImport }}" class="custom-file-input" id="inputGroupFile02" name="fileView" accept=".csv">
                        </div>
                    </div>
                </div>
                @if($errors->any())
                <div class="alert alert-danger" style="text-align: left; width: 55%; justify-content: center; display: flex;">
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @foreach($columns as $column)
                <?php $cols = json_decode($column->meta); ?>
                @if($column->is_attribute == 'true')
                @foreach($headings as $heading)
                @if(in_array("$heading->head_excel" , $cols))
                <div class="py-4 sm:flex sm:py-3 sm:px-6">
                    <dt class="w-2/5 items-center flex text-sm font-medium text-gray-500">{{$column->name}}</dt>
                    <dd class="w-3/5 mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <input type="hidden" value="{{$column->slug}}" name="attributes[]">
                        <select class="is_attribute w-full h-9 border pl-6 mr-3 block rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" name="{{$column->slug}}">
                            <option value="">Choose Option...</option>
                            @foreach($headings as $heading)
                            @if(in_array("$heading->head_excel" , $cols))
                            <option selected value="{{$heading->head_excel}}">{{$heading->head_excel}}</option>
                            @else
                            <option value="{{$heading->head_excel}}">{{$heading->head_excel}}</option>
                            @endif
                            @endforeach
                        </select>
                    </dd>
                </div>
                @endif
                @endforeach
                @else
                @foreach($headings as $heading)
                @if(in_array("$heading->head_excel" , $cols))
                <div class="py-4 sm:flex sm:py-3 sm:px-6">
                    <dt class="w-2/5 items-center flex text-sm font-medium text-gray-500">{{$column->name}}</dt>
                    <dd class="w-3/5 mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">
                        <select class="w-full h-9 border pl-6 mr-3 block rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" name="{{$column->slug}}">
                            <option value="">Choose Option...</option>
                            @foreach($headings as $heading)
                            @if(in_array("$heading->head_excel" , $cols))
                            <option selected value="{{$heading->head_excel}}">{{$heading->head_excel}}</option>
                            @else
                            <option value="{{$heading->head_excel}}">{{$heading->head_excel}}</option>
                            @endif
                            @endforeach
                        </select>
                    </dd>
                </div>
                @endif
                @endforeach
                @endif
                @endforeach
                <div class="text-center py-4 sm:py-7 sm:px-6">
                    <button type="submit" class="pr-3 w-60 ml-3 inline-flex justify-center rounded-md border border-transparent bg-black py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Importar Productos</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection