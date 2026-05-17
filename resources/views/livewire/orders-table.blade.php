<div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-success border-t border-gray-200">
            <tr>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                </th>
                <th scope="col" class="px-0 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Creado
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Pagado
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Enviado/listo
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Estado
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Acciones
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    #Pedido
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Delegado
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Correo eléctronico
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Total
                </th>
                <th scope="col" class="px-2 py-2 text-left text-xs font-medium text-white uppercase tracking-wider">
                    Tipo de pago
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($orders as $order)
                <tr>
                    <td class="px-0 py-2 whitespace-nowrap">
                        <img class="w-6" src="images/{{ strtolower($order->code) . '.svg' ?? 'avatar.jpg' }}"
                            alt="{{strtolower($order->code)}}">
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap">
                        <i class="fas fa-{{ $order->device_type??'' }}"></i>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-sm">
                        <p>{{ date_format($order->created_at, 'd-m-Y H:i:s') }}</p>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-sm">
                        <p>{{ isset($order->date_paid) ? date('d-m-Y H:i:s', strtotime($order->date_paid)) : '' }}</p>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-sm">
                        <p>{{ isset($order->date_completed  ) ? date('d-m-Y H:i:s', strtotime($order->date_completed  )) : '' }}</p>
                    </td>
                    <td>
                        <div class="grid grid-cols-4 gap-2">
                            <button wire:click="updateStatus({{ $order->id }}, 2,'Marcado como pagado')"
                                @if ($order->status_id === 2 || in_array($order->status_id, [4, 5, 6])) disabled @endif>
                                <div
                                    class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 1 ? 'bg-mundoVerdeGreen hover:bg-emerald-600 disabled' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                            </button>
                            <button
                                wire:click="updateStatus({{ $order->id }}, 3,'Marcado como preparado o en stock')"
                                @if ($order->status_id === 3 || in_array($order->status_id, [1, 5, 6])) disabled @endif>
                                <div
                                    class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 2 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                    <i class="fas fa-cube"></i>
                                </div>
                            </button>
                            <button
                                wire:click="updateStatus({{ $order->id }}, 5,'Pedido enviado a almacén, se ha creado un envío conteniendo todos los productos pendients de enviar')"
                                @if ($order->status_id === 5 || in_array($order->status_id, [1, 2, 6])) disabled @endif>
                                <div
                                    class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 3 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                    <i class="fas fa-cubes"></i>
                                </div>
                            </button>
                            <button type="button" @if ($order->status_id === 6 || in_array($order->status_id, [1, 2, 4])) disabled @endif
                                wire:click="$emit('openShippingModal', {{ $order->id }}, '{{ $order->shipping_state ?? '' }}')">
                                <div
                                    class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 5 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                    <i class="fas fa-truck"></i>
                                </div>
                            </button>
                        </div>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap">
                        <div class="grid grid-cols-3 gap-1 box-border">
                            <!-- Imprimir pedido sin datos internos -->
                            <div class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-blue-500 hover:text-white duration-200 rounded-full"
                                 title="Imprimir pedido (sin datos internos)">
                                <form action="{{ route('orders.print', ['order' => $order, 'internal' => false]) }}" method="GET" target="_blank"
                                    class="relative w-35px h-35px rounded-full flex flex-col justify-center items-center">
                                    <input type="submit" value="1"
                                        class="absolute opacity-0 top-0 left-0 h-35px w-35px rounded-full z-10 cursor-pointer">
                                    <i class="fas fa-print"></i>
                                </form>
                            </div>

                            <!-- Imprimir pedido con datos internos -->
                            <div class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-green-500 hover:text-white duration-200 rounded-full"
                                 title="Imprimir pedido (con datos internos)">
                                <form action="{{ route('orders.print', ['order' => $order, 'internal' => true]) }}" method="GET" target="_blank"
                                    class="relative w-35px h-35px rounded-full flex flex-col justify-center items-center">
                                    <input type="submit" value="1"
                                        class="absolute opacity-0 top-0 left-0 h-35px w-35px rounded-full z-10 cursor-pointer">
                                    <i class="fas fa-print"></i>
                                    <i class="fas fa-cog" style="font-size: 8px; position: absolute; top: 2px; right: 2px;"></i>
                                </form>
                            </div>

                            <!-- Cancelar pedido -->
                            <div class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-orange-500 hover:text-white duration-200 rounded-full"
                                 title="Cancelar pedido">
                                <button wire:click="updateStatus({{ $order->id }}, 8, 'Pedido cancelado')"
                                        onclick="return confirm('¿Seguro que desea cancelar el pedido?')"
                                        class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Eliminar pedido -->
                            {{-- <div class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-red-500 hover:text-white duration-200 rounded-full"
                                 title="Eliminar pedido">
                                <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                    class="relative w-35px h-35px rounded-full flex flex-col justify-center items-center">
                                    @csrf
                                    @method('DELETE')
                                    <input type="submit" value="1"
                                        class="absolute opacity-0 top-0 left-0 h-35px w-35px rounded-full z-10 cursor-pointer"
                                        onclick="return confirm('¿Seguro que desea eliminar el pedido?')">
                                    <i class="fas fa-times"></i>
                                </form>
                            </div> --}}

                            <!-- Editar pedido -->
                            {{-- <div class="cursor-pointer w-35px h-35px flex items-center justify-center text-blue text-sm bg-transparent duration-200 rounded-full"
                                 title="Editar pedido">
                                <form action="{{ route('orders.edit', $order) }}"
                                    class="relative w-35px h-35px rounded-full flex flex-col justify-center items-center">
                                    @csrf
                                    <input type="submit" value="1"
                                        class="absolute opacity-0 top-0 left-0 h-35px w-35px rounded-full z-10 cursor-pointer">
                                    <i class="fas fa-file-alt"></i>
                                </form>
                            </div> --}}
                        </div>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-blue-800 text-sm text-center">
                        <a href="{{ route('orders.edit', $order) }}">{{ $order->id }}</a>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-center">
                        @if ($order->user->name)
                            {{ $order->user->name }}
                        @endif
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="text-sm">
                                <p><span>1</span> <i class="fas fa-envelope"></i></p>
                            </div>
                            <div class="text-sm ml-3 cursor-pointer">
                                @if ($order->customer->billing_email)
                                    {{ $order->customer->billing_email }}
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap">
                        <div class="items-right">
                            <div class="text-sm text-right">
                                <p>${{ $order->total+$order->shipping_total ?? '' }} €</p>
                            </div>
                            {{-- <div class="cursor-pointer w-30px h-30px flex items-center justify-center rounded-full border border-mundoVerdeGreen text-xs text-mundoVerdeGreen hover:bg-mundoVerdeGreen hover:text-white duration-200">
                                            <i class="fas fa-undo-alt"></i>
                                        </div> --}}
                        </div>
                    </td>
                    <td class="px-2 py-2 whitespace-nowrap text-sm text-center">
                        {{ $order->payment ?? '' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="X">No hay pedidos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</div>

<script>
    window.addEventListener('notify', event => {
        // Puedes usar tu propio sistema de notificaciones aquí
        alert(event.detail.message);
    });
</script>
