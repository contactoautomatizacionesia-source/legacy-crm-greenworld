<?php

declare(strict_types=1);

namespace App\Http\Livewire;

use App\Models\Countries;
use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use App\Http\Controllers\OrdersController;

class OrdersTable extends Component
{
    use WithPagination;

    public ?string $init_date = null;
    public ?string $end_date = null;
    public array $filters = [];

    protected $listeners = [
        'refreshOrders' => '$refresh',
        'orderUpdated' => 'refreshOrders',
        'filtersUpdated' => 'applyFilters',
    ];

    public function applyFilters($filters)
    {
        $this->filters = $filters;
        $this->resetPage();
    }

    /**
     * Get the orders for the table.
     * This is a computed property, available as $this->orders.
     */
    public function getOrdersProperty()
    {
        $query = Order::query()
            ->latest('orders.created_at')
            ->join('customer_shippings', 'customer_shippings.customer_id', '=', 'orders.customer_id')
            ->leftJoin('countries', 'countries.code', '=', 'customer_shippings.shipping_country')
            ->leftJoin('cities', 'cities.id', '=', 'customer_shippings.shipping_city')
            ->leftJoin('type_payments', 'type_payments.id', '=', 'orders.payment_method');

        // Filtros rápidos
        if (!empty($this->filters['show_all'])) {
            // No filtrar cancelados ni archivados
            $query->where('orders.status_id', '!=', 9)->where('orders.status_id', '!=', 8);
        } 
        if (!empty($this->filters['unpaid_transfers'])) {
            $query->where('orders.payment_method', 3)
                ->where('orders.date_paid', null);
        }
        if (!empty($this->filters['cancelled'])) {
            $query->Where('orders.status_id', 8);
        }
        if (!empty($this->filters['archived'])) {
            $query->orWhere('orders.status_id', 9);
        }
        if (!empty($this->filters['to_refund'])) {
            $query->where('orders.payment_status', 'to_refund');
        }
        if (!empty($this->filters['in_management'])) {
            $query->where('orders.status_id', 2)
                ->orWhere('orders.status_id', 4)
                ->orWhere('orders.status_id', 5);
        }
        if (!empty($this->filters['delayed'])) {
            $query->where('orders.shipping_status', 'delayed');
        }
        if (!empty($this->filters['low_margin'])) {
            $query->where('orders.profit_margin', '<', 5);
        }

        // Cliente
        if (!empty($this->filters['email'])) {
            $query->where('customer_shippings.shipping_email', 'like', '%' . $this->filters['email'] . '%');
        }
        if (!empty($this->filters['name'])) {
            $query->where('customer_shippings.shipping_first_name', 'like', '%' . $this->filters['name'] . '%');
        }
        if (!empty($this->filters['surname'])) {
            $query->where('customer_shippings.shipping_last_name', 'like', '%' . $this->filters['surname'] . '%');
        }
        if (!empty($this->filters['phone'])) {
            $query->where('customer_shippings.shipping_phone', 'like', '%' . $this->filters['phone'] . '%');
        }
        if (!empty($this->filters['dni'])) {
            $query->where('customer_shippings.shipping_nif', 'like', '%' . $this->filters['dni'] . '%');
        }
        if (!empty($this->filters['invoiced']) && $this->filters['invoiced'] !== '') {
            $query->where('orders.invoiced', $this->filters['invoiced']);
        }
        if (!empty($this->filters['device_type'])) {
            $query->where('orders.device_type', $this->filters['device_type']);
        }
        if (!empty($this->filters['ip'])) {
            $query->where('customer_shippings.ip', 'like', '%' . $this->filters['ip'] . '%');
        }
        // Pedido
        if (!empty($this->filters['order_number'])) {
            $query->where('orders.id', 'like', '%' . $this->filters['order_number'] . '%');
        }

        // Filtros de fecha de creación (rango)
        if (!empty($this->filters['creation_date_from'])) {
            $query->whereDate('orders.created_at', '>=', $this->filters['creation_date_from']);
        }
        if (!empty($this->filters['creation_date_to'])) {
            $query->whereDate('orders.created_at', '<=', $this->filters['creation_date_to']);
        }

        // Filtros de fecha de pago (rango)
        if (!empty($this->filters['payment_date_from'])) {
            $query->whereDate('orders.date_paid', '>=', $this->filters['payment_date_from']);
        }
        if (!empty($this->filters['payment_date_to'])) {
            $query->whereDate('orders.date_paid', '<=', $this->filters['payment_date_to']);
        }

        // Filtros de fecha de envío (rango)
        if (!empty($this->filters['shipping_date_from'])) {
            $query->whereDate('orders.date_completed', '>=', $this->filters['shipping_date_from']);
        }
        if (!empty($this->filters['shipping_date_to'])) {
            $query->whereDate('orders.date_completed', '<=', $this->filters['shipping_date_to']);
        }
        // if (!empty($this->filters['supplier'])) {
        //     $query->where('orders.supplier', 'like', '%' . $this->filters['supplier'] . '%');
        // }
        // if (!empty($this->filters['promo_code'])) {
        //     $query->where('orders.promo_code', 'like', '%' . $this->filters['promo_code'] . '%');
        // }
        // if (!empty($this->filters['auto_promo'])) {
        //     $query->where('orders.auto_promo', 'like', '%' . $this->filters['auto_promo'] . '%');
        // }
        // if (!empty($this->filters['order_origin'])) {
        //     $query->where('orders.order_origin', 'like', '%' . $this->filters['order_origin'] . '%');
        // }
        // if ($this->filters['dropshipping'] !== '') {
        //     $query->where('orders.dropshipping', $this->filters['dropshipping']);
        // }
        // if ($this->filters['intra_community_vat'] !== '') {
        //     $query->where('orders.intra_community_vat', $this->filters['intra_community_vat']);
        // }
        // if ($this->filters['physical_product'] !== '') {
        //     $query->where('orders.physical_product', $this->filters['physical_product']);
        // }
        // // Estado/Pago
        // if (!empty($this->filters['payment_method'])) {
        //     $query->where('orders.payment_method', 'like', '%' . $this->filters['payment_method'] . '%');
        // }
        // if (!empty($this->filters['payment_status'])) {
        //     $query->where('orders.payment_status', 'like', '%' . $this->filters['payment_status'] . '%');
        // }
        // if (!empty($this->filters['goods_status'])) {
        //     $query->where('orders.goods_status', 'like', '%' . $this->filters['goods_status'] . '%');
        // }
        // if (!empty($this->filters['warehouse_status'])) {
        //     $query->where('orders.warehouse_status', 'like', '%' . $this->filters['warehouse_status'] . '%');
        // }
        // if (!empty($this->filters['shipping_pickup_status'])) {
        //     $query->where('orders.shipping_pickup_status', 'like', '%' . $this->filters['shipping_pickup_status'] . '%');
        // }
        // if (!empty($this->filters['delivery_confirmation_status'])) {
        //     $query->where('orders.delivery_confirmation_status', 'like', '%' . $this->filters['delivery_confirmation_status'] . '%');
        // }
        // if (!empty($this->filters['order_status'])) {
        //     $query->where('orders.status_id', 'like', '%' . $this->filters['order_status'] . '%');
        // }
        // if (!empty($this->filters['language'])) {
        //     $query->where('orders.language', 'like', '%' . $this->filters['language'] . '%');
        // }

        return $query->select(
            'customer_shippings.shipping_country',
            'countries.name as country',
            'countries.icon',
            'countries.code',
            'customer_shippings.shipping_city',
            'customer_shippings.shipping_state',
            'cities.name as city',
            'type_payments.name as payment',
            'orders.*',
        )->paginate();
    }

