<?php

namespace App\Http\Livewire;

use App\Models\ShippingSede;
use App\Models\ShippingAgencyMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\Variation;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use App\Http\Controllers\OrdersControlle;
use App\Http\Controllers\OrdersController;
use Illuminate\Http\Request;

class OrderShippingModal extends Component
{
    public $show = false;
    public $orderId;
    public $shippingZone;
    public $shippingType = 'conexion';
    public $statusIdCompleted = 6;
    public $carrier = '';
    public $service = '';
    public $pickupLocation = '';
    public $packages = [];
    public $pickupLocations = [];
    public $agencys = [];

    const MAX_PACKAGE_WEIGHT = 20000.00; // Assuming this is in grams, which is 20kg.

    protected $listeners = ['openShippingModal' => 'open'];

    public function open($orderId, $shippingZone)
    {
        $this->orderId = $orderId;
        $this->shippingZone = $shippingZone;

        $order = Order::find($orderId);

        if ($order) {
            $totalProductWeight = $order->products->sum(function ($item) {
                $weight = 0;
                if ($item->variations_id != null) {
                    $variation = Variation::find($item->variations_id);
                    if ($variation) {
                        $weight += $variation->weight;
                    } else {
                        Log::warning("Variation with ID {$item->variation_id} not found for Order Item ID {$item->id}.");
                    }
                } else {
                    $product = Product::where("sku", $item->sku)->first();
                    if ($product) {
                        $weight += $product->weight;
                    } else {
                        Log::warning("Product with SKU {$item->sku} not found for Order Item ID {$item->id}.");
                    }
                }

                return $weight;
            });
            $numberOfPackages = (int) ceil($totalProductWeight / self::MAX_PACKAGE_WEIGHT);

            $numberOfPackages = max(1, $numberOfPackages);

            $this->packages = [];
            for ($i = 0; $i < $numberOfPackages; $i++) {
                $this->packages[] = ['weight' => null];
            }

            if (count($this->packages) > 0) {
                $this->packages[0]['weight'] = $totalProductWeight;
            }
        } else {
            Log::error("Order with ID {$orderId} not found when opening shipping modal.");
            $this->emit('notify', 'Error: Order not found.', 'error');
            return;
        }

        $this->pickupLocations = ShippingSede::all();
        $this->agencys = ShippingAgencyMethod::where('is_enabled', 1)->get();

        $this->show = true;
    }

    public function close()
    {
        $this->show = false;
        $this->packages = [];
        $this->pickupLocations = [];
        $this->agencys = [];
    }

    public function addPackage()
    {
        $this->packages[] = ['weight' => null];
    }

    public function removePackage($index)
    {
        if (count($this->packages) > 1) {
            unset($this->packages[$index]);
            $this->packages = array_values($this->packages);
        } elseif (count($this->packages) === 1) {
            $this->packages[0]['weight'] = null;
        }
    }

    public function submitShipping()
    {
        $this->validate([
            'packages.*.weight' => 'required|numeric|min:0.01',
            'shippingType' => 'required|in:conexion,manual',
            'carrier' => 'nullable|required_if:shippingType,manual|string',
            'service' => 'nullable|required_if:shippingType,conexion|string',
            'pickupLocation' => 'nullable|required_if:shippingType,conexion|exists:shipping_sedes,id',
        ]);

        $order = Order::findOrFail($this->orderId);
        $orderContorller = new OrdersController();

        // Assign the shipping details
        $order->shipping_type = $this->shippingType;
        $order->package_weights = json_encode(array_column($this->packages, 'weight')); // Store package weights as JSON

        if ($this->shippingType === 'manual') {
            $order->carrier = $this->carrier;
            $order->service = null;
            $order->pickup_location_id = $this->pickupLocation; // Note: This should probably be null for manual shipping
        } else { // conexion
            $order->carrier = null;
            $order->service = $this->service; // Note: This is used for conexion now based on your manual change
            $order->pickup_location_id = $this->pickupLocation;
        }

        $order->status_id = $this->statusIdCompleted;
        $order->date_completed = now(); // Assuming setting date_completed marks the order as shipped

        $order->save(); // Save the changes to the order

        // Create a new Request instance and pass the email
        $request = new Request(['email' => $order->customer->billing_email]);

        $orderContorller->send_notify_order($request, $this->orderId);

        Log::info('Submitting shipping for order ' . $this->orderId, [
            'shipping_type' => $this->shippingType,
            'carrier' => $this->carrier,
            'service' => $this->service,
            'pickup_location_id' => $this->pickupLocation,
            'packages' => $this->packages
        ]);

        $this->emit('notify','Envío registrado correctamente.', 'success');


        // Emit an event to notify the orders table component to refresh
        $this->emit('orderUpdated'); // Or a more specific event name if preferred

        $this->close();
    }

    public function render()
    {
        return view('livewire.order-shipping-modal');
    }
}
