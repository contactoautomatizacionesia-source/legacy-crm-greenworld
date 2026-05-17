<?php

declare(strict_types=1);

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Order;

class OrdersFiltersComponent extends Component
{
    public array $filters = [
        // Filtros rápidos
        'show_all' => false,
        'unpaid_transfers' => false,
        'cancelled' => false,
        'to_refund' => false,
        'in_management' => false,
        'delayed' => false,
        'archived' => false,
        'low_margin' => false,
        // Cliente
        'email' => '',
        'name' => '',
        'surname' => '',
        'phone' => '',
        'dni' => '',
        'invoiced' => '',
        'device_type' => '',
        'ip' => '',
        // Pedido
        'product_name' => '',
        'order_number' => '',
        'payment_date' => '',
        'barcode' => '',
        'brand' => '',
        'shipping_zone' => '',
        'shipping_type' => '',
        'order' => '',
        'delivery_note_id' => '',
        'additional_services' => '',
        'b2b_orders' => '',
        'product_reference' => '',
        'creation_date' => '',
        'shipping_date' => '',
        'amount' => '',
        'supplier' => '',
        'promo_code' => '',
        'auto_promo' => '',
        'order_origin' => '',
        'dropshipping' => '',
        'intra_community_vat' => '',
        'physical_product' => '',
        // Estado/Pago
        'payment_method' => '',
        'payment_status' => '',
        'goods_status' => '',
        'warehouse_status' => '',
        'shipping_pickup_status' => '',
        'delivery_confirmation_status' => '',
        'order_status' => '',
        'language' => '',
    ];

    public function updatedFilters()
    {
        $this->emit('filtersUpdated', $this->filters);
    }

    public function render()
    {
        return view('livewire.orders-filters-component');
    }
}
