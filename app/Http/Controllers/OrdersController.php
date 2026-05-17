<?php

namespace App\Http\Controllers;

use App\Models\AdditionalField;
use App\Models\Calendar;
use App\Models\CustomerShipping;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\User;
use App\Models\Customer;
use App\Models\ProductOrder;
use App\Models\OrderNote;
use App\Models\ExportLog;
use App\Exports\OrderExport;
use App\Models\Countries;
use App\Models\City;
use App\Models\Province;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\SuppliersBrands;
use App\Models\Categories;
use App\Models\Contact;
use App\Models\NotifysType;
use App\Models\NotifysClient;
use App\Models\TypePayment;
use App\Models\ShippingZoneLocation;
use App\Models\Variation;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Mail\NotifyOrder;
use App\Mail\NotifyConfirmOrder;

use Maatwebsite\Excel\Facades\Excel;
use Jenssegers\Agent\Agent;
use Barryvdh\DomPDF\Facade\Pdf;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $initial_date = $request->init_date;
        $end_date = $request->end_date;

        $countries = Countries::orderBy("name", "asc")->first();

        $orders = Order::latest("orders.created_at")
            ->join("customer_shippings", "customer_shippings.customer_id", "=", "orders.customer_id")
            ->leftJoin("countries", "countries.code", "=", "customer_shippings.shipping_country")
            ->leftJoin("cities", "cities.id", "=", "customer_shippings.shipping_city")
            ->when($initial_date && $end_date, function ($query) use ($initial_date, $end_date) {
                return $query->whereBetween('orders.created_at', [$initial_date, $end_date]);
            })
            ->select(
                "customer_shippings.shipping_country",
                "countries.name as country",
                "countries.icon",
                "countries.code",
                "customer_shippings.shipping_city",
                "cities.name as city",
                "orders.*"
            )
            ->paginate();

        return view('orders.index', [
            'orders' => $orders,
            'countries' => Countries::orderBy("name", "asc")->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Order $order)
    {
        $categories = Categories::whereNull('parent_id')->get();

        $order_customer = Order::latest("orders.created_at")
            ->join("customer_shippings", "customer_shippings.customer_id", "=", "orders.customer_id")
            ->leftJoin("countries", "countries.code", "=", "customer_shippings.shipping_country")
            ->leftJoin("provinces", "provinces.id", "=", "customer_shippings.shipping_state")
            ->leftJoin("cities", "cities.id", "=", "customer_shippings.shipping_city")
            ->select("customer_shippings.*", "countries.name as country", "countries.icon", "countries.code", "cities.name as city", "provinces.name as province")
            ->where("orders.id", "=", $order->id)
            ->first();

        $order_billing = Order::latest("orders.created_at")
            ->join("customers", "customers.id", "=", "orders.customer_id")
            ->leftJoin("countries", DB::raw("countries.code collate utf8mb4_unicode_ci"), "=", "customers.billing_country")
            ->leftJoin("provinces", "provinces.id", "=", "customers.billing_state")
            ->leftJoin("cities", "cities.id", "=", "customers.billing_city")
            ->leftJoin('type_payments', 'type_payments.id', '=', 'orders.payment_method')
            ->select("customers.*", "countries.name as country", "countries.icon", "countries.code as code", "cities.name as city", "provinces.name as province", 'type_payments.name as payment')
            ->where("orders.id", "=", $order->id)
            ->first();

        return view('orders.edit', [
            'categories' => $categories,
            'customer' => Customer::where("id", '=', $order->customer_id)->first(),
            'countries' => Countries::orderBy("name", "asc")->get(),
            'order' => $order,
            'order_customer' => $order_customer,
            'order_billing' => $order_billing,
            'users' => User::get(),
            'order_products' => ProductOrder::where("order_id", $order->id)->get(),
            'order_notes' => OrderNote::where("order_id", $order->id)->latest()->get(),
            'notifys_types' => NotifysType::get(),
            'notifys_client' => NotifysClient::where("order_id", $order->id)->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Order $order)
    {
        $subTotal = 0;
        $discountTotal = 0;
        $shippingTotal = 0;
        $total = 0;
        $delivery_forecast = null;
        $list = [];

        if (!is_null($request->del)) {
            foreach ($request->del as $value) {
                ProductOrder::where("id", $value)->delete();
            }
        }

        $productOrder = ProductOrder::where("order_id", $order->id)->get();
        foreach ($productOrder as $key => $row) {
            $i = array_search($row->id, $request->idProduct);
            if ($i !== FALSE) {
                $current_delivery_forecast = $this->deliveryForecast($row->sku, $request->country);
                array_push($list, $current_delivery_forecast);
                $row->update([
                    'qty' => $request->qty[$i],
                    'delivery_forecast' => $current_delivery_forecast
                ]);
            }
            $subTotal += $row->price * $row->qty;
        }

        if (count($list) > 0) {
            sort($list);
            $delivery_forecast = $list[0];
        }

        $shipping = [];
        array_push($shipping, $data = [
            "shipping_country" => $request->country,
            "shipping_province" => $request->province
        ]);
        $shippingTotal = $this->shipping_costs($productOrder, $shipping);

        $total = $subTotal - $discountTotal + $shippingTotal;
        $order->update([
            'status' => $request->order_status,
            'user_id' => $request->order_user_id,
            'discount_total' => $discountTotal,
            'shipping_total' => $shippingTotal,
            'total' => $total,
            'delivery_fore_cast' => $delivery_forecast
        ]);

        $orderNote = new OrderNote;
        $orderNote->note = 'Usuario delegado ->' . ' ' . User::where("id", $request->order_user_id)->first()->name;
        $orderNote->user_id = Auth::id();
        $orderNote->order_id = $request->product_order_id;
        $orderNote->save();

        $customer_id = $order->customer_id;

        $customer_shipping = CustomerShipping::where("customer_id", $customer_id)->first();
        $customer_shipping->shipping_email = $request->email;
        $customer_shipping->shipping_first_name = $request->firstName;
        $customer_shipping->shipping_last_name = $request->lastName;
        $customer_shipping->shipping_postcode = $request->post_code;
        $customer_shipping->shipping_country = $request->country;
        $customer_shipping->shipping_address_1 = $request->address;
        $customer_shipping->shipping_city = $request->city;
        $customer_shipping->shipping_state = $request->province;
        $customer_shipping->shipping_company = $request->bussinesName;
        $customer_shipping->shipping_nif = $request->nif;
        $customer_shipping->shipping_observations = $request->observations;
        $customer_shipping->update([
            'shipping_email' => $request->email,
            'shipping_first_name' => $request->firstName,
            'shipping_last_name' => $request->lastName,
            'shipping_postcode' => $request->post_code,
            'shipping_country' => $request->country,
            'shipping_address_1' => $request->address,
            'shipping_city' => $request->city,
            'shipping_state' => $request->province,
            'shipping_company' => $request->bussinesName,
            'shipping_nif' => $request->nif,
            'shipping_observations' => $request->observations
        ]);

        $customer = Customer::where("id", $customer_id)->first();
        $customer->billing_first_name = $request->billing_first_name;
        $customer->billing_last_name = $request->billing_last_name;
        $customer->billing_company = $request->billing_company;
        $customer->billing_address_1 = $request->billing_address_1;
        $customer->billing_city = $request->billing_city;
        $customer->billing_state = $request->billing_state;
        $customer->billing_postcode = $request->billing_postcode;
        $customer->billing_country = $request->billing_country;
        $customer->billing_email = $request->billing_email;
        $customer->billing_phone = $request->billing_phone;
        $customer->billing_nif = $request->billing_nif;
        $customer->billing_observations = $request->billing_observations;
        $customer->update([
            'billing_first_name' => $request->billing_first_name,
            'billing_last_name' => $request->billing_last_name,
            'billing_company' => $request->billing_company,
            'billing_address_1' => $request->billing_address_1,
            'billing_city' => $request->billing_city,
            'billing_state' => $request->billing_state,
            'billing_postcode' => $request->billing_postcode,
            'billing_country' => $request->billing_country,
            'billing_email' => $request->billing_email,
            'billing_phone' => $request->billing_phone,
            'billing_nif' => $request->billing_nif,
            'billing_observations' => $request->billing_observations,
        ]);

        return redirect()->route('orders.edit', $order);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Order $order)
    {
        $order->delete();

        return back();
    }

    public function updateStatusRecibelo(Request $request)
    {
        $update = Order::findOrFail($request->internal_id);
        if ($request->package_status_id == 17 || $request->package_status_id == 7 || $request->package_status_id == 5 || $request->package_status_id == 3) {
            $update->status = 5;
        } else if ($request->package_status_id == 8) {
            $update->status = 6;
        }
        $update->save();

        return response()->json("paquete actualizado");
    }

    public function newOrderEcommerce(Request $request)
    {
        $order = new Order();
        if ($request->registered == 0) {
            $billing = $request->billing;
            $customer = Customer::updateOrCreate([
                'billing_email' => isset($request->client["billing_email"]) ? $request->client["billing_email"] : ''
            ], [
                'account_id' => isset($request->account['id']) ? $request->account['id'] : null,
                'billing_first_name' => isset($billing["billing_first_name"]) ? $billing["billing_first_name"] : '',
                'billing_last_name' => isset($billing["billing_last_name"]) ? $billing["billing_last_name"] : '',
                'billing_company' => isset($billing["billing_company"]) ? $billing["billing_company"] : '',
                'billing_address_1' => isset($billing["billing_address_1"]) ? $billing["billing_address_1"] : '',
                'billing_city' => isset($billing["billing_city"]) ? $billing["billing_city"] : '',
                'billing_state' => isset($billing["billing_state"]) ? $billing["billing_state"] : '',
                'billing_postcode' => isset($billing["billing_postcode"]) ? $billing["billing_postcode"] : '',
                'billing_country' => isset($billing["billing_country"]) ? $billing["billing_country"] : '',
                'billing_email' => isset($request->client["billing_email"]) ? $request->client["billing_email"] : '',
                'billing_phone' => isset($billing["billing_phone"]) ? $billing["billing_phone"] : '',
                'billing_nif' => isset($billing["billing_nif"]) ? $billing["billing_nif"] : '',
                'billing_observations' => isset($billing["billing_observations"]) ? $billing["billing_observations"] : '',
                'billing_equal_addresses' => isset($billing["billing_equal_addresses"]) ? $billing["billing_equal_addresses"] : '',
            ]);

            $order->customer_id = $customer->id;

            $shippings = $request->shipping;
            $shipping = CustomerShipping::updateOrCreate([
                'shipping_email' => isset($request->client["billing_email"]) ? $request->client["billing_email"] : ''
            ], [
                'customer_id' => $order->customer_id,
                'shipping_first_name' => isset($shippings["shipping_first_name"]) ? $shippings["shipping_first_name"] : '',
                'shipping_last_name' => isset($shippings["shipping_last_name"]) ? $shippings["shipping_last_name"] : '',
                'shipping_company' => isset($shippings["shipping_company"]) ? $shippings["shipping_company"] : '',
                'shipping_address_1' => isset($shippings["shipping_address_1"]) ? $shippings["shipping_address_1"] : '',
                'shipping_city' => isset($shippings["shipping_city"]) ? $shippings["shipping_city"] : '',
                'shipping_state' => isset($shippings["shipping_state"]) ? $shippings["shipping_state"] : '',
                'shipping_postcode' => isset($shippings["shipping_postcode"]) ? $shippings["shipping_postcode"] : '',
                'shipping_country' => isset($shippings["shipping_country"]) ? $shippings["shipping_country"] : '',
                'shipping_email' => isset($request->client["billing_email"]) ? $request->client["billing_email"] : '',
                'shipping_phone' => isset($shippings["shipping_phone"]) ? $shippings["shipping_phone"] : '',
                'shipping_nif' => isset($shippings["shipping_nif"]) ? $shippings["shipping_nif"] : '',
                'shipping_observations' => isset($shippings["shipping_observations"]) ? $shippings["shipping_observations"] : '',
                'shipping_equal_addresses' => isset($shippings["shipping_equal_addresses"]) ? $shippings["shipping_equal_addresses"] : '',
            ]);

            // Uncomment the following lines if you want to handle multiple shipping records - YG - 2025-06-20
            // foreach ($shippings as $key => $row) {
            // }

            $order->customers_shipping_id = $shipping->id;
        } else {
            $customer = json_decode(Customer::where("billing_email", $request->client["billing_email"])->first());
            if (isset($customer)) {
                $order->customer_id = $customer->id;
            } else {
                $order->customer_id = null;
            }

            $shipping = json_decode(CustomerShipping::where("shipping_email", $request->client["billing_email"])->first());
            if (isset($shipping)) {
                $order->customers_shipping_id = $shipping->id;
            } else {
                $order->customers_shipping_id = null;
            }
        }

        $orderStatus = new OrderStatus();
        $get_status_id = $orderStatus::where('id', $request->status)->first();
        $order->id = $order->get()->max('id') + 1;
        $order->status_id = $get_status_id->id;
        $order->shipping_method = $request->shipping_method;
        $order->payment_method = $request->payment["id"];
        $order->payment_method_title = $request->payment["payment"];
        $order->date_paid = $request->date_paid ?? null;
        $order->total = $request->total;
        $order->print_label = 0;
        $order->user_id = 2;

        $delivery_fore_cast = date('Y-m-d');
        $products = $request->data;
        $list = [];
        foreach ($products as $row) {
            $delivery_fore_cast = $this->deliveryForecast($row["sku"]);
            array_push($list, json_decode($delivery_fore_cast, true));
        }
        if (count($list) > 0) {
            sort($list);
            $delivery_forecast = date_create($list[count($list) - 1]);
            $delivery_forecast_end = date_create($list[count($list) - 1]);
            date_add($delivery_forecast_end, date_interval_create_from_date_string('3 days'));
            $order->start_delivery_fore_cast = $delivery_forecast;
            $order->end_delivery_fore_cast = $delivery_forecast_end;
        }
        $order->delivery_fore_cast = $delivery_fore_cast;

        $order->shipping_total = $request->gastosenvio;
        $order->discount_total = $request->descuentos;

        $agent = new Agent();
        if ($agent->isMobile()) {
            $deviceType = 'mobile';
        } elseif ($agent->isTablet()) {
            $deviceType = 'tablet';
        } else {
            $deviceType = 'desktop'; // Si no es móvil ni tablet, asumimos que es escritorio
        }

        $order->device_type = $deviceType;
        $order->save();

        $products = $request->data;
        foreach ($products as $row) {
            $delivery_fore_cast = $this->deliveryForecast($row["sku"]);
            $productOrder = ProductOrder::updateOrCreate([
                "order_id" => $order->id,
                "sku" => isset($row["sku"]) ? $row["sku"] : '',
            ], [
                "variations_id" => isset($row["variations_id"]) ? $row["variations_id"] : null,
                "qty" => intval(isset($row["quality"]) ? $row["quality"] : 0),
                "name" => isset($row["name"]) ? $row["name"] : '',
                "sku" => isset($row["sku"]) ? $row["sku"] : '',
                "order_id" => $order->id,
                "delivery_fore_cast" => $delivery_fore_cast,
                "image" => $row["images"],
                "price" => $row["precio"]
            ]);
        }

        $order_up = Order::updateOrCreate([
            "id" => $order->id,
        ], [
            "delivery_fore_cast" => $delivery_fore_cast,
        ]);

        // Create a new Request instance and pass the email
        $request = new Request(['email' => $request->client["billing_email"]]);
        $this->send_notify_confirm_order($request, $order->id);

        return json_encode($order->id);
    }

    public function newItemOrderEcommerce(Request $request)
    {
        $delivery_fore_cast = date('Y-m-d');
        $delivery_fore_cast = $this->deliveryForecast($request->sku);

        $productOrder = ProductOrder::updateOrCreate([
            "order_id" => $request->order_id,
            "sku" => isset($request->sku) ? $request->sku : ''
        ], [
            "variations_id" => isset($request->variations_id) ? $request->variations_id : null,
            "qty" => intval(isset($request->qty) ? $request->qty : 0),
            "name" => isset($request->name) ? $request->name : '',
            "sku" => isset($request->sku) ? $request->sku : '',
            "order_id" => $request->order_id,
            "delivery_fore_cast" => $delivery_fore_cast,
            "image" => $request->images,
            "price" => floatval(str_replace(",", ".", $request->price))
        ]);

        $order_up = Order::updateOrCreate([
            "id" => $request->order_id,
        ], [
            "delivery_fore_cast" => $delivery_fore_cast,
        ]);

        return redirect()->route('orders.edit', $request->order_id);
    }

    /***
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getDeliveryForecast(Request $request)
    {
        $delivery_forecast = null;
        $country = "ES";
        $format= 'short';

        $country = (isset($request->country) || $request->country != '') ? $request->country : $country;
        $format = (isset($request->format) || $request->format != '') ? $request->format : $format;
        $delivery_forecast = $this->deliveryForecast($request->sku, $country, $format);

        return response()->json($delivery_forecast);
    }

    /***
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deliveryForecast($sku = null, $country = "ES", $format = 'short')
    {
        $response = null;
        $term = 0;
        $supplier_stock = 0;
        $stock_local = 0;
        $delivery_place_out_stock = 0;
        $product = new Product();

        $sku = isset($_POST['sku']) ? $_POST['sku'] : $sku;
        $country = (isset($_POST['country']) && $_POST['country']!='') ? $_POST['country'] : $country;
        $format = (isset($_POST['format']) && $_POST['format']!='') ? $_POST['format'] : $format;

        $product_parent = json_decode(Product::where("sku", $sku)->first());

        if (isset($product_parent)) {
            $additionalField = new AdditionalField();
            $afield = $additionalField::where('id', $product_parent->additional_id)->first();
            $supplier_stock = $afield->supplier_stock;
            $delivery_place_out_stock = is_null($afield->delivery_place_out_stock) ? 0 : $afield->delivery_place_out_stock;

            $inventory = new Inventory();
            $inven = $inventory::where('sku', $sku)->first();
            $stock_local = is_null($inven->stock_local) ? 0 : $inven->stock_local;
            
            $brand_id = ($product::where('sku', $sku)->first())->brand_id;
            $supplier_id = ($product::where('sku', $sku)->first())->supplier_id;
        }

        $variation = Variation::where('sku', $sku)->first();

        if (isset($variation)) {
            $additionalField = new AdditionalField();
            $afield = $additionalField::where('id', $variation->additional_id)->first();
            $supplier_stock = $afield->supplier_stock;
            $delivery_place_out_stock = is_null($afield->delivery_place_out_stock) ? 0 : $afield->delivery_place_out_stock;

            $inventory = new Inventory();
            $inven = $inventory::where('id', $variation->inventory_id)->first();
            $stock_local = is_null($inven->stock_local) ? 0 : $inven->stock_local;

            $brand_id = ($product::where('sku', $variation->parent_sku)->first())->brand_id;
            $supplier_id = ($product::where('sku', $variation->parent_sku)->first())->supplier_id;
        }

        $suppliers_brands = new SuppliersBrands();
        $sb = $suppliers_brands::latest()
            ->select('delivery_day', 'end_delivery_day', 'delivery_day_2', 'end_delivery_day_2', 'delivery_day_3', 'end_delivery_day_3')
            ->groupBy('brand_id', 'supplier_id', 'country', 'delivery_day', 'end_delivery_day', 'delivery_day_2', 'end_delivery_day_2', 'delivery_day_3', 'end_delivery_day_3')
            ->having('brand_id', $brand_id)
            ->having('supplier_id', $supplier_id)
            ->having('country', $country)
            ->first();

        if (is_null($sb)) {
            $delivery_day = 1;
            $end_delivery_day = 2;
            $term = 4;
        } else {
            if ($stock_local > 0 && $supplier_stock > 0) {   // Plazo 1: Con stock y con stock en el proveedor.
                $delivery_day = $sb->delivery_day;
                $end_delivery_day = $sb->end_delivery_day;
                $term = $delivery_day;
            } elseif ($stock_local == 0 && $supplier_stock > 0) {  // Plazo 2: Sin stock y con stock en el proveedor.
                $delivery_day = $sb->delivery_day_2;
                $end_delivery_day = $sb->end_delivery_day_2;
                $term = $delivery_day;
            } elseif ($stock_local == 0 && $supplier_stock == 0) {  // Plazo 3: Nadie tiene stock.
                $delivery_day = $sb->delivery_day_3;
                $end_delivery_day = $sb->end_delivery_day_3;
                $term = $delivery_day;
            } elseif ($stock_local == 0 && $supplier_stock == 0 && $delivery_place_out_stock > 0) {  // Plazo 4: Nadie tiene stock y existe un plazo de entrega sin stock, se toma el plazo de entrega sin stock.
                $delivery_place_out_stock = $afield->delivery_place_out_stock;
                $term = $delivery_place_out_stock;
            }
        }

        $current_date = date('Y-m-d');

        if ($delivery_place_out_stock == 0) {
            $future_date = date('Y-m-d', strtotime($current_date . "+ {$term} days"));
            $rango = $end_delivery_day - $delivery_day;
        } elseif ($delivery_place_out_stock > 0) {
            $future_date = date('Y-m-d', strtotime($current_date . "+ {$delivery_place_out_stock} days"));
            $rango = 0;
        } else {
            $future_date = date('Y-m-d', strtotime($current_date . "+ {$term} days"));
            $rango = $end_delivery_day - $delivery_day;
        }

        $calendar = new Calendar();
        $feriados = $calendar::select('count(id) as dias')
            ->whereBetween('fecha', [$current_date, $future_date])
            ->orderBy('id', 'asc')
            ->count();
        if ($delivery_place_out_stock == 0) {
            $term = intval($term) + $feriados;
            $response = date('Y-m-d', strtotime($current_date . "+ {$term} days"));
        } elseif ($delivery_place_out_stock > 0) {
            $delivery_place_out_stock = intval($delivery_place_out_stock) + $feriados;
            $response = date('Y-m-d', strtotime($current_date . "+ {$delivery_place_out_stock} days"));
        }

        $sabados_domingos = 0;
        if ($delivery_place_out_stock == 0) {
            for ($i = 0; $i < $term; $i++) {
                $day = date('w', strtotime($response . "+ {$i} days"));
                if ($day == 6 || $day == 0) $sabados_domingos++;
            }
        } elseif ($delivery_place_out_stock > 0) {
            for ($i = 0; $i < $delivery_place_out_stock; $i++) {
                $day = date('w', strtotime($response . "+ {$i} days"));
                if ($day == 6 || $day == 0) $sabados_domingos++;
            }
        }

        if ($delivery_place_out_stock == 0) {
            $term = intval($term) + $sabados_domingos;
            $response = date('Y-m-d', strtotime($current_date . "+ {$term} days"));
        } elseif ($delivery_place_out_stock > 0) {
            $delivery_place_out_stock = intval($delivery_place_out_stock) + $sabados_domingos;
            $response = date('Y-m-d', strtotime($current_date . "+ {$delivery_place_out_stock} days"));
        }

        if (date('w', strtotime($response)) == 6) $response = date('Y-m-d', strtotime($response . "+ 2 days"));
        if (date('w', strtotime($response)) == 0) $response = date('Y-m-d', strtotime($response . "+ 1 days"));

        $additionalField = null;
        $inventory = null;
        $product = null;
        $suppliers_brands = null;

        $current_date = $response;
        if ($delivery_place_out_stock == 0) {
            $future_date = date('Y-m-d', strtotime($current_date . "+ {$rango} days"));
        } elseif ($delivery_place_out_stock > 0) {
            $future_date = date('Y-m-d', strtotime($current_date . "+ 2 days"));
        }

        if (date('w', strtotime($future_date)) == 6) $future_date = date('Y-m-d', strtotime($future_date . "+ 2 days"));
        if (date('w', strtotime($future_date)) == 0) $future_date = date('Y-m-d', strtotime($future_date . "+ 1 days"));

        setlocale(LC_TIME, 'es_ES.UTF-8', 'spanish');
        if ($format === 'custom') { //Recibelo
            $response = "Recíbelo del " . strftime("%d %B", strtotime($current_date)) . " al " . strftime("%d %B", strtotime($future_date));
        } elseif ($format === 'large') { //Largo
            $response = "Recíbelo del " . strftime("%d %b", strtotime($current_date)) . " al " . strftime("%d %b", strtotime($future_date));
        } elseif ($format === 'short') { //Corto
            $response = strftime("%d %b", strtotime($current_date)) . " al " . strftime("%d %b", strtotime($future_date));
        }

        return $response;
    }

    public function newOrder(Request $request)
    {
        $orderStatus = new OrderStatus();
        $get_status_id = $orderStatus::where('id', $request->status)->first();

        $order = new Order();
        $order->id = $order->get()->max('id') + 1;
        $order->status_id = $get_status_id->id;
        $order->shipping_method = $request->shipping_method;
        $order->payment_method = $request->payment;
        $order->total = $request->total;
        $order->print_label = 0;
        $order->user_id = 2;

        $order->save();

        return response($order);
    }
    public function getOrders()
    {
        $orders = Order::all();
        return response()->json($orders->load('products', 'customer'));
    }

    public function getOrdersClients($client_id)
    {
        $customer = Customer::where('account_id', $client_id)->first();
        if (!$customer) {
            return response()->json([]);
        }
        $orders = Order::where('orders.customer_id', $customer->id)->latest('orders.created_at')
            ->join('customer_shippings', 'customer_shippings.customer_id', '=', 'orders.customer_id')
            ->leftJoin('countries', 'countries.code', '=', 'customer_shippings.shipping_country')
            ->leftJoin('cities', 'cities.id', '=', 'customer_shippings.shipping_city')
            ->leftJoin('order_statuses', 'order_statuses.id', '=', 'orders.status_id')
            ->leftJoin('type_payments', 'type_payments.id', '=', 'orders.payment_method')
            ->select(
                'customer_shippings.shipping_country',
                'countries.name as country',
                'countries.icon',
                'countries.code',
                'order_statuses.name as status_name',
                'customer_shippings.shipping_city',
                'customer_shippings.shipping_state',
                'cities.name as city',
                'type_payments.name as payment',
                'orders.*',
            )
            ->get();
        return response()->json($orders->load('products', 'customer'));
    }

    public function getOrder($id)
    {
        $orders = Order::where('orders.id', $id)
            ->leftJoin('order_statuses', 'order_statuses.id', '=', 'orders.status_id')
            ->select('orders.*', 'order_statuses.name as status_name')
            ->firstOrFail();
        return response()->json($orders->load('products', 'customer'));
    }
    public function deleteOrder($id)
    {
        $order = Order::find($id);
        $order->products_orders()->delete();
        $order->customer()->delete();
        $order->delete();

        return '{ "status" : "Eliminado" }';
    }

    public function exportOrders(Request $request)
    {
        $initial_date = $request->get('init_date');
        $end_date = $request->get('end_date');

        $orders = Order::when($initial_date && $end_date, function ($query) use ($initial_date, $end_date) {
            return $query->whereBetween('created_at', [$initial_date, $end_date]);
        })->latest()->get();

        $date = Carbon::now()->format('Y') . '/' . Carbon::now()->format('m');

        $baseFileName = "Exportacion De Pedidos " .  Carbon::now()->format('Y') . "-" . Carbon::now()->format('m') . "-" . Carbon::now()->format('d');
        $fileName = $baseFileName . ".xlsx";
        $counter = 1;

        while (Storage::disk('public')->exists("exports/orders/{$fileName}")) {
            $fileName = $baseFileName . '-' . $counter . ".xlsx";
            $counter++;
        }

        $filePath = 'public/exports/orders/' . $fileName;

        // Guardar el archivo exportado en la carpeta temporal
        $exportPath = 'app/temp/' . $fileName;
        Excel::store(new OrderExport($orders), $exportPath);

        // Mover el archivo a la carpeta destino
        Storage::move($exportPath, $filePath);

        // Descargar el archivo desde la ruta especificada
        $export_log = new ExportLog;
        $export_log->type = "Pedidos";
        $export_log->file_name = $fileName;
        $export_log->quantity = count($orders);
        $export_log->save();

        return Storage::download($filePath, $fileName);
        return response()->download(storage_path($fileName));
    }

    public function getShippingAddress($id)
    {
        $customerShipping = CustomerShipping::findOrFail($id);
        return response()->json($customerShipping);
    }

    public function getCountriesAll()
    {
        $countries_all = Countries::all();
        return response()->json($countries_all);
    }
    public function getCountriesAllHtml()
    {
        $html = '';
        $countries_all = Countries::orderBy("name", "asc")->get();
        foreach ($countries_all as $row) {
            $html .= '<option value="' . $row["code"] . '">' . $row["name"] . '</option>';
        }
        return $html;
    }

    public function getCities($code)
    {
        $cities = City::where('code', 'like', $code)->orderBy('name', 'asc')->get();
        return response()->json($cities);
    }
    public function getCitiesHtml($code)
    {
        $html = '';
        $cities = City::where('code', 'like', $code)->orderBy('name', 'asc')->get();
        foreach ($cities as $row) {
            $html .= '<option value="' . $row["id"] . '">' . $row["name"] . '</option>';
        }
        return $html;
    }

    public function getProvinces($code)
    {
        $provinces = Province::where('code', 'like', $code)->orderBy('name', 'asc')->get();
        return response()->json($provinces);
    }

    public function getProvincesAll()
    {
        $provinces_all = Province::all();
        return response()->json($provinces_all);
    }
    public function getProvincesHtml($code)
    {
        $html = '';
        $provinces = Province::where('code', 'like', $code)->orderBy('name', 'asc')->get();
        foreach ($provinces as $row) {
            $html .= '<option value="' . $row["id"] . '">' . $row["name"] . '</option>';
        }
        return $html;
    }
    public function getProvincesZone($code)
    {
        $provinces = Province::latest("provinces.create_at")
            ->select(
                "provinces.id",
                "provinces.code",
                "provinces.name",
                "sz.name as shipping_zones_name",
                "sz.id as shipping_zones_id",
                "szl.exceptions"
            )
            ->join("shipping_zones as sz", "sz.province_id", "=", "provinces.id")
            ->join("shipping_zone_locations as szl", "szl.zone_id", "like", DB::raw("concat('%\"', sz.id, '\"%')"))
            ->join("shipping_zone_methods as szm", "szm.id", "=", "szl.zone_method_id")
            ->where("provinces.code", $code)
            ->where("szl.exceptions", "not like", DB::raw("concat('%\"', sz.id, '\"%')"))
            ->orderBy('provinces.name', 'asc')
            ->get();

        return response()->json($provinces);
    }

    /***
     * Response true or false exist zone location.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getShippingZoneLocation($shipping_state)
    {
        $response = false;
        $zoneLocation = ShippingZoneLocation::where('zone_id', 'LIKE', '%"'.$shipping_state.'"%')->first();
        if(isset($zoneLocation)) $response = true;

        return response()->json($response);
    }

    /***
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getShippingCosts(Request $request)
    {
        $shipping_costs = 0;
        $items = json_decode($request->items, true);
        $shipping = json_decode($request->shipping, true);
        $shipping_costs = $this->shipping_costs($items, $shipping);

        return response()->json($shipping_costs);
    }

    /***
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function shipping_costs($items, $shipping)
    {
        $shipping_costs = 0;
        $total_weight = 0;

        // Primero sumamos todos los pesos de los productos
        foreach ($items as $item) {
            if (isset($item["variations_id"])) {
                $product = Product::select("products.*", "variations.*", "inventories.precio_de_transporte")
                    ->leftJoin("variations", "variations.parent_sku", "=", "products.sku")
                    ->leftJoin("inventories", "inventories.id", "=", "variations.inventory_id")
                    ->where("products.sku", $item["sku"])
                    ->where("variations.id", $item["variations_id"])
                    ->first();
            } else {
                $product = Product::select("products.*", "inventories.*")
                    ->leftJoin("inventories", "inventories.sku", "=", "products.sku")
                    ->where("products.sku", $item["sku"])
                    ->first();
            }

            if (isset($product)) {
                $variation_weight = isset($product->weight) ? floatval($product->weight) : 0;
                $qty = isset($item["quality"]) ? floatval($item["quality"]) : (isset($item["qty"]) ? floatval($item["qty"]) : 1);
                $total_weight += $variation_weight * $qty;
            }
        }

        // Ahora calculamos el coste de envío usando el peso total
        foreach ($items as $item) {
            if (isset($item["variations_id"])) {
                $product = Product::select("products.*", "variations.*", "inventories.precio_de_transporte")
                    ->leftJoin("variations", "variations.parent_sku", "=", "products.sku")
                    ->leftJoin("inventories", "inventories.id", "=", "variations.inventory_id")
                    ->where("products.sku", $item["sku"])
                    ->where("variations.id", $item["variations_id"])
                    ->first();
            } else {
                $product = Product::select("products.*", "inventories.*")
                    ->leftJoin("inventories", "inventories.sku", "=", "products.sku")
                    ->where("products.sku", $item["sku"])
                    ->first();
            }

            if (isset($product)) {
                $precio_transporte = false;

                if (isset($product->precio_de_transporte)) {
                    if ($product->precio_de_transporte > 0) {
                        $precio_de_transporte = floatval(str_replace(",", ".", $product->precio_de_transporte));
                        $shipping_costs += $precio_de_transporte;
                        $precio_transporte = true;
                    }
                }

                if (!$precio_transporte) {
                    $prod = json_decode($product, true);
                    if (count($prod) > 0) {
                        $variation_shipping_class = is_null($product["shipping_class"]) ? "no-class" : $product["shipping_class"];

                        if ($variation_shipping_class != "envio-gratuito") {
                            // Usamos el peso total calculado antes
                            $shipping_zone_locations = ShippingZoneLocation::select(
                                "shipping_zone_locations.name as zona_envio",
                                "shipping_zone_methods.title as metodo",
                                "shipping_zones.name as region",
                                "shipping_zones.country_id",
                                "shipping_zones.province_id",
                                "shipping_rules.class_id",
                                "shipping_classes.class",
                                "shipping_rules.condition",
                                "shipping_conditions.name",
                                "shipping_rules.rango_min",
                                "shipping_rules.rango_max",
                                "shipping_rules.coste",
                                "shipping_rules.coste_unit"
                            )
                                ->join("shipping_zone_methods", "shipping_zone_methods.id", "=", "shipping_zone_locations.zone_method_id")
                                ->join("shipping_zones", DB::raw("json_extract(shipping_zone_locations.zone_id, '$[*]')"), "like", DB::raw("concat('%\"',shipping_zones.id,'\"%')"))
                                ->join("shipping_rules", "shipping_rules.method_id", "=", "shipping_zone_methods.id")
                                ->join("shipping_classes", "shipping_classes.id", "=", "shipping_rules.class_id")
                                ->join("shipping_conditions", "shipping_conditions.id", "=", "shipping_rules.condition")
                                ->where("shipping_zones.country_id", $shipping["shipping_country"])
                                ->where("shipping_zones.province_id", $shipping["shipping_state"])
                                ->get();

                            foreach ($shipping_zone_locations as $row) {
                                if ($row["class"] == $variation_shipping_class) {
                                    if ($variation_shipping_class == "no-class") {
                                        // Validamos por peso total
                                        if ((floatval($total_weight) >= floatval($row["rango_min"]))
                                            && (floatval($total_weight) < floatval($row["rango_max"]))
                                        ) {
                                            $shipping_costs = floatval($row["coste"]);
                                            break; // Evita sumar más de una vez por clase
                                        }
                                    } else {
                                        // Validamos por precio total del item
                                        $item_total = (isset($item["precio"]) ? floatval($item["precio"]) : 0) * (isset($item["quality"]) ? floatval($item["quality"]) : (isset($item["qty"]) ? floatval($item["qty"]) : 1));
                                        if (($item_total >= floatval($row["rango_min"]))
                                            && ($item_total < floatval($row["rango_max"]))
                                        ) {
                                            $shipping_costs = floatval($row["coste"]);
                                            break; // Evita sumar más de una vez por clase
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        return $shipping_costs;
    }

    /***
     * Get types payment planta-artificial-andudecor
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getTypesPayment(Request $request)
    {
        $typesPayment = TypePayment::where("active", 1)->orderBy('id', 'asc')->get();

        return json_encode($typesPayment);
    }

    /***
     * Get shipping customer.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getShippingCustomer(Request $request)
    {
        $customer = Customer::where("billing_email", $request->email)->first();
        $customer_shipping = CustomerShipping::where("shipping_email", $request->email)->first();
        $contact = Contact::where("email", $request->email)->first();

        return response()->json([
            "customer" => $customer,
            "customer_shipping" => $customer_shipping,
            "contact" => $contact
        ]);
    }

    /**
     * Send notifys order.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_notify_order(Request $request, $number_order = null)
    {
        $order = null;
        $number = null;
        $crm = env("APP_URL");

        $response = [
            "message" => "",
            "status" => false
        ];

        if (isset($number_order)) {
            $number = $number_order;
        } else {
            $number = $request->order;
        }

        $order = json_decode(json_encode($this->getOrder($number)))->original;
        $shipping_address = json_decode(json_encode($this->getShippingAddress($order->customers_shipping_id)))->original;
        $country = Countries::where("id", $order->customer->billing_country)->first();
        $state = Province::where("id", $order->customer->billing_state)->first();

        $data["nombrecliente"] = "{$order->customer->billing_first_name} {$order->customer->billing_last_name}";
        $data["numeropedido"] = "{$order->id}";
        $data["importetotal"] = $order->total;
        $data["metododepago"] = $order->payment_method_title;
        $data["fechapago"] = isset($order->date_paid) ? $order->date_paid : '';

        $data["direccionenvio"] = isset($shipping_address->shipping_address_1) ? $shipping_address->shipping_address_1 : '';
        $data["ciudad"] = isset($state->name) ? $state->name : '';
        $data["pais"] = isset($country->name) ? $country->name : '';

        $data["direccionfacturacion"] = $order->customer->billing_address_1;

        $productos = '';
        $productos .= '<table class="w-100 border mb-3">';
        foreach ($order->products as $row) {
            $productos .= '<tr>';
            $productos .= '<td class="text-nowrap" style="width: 30%;">';
            $productos .= '<img src="' . $crm . explode(",", trim($row->image ?? ""))[0] . '" class="img-fluid product-item" style="max-height: 100px !important;">';
            $productos .= '</td>';
            $productos .= '<td class="px-3" style="width: 70%;">';
            $productos .= '<table>';
            $productos .= '<tr><td>' . $row->name . '</td></tr>';
            $productos .= '<tr><td>Cantidad: ' . $row->qty . '</td></tr>';
            $productos .= '<tr><td>Precio: ' . $row->price . ' €</td></tr>';
            $productos .= '</table>';
            $productos .= '</td>';
            $productos .= '</tr>';
        }
        $productos .= '</table>';
        $data["productos"] = $productos;

        $importesin = floatval($order->total) - floatval($order->total_tax);
        $total_order = ($order->total + $order->shipping_total);
        $data["importesin"] = "{$importesin} €";
        $data["impuesto"] = isset($order->shipping_total) ? "{$order->shipping_total} €" : "0 €";
        $data["importetotal"] = isset($total_order) ? "{$total_order} €" : "0 €";
        if (isset($order->factura)) $data["factura"] = $order->factura;

        $notifysType = NotifysType::where("code", "PE")->first();
        if (isset($notifysType->template)) {
            $data["type"] = "template";
            $data["body"] = $notifysType->template;
        } else {
            $data["type"] = "html";
            $data["body"] = $notifysType->body;
        }

        $data["subject"] = "{$notifysType->name} {$number}";

        $recipient = $request->email;
        $mail = new NotifyOrder($data);
        $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_TRANSACTION');
        Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

        $response["message"] = "Mensaje enviado!";
        $response["status"] = true;

        return json_encode($response);
    }

    /**
     * Send notify confirm order.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_notify_confirm_order(Request $request, $number_order = null)
    {
        $order = null;
        $number = null;
        $crm = env("APP_URL");

        $response = [
            "message" => "",
            "status" => false
        ];

        if (isset($number_order)) {
            $number = $number_order;
        } else {
            $number = $request->order;
        }

        $order = json_decode(json_encode($this->getOrder($number)))->original;
        $shipping_address = json_decode(json_encode($this->getShippingAddress($order->customers_shipping_id)))->original;
        $country = Countries::where("code", $order->customer->billing_country)->first();
        $state = Province::where("id", $order->customer->billing_state)->first();

        $data["nombrecliente"] = "{$order->customer->billing_first_name} {$order->customer->billing_last_name}";
        $data["numeropedido"] = "{$order->id}";
        $data["importetotal"] = $order->total;
        $data["metododepago"] = $order->payment_method_title;
        $data["fechapago"] = isset($order->date_paid) ? $order->date_paid : '';

        $data["direccionenvio"] = isset($shipping_address->shipping_address_1) ? $shipping_address->shipping_address_1 : '';
        $data["ciudad"] = isset($country->name) ? $country->name : '';
        $data["pais"] = isset($state->name) ? $state->name : '';

        $data["direccionfacturacion"] = $order->customer->billing_address_1;

        $productos = '';
        $productos .= '<table class="w-100 border mb-3">';
        foreach ($order->products as $row) {
            $productos .= '<tr>';
            $productos .= '<td class="text-nowrap" style="width: 30%;">';
            $productos .= '<img src="' . $crm . explode(",", trim($row->image ?? ""))[0] . '" class="img-fluid product-item" style="max-height: 100px !important;">';
            $productos .= '</td>';
            $productos .= '<td class="px-3" style="width: 70%;">';
            $productos .= '<table>';
            $productos .= '<tr><td>' . $row->name . '</td></tr>';
            $productos .= '<tr><td>Cantidad: ' . $row->qty . '</td></tr>';
            $productos .= '<tr><td>Precio: ' . $row->price . ' €</td></tr>';
            $productos .= '</table>';
            $productos .= '</td>';
            $productos .= '</tr>';
        }
        $productos .= '</table>';
        $data["productos"] = $productos;

        $importesin = floatval($order->total) - floatval($order->total_tax);
        $total_order = ($order->total + $order->shipping_total);
        $data["importesin"] = "{$importesin} €";
        $data["impuesto"] = isset($order->shipping_total) ? "{$order->shipping_total} €" : "0 €";
        $data["importetotal"] = isset($order->total) ? "{$total_order} €" : "0 €";
        if (isset($order->factura)) $data["factura"] = $order->factura;

        $notifysType = NotifysType::where("code", "CP")->first();
        if (isset($notifysType->template)) {
            $data["type"] = "template";
            $data["body"] = $notifysType->template;
        } else {
            $data["type"] = "html";
            $data["body"] = $notifysType->body;
        }

        $data["subject"] = "{$notifysType->name} {$number}";

        $recipient = $request->email;
        $mail = new NotifyConfirmOrder($data);
        $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_TRANSACTION');
        Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

        $response["message"] = "Mensaje enviado!";
        $response["status"] = true;

        return json_encode($response);
    }

    /***
     * Update Status ID Order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateStatusId(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer|exists:orders,id',
            'status_id' => 'required|integer',
        ]);

        $order = Order::findOrFail($request->order_id);
        $order->status_id = $request->status_id;
        if (intval($request->status_id) === 2 && !$order->date_paid) {
            $order->date_paid = now();
        }
        if (intval($request->status_id) === 6 && !$order->date_completed) {
            $order->date_completed = now();
        }
        $order->save();

        return response()->json(['success' => true]);
    }

    /**
     * Print order as PDF
     *
     * @param  \App\Models\Order  $order
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function printOrder(Order $order, Request $request)
    {
        $internal = $request->get('internal', false);
        
        // Cargar datos del pedido
        $order->load(['customer', 'products', 'user', 'order_status']);
        
        // Obtener datos del cliente y envío
        $customer = Customer::where('id', $order->customer_id)->first();
        $customerShipping = CustomerShipping::where('customer_id', $order->customer_id)->first();
        $orderProducts = ProductOrder::where('order_id', $order->id)->get();
        $orderStatus = OrderStatus::where('id', $order->status_id)->first();
        $delegado = User::where('id', $order->user_id)->first();
        
        // Obtener información de país y ciudad
        $country = null;
        $city = null;
        if ($customerShipping) {
            $country = Countries::where('code', $customerShipping->shipping_country)->first();
            $city = City::where('id', $customerShipping->shipping_city)->first();
        }
        
        $data = [
            'order' => $order,
            'customer' => $customer,
            'customerShipping' => $customerShipping,
            'orderProducts' => $orderProducts,
            'orderStatus' => $orderStatus,
            'delegado' => $delegado,
            'country' => $country,
            'city' => $city,
            'internal' => $internal
        ];
        
        // Seleccionar template según el tipo
        $template = $internal ? 'orders.pdf.internal' : 'orders.pdf.external';
        
        // Generar PDF
        $pdf = Pdf::loadView($template, $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'pedido_' . $order->id . '_' . date('Y-m-d') . '.pdf';
        
        // return $pdf->download($filename);
        return $pdf->stream($filename, array('Attachment' => 0));
    }
}
