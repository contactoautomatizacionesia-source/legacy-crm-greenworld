<div class="mb-6 w-full" x-data="{ showAdvanced: false }">
    <!-- Header con Filtro rápido -->
    <div class="p-6 border-b border-gray-200">


        <!-- Checkboxes de filtro rápido -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="space-y-3">
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.show_all"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700 font-medium">Mostrar todos los pedidos</span>
                </label>
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.unpaid_transfers"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Transferencias no pagadas</span>
                </label>
            </div>

            <div class="space-y-3">
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.cancelled"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Mostrar pedidos cancelados</span>
                </label>
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.to_refund"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">A reembolsar</span>
                </label>
            </div>

            <div class="space-y-3">
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.in_management"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Mostrar pedidos en gestión</span>
                </label>
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.delayed"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Con retraso</span>
                </label>
            </div>

            <div class="space-y-3">
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.archived"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Mostrar pedidos archivados</span>
                </label>
                <label
                    class="flex items-center p-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 cursor-pointer transition-colors">
                    <input type="checkbox" wire:model="filters.low_margin"
                        class="form-checkbox h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" />
                    <span class="ml-3 text-sm text-gray-700">Margen muy bajo o negativo</span>
                </label>
            </div>
        </div>
    </div>



    <!-- Filtros detallados -->
    <div class="p-6" x-show="showAdvanced" x-transition>
        <div class="grid grid-cols-6 gap-3">
            <!-- Cliente -->
            <div class="col-span-1 space-y-4">
                <h3 class="text-base font-semibold text-gray-800 pb-2 border-b border-gray-200">Cliente</h3>
                <div class="space-y-3 p-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
                        <input type="email" wire:model="filters.email"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="Buscar por email...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
                        <input type="text" wire:model="filters.name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="Nombre...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Apellidos</label>
                        <input type="text" wire:model="filters.surname"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="Apellidos...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                        <input type="tel" wire:model="filters.phone"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="Teléfono...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DNI</label>
                        <input type="text" wire:model="filters.dni"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="DNI...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facturado</label>
                        <select wire:model="filters.invoiced"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                            <option value="">Selecciona una opción</option>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de dispositivo</label>
                        <select wire:model="filters.device_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                            <option value="">Selecciona una opción</option>
                            <option value="desktop">Desktop</option>
                            <option value="mobile">Mobile</option>
                            <option value="tablet">Tablet</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">IP</label>
                        <input type="text" wire:model="filters.ip"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                            placeholder="Dirección IP...">
                    </div>
                </div>
            </div>
            <!-- Pedido -->
            <div class="col-span-4 space-y-4">
                <h3 class="text-base font-semibold text-gray-800 pb-2 border-b border-gray-200">Pedido</h3>
                <div class="space-y-3">
                    <!-- Fila 1 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del producto</label>
                            <input type="text" wire:model="filters.product_name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="Nombre del producto...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Referencia del producto</label>
                            <input type="text" wire:model="filters.product_reference"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="Referencia del producto...">
                        </div>
                    </div>
                    <!-- Fila 2 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Número del pedido</label>
                            <input type="text" wire:model="filters.order_number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="Número del pedido...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de creación</label>
                            <div class="flex gap-2">
                                <input type="date" wire:model="filters.creation_date_from" placeholder="Desde"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                                <input type="date" wire:model="filters.creation_date_to" placeholder="Hasta"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                            </div>
                        </div>
                    </div>
                    <!-- Fila 3 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de pago</label>
                            <div class="flex gap-2">
                                <input type="date" wire:model="filters.payment_date_from" placeholder="Desde"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                                <input type="date" wire:model="filters.payment_date_to" placeholder="Hasta"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de envío</label>
                            <div class="flex gap-2">
                                <input type="date" wire:model="filters.shipping_date_from" placeholder="Desde"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                                <input type="date" wire:model="filters.shipping_date_to" placeholder="Hasta"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50" />
                            </div>
                        </div>
                    </div>
                    <!-- Fila 4 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Código de barras</label>
                            <input type="text" wire:model="filters.barcode"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="Código de barras...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Importe</label>
                            <input type="number" step="0.01" wire:model="filters.amount"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="Importe...">
                        </div>
                    </div>
                    <!-- Fila 5 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                            <select wire:model="filters.brand"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <!-- Opciones dinámicas aquí -->
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Proveedor</label>
                            <select wire:model="filters.supplier"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <!-- Opciones dinámicas aquí -->
                            </select>
                        </div>
                    </div>
                    <!-- Fila 6 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zona de envío</label>
                            <select wire:model="filters.shipping_zone"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Código promocional</label>
                            <select wire:model="filters.promo_code"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                            </select>
                        </div>
                    </div>
                    <!-- Fila 7 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de envío</label>
                            <select wire:model="filters.shipping_type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="estandar">Estándar</option>
                                <option value="express">Express</option>
                                <option value="urgente">Urgente</option>
                                <option value="recogida">Recogida en tienda</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Promoción automática</label>
                            <select wire:model="filters.auto_promo"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <!-- Fila 8 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Orden</label>
                            <select wire:model="filters.order"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="asc">Ascendente</option>
                                <option value="desc">Descendente</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Procedencia del pedido</label>
                            <select wire:model="filters.order_origin"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="web">Sitio web</option>
                                <option value="telefono">Teléfono</option>
                                <option value="email">Email</option>
                                <option value="tienda">Tienda física</option>
                                <option value="marketplace">Marketplace</option>
                            </select>
                        </div>
                    </div>
                    <!-- Fila 9 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Id del albarán</label>
                            <input type="text" wire:model="filters.delivery_note_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50"
                                placeholder="ID del albarán...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dropshipping</label>
                            <select wire:model="filters.dropshipping"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <!-- Fila 10 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Servicios adicionales</label>
                            <select wire:model="filters.additional_services"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="embalaje_regalo">Embalaje regalo</option>
                                <option value="seguro">Seguro</option>
                                <option value="instalacion">Instalación</option>
                                <option value="montaje">Montaje</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">IVA intracomunitario</label>
                            <select wire:model="filters.intra_community_vat"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <!-- Fila 11 -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pedidos B2B</label>
                            <select wire:model="filters.b2b_orders"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="1">Sí</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Producto físico</label>
                            <select wire:model="filters.physical_product"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-gray-50">
                                <option value="">Selecciona una opción</option>
                                <option value="no_solicitado">No solicitado</option>
                                <option value="solicitado_verificado">Solicitado (verificado o no)</option>
                                <option value="solicitado_no_verificado">Solicitado, no verificado</option>
                                <option value="solicitado_verificado_completo">Solicitado y verificado</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Estado / Pago -->
            <div class="col-span-1 space-y-4">
                <h3 class="text-base font-semibold text-gray-800 pb-2 border-b border-gray-200">Estado / Pago</h3>

                <div class="space-y-3 p-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Método de pago</label>
                        <select wire:model="filters.payment_method"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="tarjeta_credito">Tarjeta de crédito</option>
                            <option value="paypal">PayPal</option>
                            <option value="transferencia">Transferencia bancaria</option>
                            <option value="contra_reembolso">Contra reembolso</option>
                            <option value="bizum">Bizum</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado del pago</label>
                        <select wire:model="filters.payment_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="pagado">Pagado</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="reembolsado">Reembolsado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado de la mercancía</label>
                        <select wire:model="filters.merchandise_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="en_stock">En stock</option>
                            <option value="sin_stock">Sin stock</option>
                            <option value="reservado">Reservado</option>
                            <option value="en_preparacion">En preparación</option>
                            <option value="preparado">Preparado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado en el almacén</label>
                        <select wire:model="filters.warehouse_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="recibido">Recibido</option>
                            <option value="en_proceso">En proceso</option>
                            <option value="preparado">Preparado</option>
                            <option value="enviado">Enviado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado del envío/recogida</label>
                        <select wire:model="filters.shipping_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="en_transito">En tránsito</option>
                            <option value="entregado">Entregado</option>
                            <option value="devuelto">Devuelto</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado de confirmación de
                            entrega</label>
                        <select wire:model="filters.delivery_confirmation_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="pendiente">Pendiente confirmación</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="rechazado">Rechazado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado del pedido</label>
                        <select wire:model="filters.order_status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="pendiente">Pendiente</option>
                            <option value="procesando">Procesando</option>
                            <option value="enviado">Enviado</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="devuelto">Devuelto</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Idioma</label>
                        <select wire:model="filters.language"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm bg-white">
                            <option value="">Selecciona una opción</option>
                            <option value="es">Español</option>
                            <option value="fr">Francés</option>
                            <option value="it">Italiano</option>
                            <option value="pt">Portugués</option>
                            <option value="de">Alemán</option>
                            <option value="en">Inglés</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Botón para mostrar/ocultar filtros avanzados -->
    <div class="px-6 py-4  rounded-b-lg">
        <div class="flex items-center justify-between">
            <button type="button"
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 bg-white border border-blue-300 rounded-lg hover:bg-blue-50 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-colors"
                @click="showAdvanced = !showAdvanced">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        :d="showAdvanced ? 'M19 15l-7-7-7 7' : 'M19 9l-7 7-7-7'" />
                </svg>
                <span x-text="showAdvanced ? 'Menos filtros' : 'Más filtros'"></span>
            </button>
            <div class="flex gap-3">
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 focus:outline-none transition-colors">
                    Reiniciar búsqueda
                </button>
                <button
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-500 focus:outline-none transition-colors">
                    Modo almacén
                </button>
                <button
                    class="inline-flex items-center px-6 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:outline-none transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Filtrar pedidos
                </button>
            </div>
        </div>
    </div>
</div>