    public function updateStatus(int $orderId, int $statusId, string $message): void
    {
        try {
            DB::transaction(function () use ($orderId, $statusId) {
                $orderController = new OrdersController();
                $order = Order::findOrFail($orderId);
                $order->status_id = $statusId;
                $request = new Request(['email' => $order->customer->billing_email]);

                if ($statusId === 2 && !$order->date_paid) {
                    $order->date_paid = now();
                    // Create a new Request instance and pass the email
                    // $orderController->send_notify_confirm_order($request, $orderId);
                }
                if ($statusId === 6 && !$order->date_completed) {
                    $order->date_completed = now();
                    // Create a new Request instance and pass the email
                    $orderController->send_notify_order($request, $orderId);
                }

                $order->save();
            });

            $this->emit('notify', empty($message) ? 'Estado actualizado correctamente.' : $message, 'success');
            $this->emitSelf('refreshOrders');
        } catch (\Throwable $e) {
            Log::error('Error actualizando estado de pedido', [
                'order_id' => $orderId,
                'status_id' => $statusId,
                'error' => $e->getMessage(),
            ]);
            $this->emit('notify', 'Error al actualizar el estado.', 'error');
        }
    }

    public function refreshOrders()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['init_date', 'end_date']);
        $this->resetPage();
    }

    public function updatedInitDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.orders-table', [
            'orders' => $this->orders,
            'countries' => Countries::orderBy('name', 'asc')->get(),
        ]);
    }
}
