<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
                                    <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-success border-t border-gray-200">
                                        <tr>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                                Idioma</th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                                Creado</th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                                Pagado</th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">
                                                Enviado</th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider flex justify-center items-center">
                                                <span>Estado</span>
                                                <i class="fas fa-info-circle ml-2 text-sm" aria-hidden="true"></i>
                                            </th>
                                            <th scope="col"
                                                class="px-3 py-3 text-left text-xs font-medium text-white uppercase tracking-wider text-center">
                                                Otras acciones</th>
                                        </tr>
                                    </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            <tr>
                <td class="px-3 py-2 whitespace-nowrap text-center"><i class="fas fa-{{ $order->device_type ?? '' }}"
                        aria-hidden="true"></i></td>
                {{-- Assuming order_billing is available via relationship or passed separately if needed --}}
                {{-- For simplicity, using $order->customer->billing_country assuming relationship is loaded --}}
                <td class="px-3 py-2 whitespace-nowrap">
                    <img class="w-6"
                        src="/images/{{ strtolower($order->customer->billing_city ?? 'unknown') . '.svg' ?? 'avatar.jpg' }}"
                        alt="{{ strtolower($order->customer->billing_city ?? 'unknown') }}">
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-sm">
                    <p>{{ $order->created_at }}</p>
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-sm">
                    <p>{{ isset($order->date_paid) ? date('d-m-Y', strtotime($order->date_paid)) : ' - ' }}</p>
                </td>
                <td class="px-3 py-2 whitespace-nowrap text-sm">
                    <p>{{ isset($order->date_completed) ? date('d-m-Y', strtotime($order->date_completed)) : ' - ' }}
                    </p>
                </td>
                <td class="px-3 py-2 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-5">
                        <button wire:click="updateStatus({{ $order->id }}, 2, 'Marcado como pagado')"
                            @if ($order->status_id === 2 || in_array($order->status_id, [4, 5, 6])) disabled @endif>
                            <div
                                class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 1 ? 'bg-mundoVerdeGreen hover:bg-emerald-600 disabled' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                <i class="fas fa-dollar-sign" aria-hidden="true"></i>
                            </div>
                        </button>
                        <button wire:click="updateStatus({{ $order->id }}, 3, 'Marcado como preparado o en stock')"
                            @if ($order->status_id === 3 || in_array($order->status_id, [1, 5, 6])) disabled @endif>
                            <div
                                class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 2 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                <i class="fas fa-cube" aria-hidden="true"></i>
                            </div>
                        </button>
                        <button
                            wire:click="updateStatus({{ $order->id }}, 5, 'Pedido enviado a almacén, se ha creado un envío conteniendo todos los productos pendients de enviar')"
                            @if ($order->status_id === 5 || in_array($order->status_id, [1, 2, 6])) disabled @endif>
                            <div
                                class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 3 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                <i class="fas fa-cubes" aria-hidden="true"></i>
                            </div>
                        </button>
                        <button type="button" @if ($order->status_id === 6 || in_array($order->status_id, [1, 2, 4])) disabled @endif
                            wire:click="openShippingModal({{ $order->id }}, '{{ $order->shipping_zone ?? '' }}')">
                            <div
                                class="cursor-pointer w-35px h-35px flex items-center justify-center text-white text-md {{ $order->status_id > 5 ? 'bg-mundoVerdeGreen hover:bg-emerald-600' : 'bg-slate-400 hover:bg-slate-500' }} duration-200 rounded-full">
                                <i class="fas fa-truck" aria-hidden="true"></i>
                            </div>
                        </button>
                    </div>
                </td>
                <td class="px-3 py-2 whitespace-nowrap">
                    <div class="flex items-center justify-center gap-5 box-border">
                        <div
                            class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-gray-300 hover:text-white duration-200 rounded-full">
                            <i class="fas fa-print" aria-hidden="true"></i>
                        </div>
                        <div
                            class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-blue-400 hover:text-white duration-200 rounded-full">
                            <i class="fas fa-archive" aria-hidden="true"></i>
                        </div>
                        <div
                            class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent hover:bg-red-500 hover:text-white duration-200 rounded-full">
                            <i class="fas fa-times" aria-hidden="true"></i>
                        </div>
                        <div
                            class="cursor-pointer w-35px h-35px flex items-center justify-center text-gray-500 text-sm bg-transparent duration-200 rounded-full">
                            <i class="fas fa-file-alt" aria-hidden="true"></i>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
