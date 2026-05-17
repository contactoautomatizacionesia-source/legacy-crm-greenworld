<div x-data="{ open: @entangle('show').defer }" x-show="open"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40" style="display: none;">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-4xl p-8 relative">
        <h2 class="text-lg font-semibold mb-2 text-gray-800">
            Enviar mercancía del pedido {{ $orderId }} a <span class="font-normal">{{ $shippingZone }}</span>
        </h2>
        <form wire:submit.prevent="submitShipping">
            <div class="flex items-center space-x-8 mb-4">
                {{-- <label class="flex items-center space-x-2">
                    <input type="radio" wire:model="shippingType" value="conexion"
                        class="form-radio text-green-600 focus:ring-green-500" />
                    <span class="text-gray-700">Envío con conexión</span>
                </label> --}}
                <label class="flex items-center space-x-2">
                    <input type="radio" wire:model="shippingType" value="manual"
                        class="form-radio text-green-600 focus:ring-green-500" />
                    <span class="text-gray-700">Envío manual</span>
                </label>
            </div>
            {{-- <div class="flex space-x-4 mb-4" x-show="$wire.shippingType === 'conexion'">
                <select wire:model="carrier"
                    class="w-1/3 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">BLD</option>
                    <option value="BLD">BLD</option>
                </select>
                <select wire:model="service"
                    class="w-1/3 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Economy</option>
                    <option value="Economy">Economy</option>
                </select>
            </div> --}}
            <div class=" mb-4" x-show="$wire.shippingType === 'manual'">
                <label class="block text-gray-700 mb-1 font-medium">seleccione una agencia <span
                    class="text-red-500">*</span></label>
                <select wire:model="carrier"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option selected>----------</option>
                    @foreach ($agencys as $agency)
                        <option value="{{ $agency->id }}">
                            {{ $agency->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-1 font-medium">Sede de recogida <span
                        class="text-red-500">*</span></label>
                <select wire:model="pickupLocation"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">----------</option>
                    @foreach ($pickupLocations as $location)
                        <option value="{{ $location->id }}">
                            {{ $location->provider_name }}:{{ $location->pickup_address }} -
                            {{ $location->pickup_city }} ({{ $location->postal_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Bultos:</label>

                @foreach ($packages as $i => $package)
                    <div class="flex items-center space-x-2 mb-2">
                        <input type="number" wire:model="packages.{{ $i }}.weight"
                            class="w-24 border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-green-500"
                            min="0" step="0.01" />
                        <span class="text-gray-700">Kg</span>
                        <button type="button" class="bg-red-500 hover:bg-red-600 text-white rounded px-2 py-1"
                            wire:click="removePackage({{ $i }})">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endforeach
                <button type="button"
                    class="mt-2 bg-white border border-green-600 text-green-600 hover:bg-green-50 rounded px-3 py-1 text-sm font-medium"
                    wire:click="addPackage">
                    + Añadir bulto
                </button>
            </div>
            <div class="mb-6">
                <div class="flex items-center bg-indigo-200 border-l-4 border-indigo-500 text-indigo-900 p-4 rounded">
                    <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>
                    <span>
                        <strong>¡Atención!</strong> Se enviará un e-mail al cliente informando del envío. Ten en cuenta
                        que este e-mail se enviará en día laborable y dentro de la franja horaria de <b>8 a 18 horas</b>
                    </span>
                </div>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300 font-medium"
                    @click="open = false" wire:click="close">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 rounded bg-green-500 text-white hover:bg-green-600 font-semibold">Enviar</button>
            </div>
        </form>
        <button type="button" class="absolute top-3 right-3 text-gray-400 hover:text-gray-700" @click="open = false"
            wire:click="close">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>
