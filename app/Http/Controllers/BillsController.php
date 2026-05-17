<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductOrder;
use App\Models\Product;
use App\Models\Variation;
use App\Models\AdditionalField;
use App\Models\TypePayment;
use App\Models\Invoice;
use App\Models\Option;

use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Number;

class BillsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [];
        return view("bill.index", $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function json(Request $request)
    {
        $data = [];

        $initial_date = $request->init_date;
        $end_date = $request->end_date;
  
        $orders = Order::latest("orders.created_at")
            ->join("customer_shippings", "customer_shippings.customer_id", "=", "orders.customer_id")
            ->leftJoin("countries", "countries.code", "=", "customer_shippings.shipping_country")
            ->leftJoin("cities", "cities.id", "=", "customer_shippings.shipping_city")
            ->when($initial_date && $end_date, function ($query) use ($initial_date, $end_date) {
                return $query->whereBetween('created_at', [$initial_date, $end_date]);
            })
            ->select (
                "customer_shippings.shipping_email", 
                "customer_shippings.shipping_country", 
                "countries.name as country", 
                "countries.icon", 
                "countries.code", 
                "customer_shippings.shipping_city", 
                "cities.name as city", 
                "orders.id",
                "orders.date_paid",
                "orders.total_tax",
                "orders.total",
                "orders.payment_method_title",
                "orders.created_at",
                "payment_method",
            )
            ->orderBy("orders.id", "desc")
            ->get();

        foreach ($orders as $order)
        {
            $totalSIva = 0;
            $impuesto = 0;
            $invoice_number = "";

            $product_order = ProductOrder::where("order_id", $order->id)->get();
            foreach ($product_order as $po)
            {
                $product = Product::where("sku", $po->sku)->first();
                if (!is_null($po->variations_id)) 
                {
                    $variation = Variation::where("id", $po->variations_id)->first();
                    if (isset($variation))
                    {
                        $iva = 0;
                        $additional_field = AdditionalField::where("id", $variation->additional_id)->first();
                        if (isset($additional_field)) 
                        {
                            $iva = floatval(isset($additional_field->iva) ? floatval($additional_field->iva) : 0);
                            //$totalSIva += (intval($po->qty) * floatval($po->price)) / (1 + ($iva / 100));
                            $impuesto += (intval($po->qty) * floatval($po->price)) * ($iva / 100);
                            $totalSIva += (intval($po->qty) * floatval($po->price)) - $impuesto;
                        } else {
                            $totalSIva += ($po->qty * $po->price);
                        }
                    }
                }
                else
                {
                    $iva = floatval(isset($product->tax_class) ? floatval($product->tax_class) : 0);
                    //$totalSIva += (intval($po->qty) * floatval($po->price)) / (1 + ($iva / 100));
                    $impuesto += (intval($po->qty) * floatval($po->price)) * ($iva / 100);
                    $totalSIva += (intval($po->qty) * floatval($po->price)) - $impuesto;
                }
            }

            $typePayment = TypePayment::where("id", $order->payment_method)->first();
            if (isset($typePayment)) 
            {
                $invoice_code = $typePayment->invoice_code; 
                $payment_method_title = $typePayment->name; 
            }
            else 
            {
                $invoice_code = "";
                $payment_method_title = "";
            }

            $invoice = Invoice::orderBy("id", "desc")->first();
            if (isset($invoice)) 
            {
                $invoice_number = "{$invoice_code}-".str_pad(intval($invoice->number), 6, "0", STR_PAD_LEFT);
            }
            else
            {
                $options = Option::where("id", 1)->first();
                $invoice_number = "{$invoice_code}-".str_pad(intval($options->invoice_number), 6, "0", STR_PAD_LEFT);
            }

            $invoices = json_encode(Invoice::where("order", $order->id)->select("number", "file")->get());

            array_push($data, [
                "shipping_email" => $order->shipping_email, 
                "shipping_country" => $order->shipping_country, 
                "country" => $order->country, 
                "icon" => $order->icon, 
                "code" => $order->code, 
                "shipping_city" => $order->shipping_city, 
                "city" => $order->city, 
                "id" => $order->id,
                "date_paid" => $order->date_paid,
                "total_siva" => $totalSIva,
                "total_tax" => $impuesto,
                "total" => $order->total,
                "payment_method" => $order->payment_method,
                "payment_method_title" => $payment_method_title,
                "created_at" => $order->created_at,
                "invoice_number" => $invoice_number,
                "invoices" => $invoices,
            ]);
        }

        return response()->json([
            "data" => $data,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function number(Request $request)
    {
        $data = [];

        $payment_method = $request->payment_method;

        $typePayment = TypePayment::where("id", $payment_method)->first();
        if (isset($typePayment)) $invoice_code = $typePayment->invoice_code; else $invoice_code = "";

        $invoice = Invoice::orderBy("id", "desc")->first();
        if (isset($invoice)) 
        {
            $data["invoice_number"] = "{$invoice_code}-".str_pad(intval(explode("-", $invoice->number)[1])+1, 6, "0", STR_PAD_LEFT);
        }
        else
        {
            $options = Option::where("id", 1)->first();
            $data["invoice_number"] = "{$invoice_code}-".str_pad(intval($options->invoice_number), 6, "0", STR_PAD_LEFT);
        }

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data = $this->invoice_data($request->order_id, $request->invoice_number);

        if (!file_exists(public_path("invoices"))) mkdir(public_path("invoices"), 0700);

        $date = date("d").date("m").date("Y")."_".date("h").date("i");
        $name = "invoice_{$request->invoice_number}_{$date}.pdf";
        $path = public_path("invoices"."/{$name}");
        $data["crm"] = env('APP_URL');

        $pdf = pdf::loadView("bill.invoice", $data);
        $output = $pdf->output();
        file_put_contents($path, $output);

        $invoice = new Invoice;
        $invoice->number = $request->invoice_number;
        $invoice->order = $request->order_id;
        $invoice->file = $name;
        $invoice->save();

        return redirect()->route("bills.index");
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function invoice_data($id, $invoice_number)
    {
        $data = [];

        $invoice_number = "PP-000010";
        $data["invoice_number"] = $invoice_number;

        $order = Order::latest("orders.created_at")
            ->join("customer_shippings", "customer_shippings.customer_id", "=", "orders.customer_id")
            ->leftJoin("countries", "countries.code", "=", "customer_shippings.shipping_country")
            ->leftJoin("cities", "cities.id", "=", "customer_shippings.shipping_city")
            ->leftJoin("provinces", "provinces.id", "=", "customer_shippings.shipping_state")
            ->select (
                "customer_shippings.shipping_first_name", 
                "customer_shippings.shipping_last_name", 
                "customer_shippings.shipping_email", 
                "customer_shippings.shipping_address_1", 
                "customer_shippings.shipping_country", 
                "customer_shippings.shipping_city", 
                "customer_shippings.shipping_phone", 
                "customer_shippings.shipping_nif", 
                "customer_shippings.shipping_postcode",
                "countries.name as country", 
                "countries.icon", 
                "countries.code", 
                "cities.name as city", 
                "provinces.name as province", 
                "orders.id",
                "orders.date_paid",
                "orders.total_tax",
                "orders.total",
                "orders.payment_method_title",
                "orders.created_at",
                "payment_method",
            )
            ->where("orders.id", $id)
            ->first();

        $order = json_decode($order);
        $data["order"] = $order;

        if (isset($order))
        {
            $products = [];
            $totalSIva = 0;
            $impuesto = 0;

            $product_order = json_decode(ProductOrder::where("order_id", $order->id)->get());
            foreach ($product_order as $po)
            {
                $product = Product::where("sku", $po->sku)->first();
                if (!is_null($po->variations_id)) 
                {
                    $variation = Variation::where("id", $po->variations_id)->first();
                    if (isset($variation))
                    {
                        $iva = 0;
                        $additional_field = AdditionalField::where("id", $variation->additional_id)->first();
                        if (isset($additional_field)) 
                        {
                            $iva = floatval(isset($additional_field->iva) ? floatval($additional_field->iva) : 0);
                            $impuesto += (intval($po->qty) * floatval($po->price)) * ($iva / 100);
                            $totalSIva += (intval($po->qty) * floatval($po->price)) - $impuesto;
                        } else {
                            $totalSIva += ($po->qty * $po->price);
                        }
                    }
                }
                else
                {
                    $iva = floatval(isset($product->tax_class) ? floatval($product->tax_class) : 0);
                    $impuesto += (intval($po->qty) * floatval($po->price)) * ($iva / 100);
                    $totalSIva += (intval($po->qty) * floatval($po->price)) - $impuesto;
                }

                array_push($products, [
                    "image" => $po->image,
                    "sku" => $po->sku,
                    "name" => $po->name,
                    "qty" => $po->qty,
                    "priceSIva" => $totalSIva,
                    "impuesto" => $impuesto,
                    "price" => $po->price,
                    "iva" => $iva
                ]);
            }
        }
        
        $data["products"] = json_decode(json_encode($products));
        $data["logo"] = "logo.png";
        $options = Option::latest("options.id")
            ->select(
                "options.*",
                "countries.name as country",
                "provinces.name as province",
                "cities.name as city"
            )
            ->join("countries", "countries.code", "=", "options.country")
            ->join("provinces", "provinces.id", "=", "options.province")
            ->join("cities", "cities.id", "=", "options.city")
            
            ->where("options.id", 1)
            ->first();
        $data["options"] = json_decode($options);

        $data["date"] = date('m/d/Y');

        return $data;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $invoice_number = "PP-000010";
        $data = $this->invoice_data($id, $invoice_number);
        $data["crm"] = env("APP-URL");

        return view("bill.invoice", $data);
    }

    /**
    * Domnload file invoice.
    */
    public function download($file)
    {
        $path = public_path("invoices/".$file);

        return Response::download($path, $file, ['Content-Type: application/pdf']);
    }

    /**
    * List invoices.
    */
    public function invoices_list(Request $request)
    {
        $invoices = Invoice::where("order", $request->order_id)
            ->select("id", "number", "order", "file")
            ->get();

        return response()->json($invoices);
    }

    /**
    * Delete invoice.
    */
    public function destroy(Request $request)
    {   
        $response = FALSE;

        $bill = Invoice::where("id", $request->id)->first();
        if (isset($bill))
        {
            if (file_exists(public_path("invoices/".$bill->file))) unlink(public_path("invoices/".$bill->file));
            Invoice::where("id", $request->id)->delete();

            $response = TRUE;
        }

        return $response;
    }

}
