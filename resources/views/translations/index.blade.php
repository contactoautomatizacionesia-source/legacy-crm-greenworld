@extends('template')
@section('content')

    <?php
        use Illuminate\Support\Str;
    ?>

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

        <div class="h-60px bg-white flex-1 items-center flex justify-between p-4 py-3 px-10 rounded-2xl mb-4 mt-12">

            <div class="w-full">

              <form action="{{route('translations.index')}}" method="get" class="flex items-center gap-5 w-full">

                <div class="flex items-center w-full">
                    <input placeholder="Buscar..." class="bg-searchBG p-2 block w-full h-full !pr-14 pl-5 py-2 rounded-full border-transparent text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-0 focus:border-transparent sm:text-sm" type="search" name="search_trads" id="search_trads" @if(isset($_GET['search_trads'])) value="{{$_GET['search_trads']}}" @endif>
                    <button class="text-sm text-gray-400 -ml-8">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                  <div>
                      <select style="min-width: 250px" class="px-4 py-1 rounded border border-gray-300 rounded bg-white w-full" name="language_filter" id="language_filter">
                          <option value="">Todos los Idiomas</option>
                          @foreach (App\Models\languajes::where('code','!=', 'es')->get() as $languaje )
                            <option @if(isset($_GET['language_filter']))
                              @if ($_GET['language_filter'] == $languaje->id)
                                  selected
                              @endif
                            @endif value="{{$languaje->id}}">{{$languaje->name}}</option>
                          @endforeach
                      </select>
                  </div>

                  <div>
                      <select style="min-width: 250px" class="px-4 py-1 rounded border border-gray-300 rounded bg-white w-full" name="for_theme" id="for_theme">
                          <option value="">Todos los temas</option>
                          <option @if(isset($_GET['for_theme'])) @if ($_GET['for_theme'] == 'product') selected @endif @endif value="product">Product</option>
                          <option @if(isset($_GET['for_theme'])) @if ($_GET['for_theme'] == 'tags') selected @endif @endif value="tags">Etiquetas</option>
                          <option @if(isset($_GET['for_theme'])) @if ($_GET['for_theme'] == 'categories') selected @endif @endif value="categories">Categorias</option>
                          <option @if(isset($_GET['for_theme'])) @if ($_GET['for_theme'] == 'attributes') selected @endif @endif value="attributes">Atributos</option>
                          <option @if(isset($_GET['for_theme'])) @if ($_GET['for_theme'] == 'attribute_values') selected @endif @endif value="attribute_values">Valores de Atributos</option>
                      </select>
                  </div>

                  <div>
                    <button class="px-10 py-1 rounded border border-gray-300">Buscar</button>
                  </div>

              </form>

            </div>

        </div>

    </div>

    <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">

            <div class="px-4 sm:px-6 lg:px-8 pb-12">
                <div class="mt-8 flex flex-col">
                  <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
                    <div class="inline-block min-w-full py-2 align-middle">
                      <div class="overflow-hidden ring-1 ring-transparent ring-opacity-5">
                        <table class="min-w-full">
                          <thead class="bg-mundoVerdeGreen">
                            <tr>
                              <th class="mx-w-50px py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6"></th>
                              <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Lenguaje</th>
                              <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">For ID</th>
                              <th scope="col" class="py-2 pl-4 pr-3 text-left text-sm font-semibold text-white sm:pl-6">Setting Store</th>
                              <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white w-full">Valor Traduccion</th>
                              <th scope="col" class="px-3 py-2 text-left text-sm font-semibold text-white">Acciones</th>
                            </tr>
                          </thead>
                          <tbody id="tableBody" class="bg-white">
                            <!-- Odd row -->
                            @foreach ($translations as $trad)

                            <tr>
                              <td class="w-50px whitespace-nowrap py-2 pl-4 pr-3 text-lg font-medium text-gray-900 sm:pl-6 cursor-pointer"><i class="fas fa-arrows-alt-v"></i></td>
                              <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                <a href="#">{{ App\Models\languajes::where("id", $trad->languaje_id)->first()->name ?? "NoDisponible"}}</a>
                              </td>
                              <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                <a href="#">{{$trad->for_id}}</a>
                              </td>
                              <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                <a href="#">
                                    @if ($trad->setting_store_id)
                                      {{App\Models\settings_store::where("id", $trad->setting_store_id)->first()->name}}
                                    @else
                                       <span>Este campo no posee un setting store</span>
                                    @endif

                                </a>
                              </td>
                              <td class="w-1/4 whitespace-nowrap py-2 pl-4 pr-3 text-sm font-medium text-mundoVerdeGreen sm:pl-6 hover:underline">
                                <a href="#">{{Str::limit($trad->value, 70, ' (...)')}}</a>
                              </td>
                              <td class="relative whitespace-nowrap py-4 pl-3 pr-4 sm:pr-6">
                                <div class="flex items-center">
                                    <a href="{{ route('translations.edit', $trad) }}">
                                        <div class="w-35px h-35px cursor-pointer text-gray-500 flex items-center text-sm justify-center rounded-full mr-4 hover:bg-indigo-600 hover:text-white duration-300">
                                            <i class="far fa-edit"></i>
                                        </div>
                                    </a>
                                </div>
                              </td>
                            </tr>

                            @endforeach

                            <!-- More people... -->
                          </tbody>
                        </table>

                        <div class="pagination_table mt-8">
                            {{ $translations->links() }}
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>

    </div>


@endsection
