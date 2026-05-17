@forelse ($menu as $row)
    <tr>
        <td><i class="fa fa-arrows-h"></i></td>
        <td>{{$row['name']}}</td>
        <td>{{$row['url']}}</td>
        @if (trim($row['type'])==='footer')
            <td>{{$row['group']}}</td>    
        @endif
        <td class="text-center">
            <span class="badge badge-{{$row['publish']===1 ? 'primary':'danger'}} px-2">
                {{$row['publish']===1 ? 'Publicado':'Inactivo'}}
            </span>
        </td>
        @if (trim($row['type'])==='footer')
            <td class="text-center">
                <span class="badge badge-{{$row['readonly']===1 ? 'success':'warning'}} px-3">
                    {{ $row['readonly']===1 ? 'Lectura' : 'Editable' }}
                </span>
            </td>
        @endif
        <td class="text-center">{{$row['order']}}</td>
        <td class="bg-light text-center">
            @if ($row['readonly'] === 0)
                <button onclick="edit_menu({{$row['id']}})" type="button" class="btn btn-sm text-primary p-0">
                    <i class="fa fa-edit"></i>
                </button>
                <button onclick="destroy_menu({{$row['id']}})" type="button" class="btn btn-sm text-secondary p-0 ml-2">
                    <i class="fa fa-trash"></i>
                </button>
            @endif
        </td>
    </tr>
@empty
    <p>Sin opciones de menú configuradas.</p>
@endforelse
