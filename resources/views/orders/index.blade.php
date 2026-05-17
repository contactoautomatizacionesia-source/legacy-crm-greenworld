@extends('template')

@section('content')
    <div class="mt-6">
        <div
            class="px-2 text-sm text-muted sm:px-4 md:px-8 bg-bgGray py-2 max-w-screen-2xl w-full mx-auto">
            <div class="p-3 bg-white shadow-md mb-3 rounded-md">
                <form action="{{ route('orders.index') }}" method="get">
                    <div class="flex items-center gap-3 mb-4">
                        <h2 class="text-lg font-semibold text-gray-800">Filtro rápido</h2>
                        <div class="relative group">
                            <button type="button" class="text-blue-500 hover:text-blue-600 focus:outline-none">
                                <i class="fas fa-info-circle text-gray-800"></i>
                            </button>
                            <div
                                class="absolute left-1/2 -translate-x-1/2 mt-2 w-80 p-3 rounded-lg border bg-white text-gray-700 text-sm shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none group-hover:pointer-events-auto z-50">
                                En esta página puedes buscar los pedidos realizados. Por defecto, si no usas ningún filtro,
                                no se muestran los pedidos cancelados ni archivados.
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center space-x-4 mt-6 w-full">
                            @livewire('orders-filters-component', [])

                            {{-- Fecha Inicial --}}
                            {{-- <div class="flex-1">
                                <label for="init_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha Inicial
                                </label>
                                <div class="relative rounded-md shadow-sm">
                                    <input type="date" name="init_date" id="init_date"
                                        class="block w-full rounded-md border-gray-300 pl-3 pr-10 py-2 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm cursor-pointer"
                                        placeholder="Selecciona una fecha">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </div> --}}

                            {{-- Fecha Final --}}
                            {{-- <div class="flex-1">
                                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                                    Fecha Final
                                </label>
                                <div class="relative rounded-md shadow-sm">
                                    <input type="date" name="end_date" id="end_date"
                                        class="block w-full rounded-md border-gray-300 pl-3 pr-10 py-2 text-gray-900 placeholder-gray-500 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm cursor-pointer"
                                        placeholder="Selecciona una fecha">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <div class="mt-6 flex justify-between items-center">
                        <div class="grid grid-cols-3 gap-6">

                        </div>
                </form>
            </div>

            {{-- <div class="flex items-center justify-between"> --}}

            {{-- <div class="flex items-center gap-4 w-full">
                        <!-- Automatismos Button -->
                        <button type="button"
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400 transition">
                            Automatismos
                        </button>
                        <!-- Modo silencioso Checkbox -->
                        <div class="flex items-center bg-gray-50 border border-gray-200 rounded-sm px-3 py-2 h-10">
                            <input id="modo-silencioso" name="modo_silencioso" type="checkbox"
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer">
                            <label for="modo-silencioso" class="ml-2 text-xs text-gray-500 font-normal flex items-center">
                                Modo silencioso
                                <span class="ml-1" title="No se enviarán notificaciones automáticas">
                                    <i class="fas fa-info-circle text-gray-400 text-xs"></i>
                                </span>
                            </label>
                        </div>
                        <!-- Exportar CSV Button -->
                        <div>
                            <a href="{{ route('export-orders') . '?' . request()->getQueryString() }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-medium rounded-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                <i class="fas fa-cloud-download-alt mr-2"></i>
                                Exportar CSV con toda la información
                                <i class="fas fa-chevron-down ml-2"></i>
                            </a>
                        </div>
                    </div> --}}
            {{-- </div>  --}}
            @livewire('orders-table', ['init_date' => request()->get('init_date'), 'end_date' => request()->get('end_date')])

        </div>
    </div>

    </div>

    @livewire('order-shipping-modal')
@endsection
