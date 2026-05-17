<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\OrdersController;

class OrderStatusManager extends Component
{
    public Order $order;

    protected $listeners = [
        'refreshOrderStatus' => '$refresh',
        'orderUpdated' => '$refresh'
    ];

    public function mount(Order $order)
    {
        $this->order = $order;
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
            $this->emit('orderUpdated');
            $this->emitSelf('refreshOrderStatus');
        } catch (\Throwable $e) {
            Log::error('Error actualizando estado de pedido', [
                'order_id' => $orderId,
                'status_id' => $statusId,
                'error' => $e->getMessage(),
            ]);
            $this->emit('notify', 'Error al actualizar el estado.', 'error');
        }
    }

    // Method to open the shipping modal, adapted from OrdersTable
    public function openShippingModal(int $orderId, string $shippingZone = '')
    {
        $this->emit('openShippingModal', $orderId, $shippingZone);
    }

    public function render()
    {
        return view('livewire.order-status-manager');
    }
}
