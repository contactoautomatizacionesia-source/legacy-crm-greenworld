<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

use App\Models\Order;
use App\Models\Customer;
use PDF;

class ManifiestoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $orders = Order::where('print_label', '0')->join('shippings', 'orders.id' , '=', 'shippings.order_id')->orderBy('order_id', 'desc')->get();
        $orders = Order::where('print_label', '0')
        ->join('customers', 'orders.customer_id', '=', 'customers.id')
        ->select('*', 'orders.id as order_id')
        ->get();
        
        return view('manifiestos.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function generarManifiesto($id)
    {
        // $woocommerce = new Client(
        //     'http://pruebas.dust2.gg',
        //     'ck_81a90cff8b306e1a7b2e71ea0b00fe0bb90dac33',
        //     'cs_a6071a754d056f8793ce4bfbf60a7803919f667a',
        //     [
        //     'timeout' => 240,
        //     'version' => 'wc/v3',
        //  //    'verify_ssl' => false
        //     ],
        // );
        $data = ['status' => 'impreso'];
        $result = $woocommerce->put('orders/'.$id, $data);
            if (! $result) {
                echo("❗Error al Generar el Manifiesto \n");
            } else {
                print("✔ Manifiesto Generado correctamente \n");
                // $order = Order::find($id);
                // $order->status = "Impreso";
                // $order->save();
                PDF::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);
                $customer = Shipping::where('order_id', $id )->first();
                $products = Product::where('order_id', $id )->get();

                // $pdf = PDF::loadHtml(ob_get_clean());
                // $pdf = PDF::loadView('manifiestos.pdf', compact('customer', 'products'));
                // return $pdf->download('manifiesto.pdf');

                return view('manifiestos.pdf',compact('customer', 'products'));
            }
    }

    // public function generarTodosManifiestos()
    // {
    //     ini_set('max_execution_time', 1200);
    //     // $woocommerce = new Client(
    //     //     'https://dust2.gg',
    //     //     'ck_478e84c7ccbd134153433e39b77eb922fddcb72d',
    //     //     'cs_fbb639f8a188712d48121b09573aa46320525b42',
    //     //     [
    //     //     'timeout' => 1200,
    //     //     'version' => 'wc/v3',
    //     //     'verify_ssl' => false
    //     //     ],
    //     // );
    //     $orders = Order::where('status', 'Pagado')->get();
    //     if (count($orders) >= 1) {
    //         foreach ($orders as $order) {
    //             if ($order->shipping_method == "Bluexpress") {
    //                 $curl = curl_init();
    //                   curl_setopt_array($curl, array(
    //                     CURLOPT_URL => 'https://api.enviame.io/api/s2/v2/companies/3869/deliveries/'.$order->id,
    //                     CURLOPT_RETURNTRANSFER => true,
    //                     CURLOPT_TIMEOUT => 120,
    //                     CURLOPT_FOLLOWLOCATION => true,
    //                     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //                     CURLOPT_CUSTOMREQUEST => 'GET',
    //                     CURLOPT_FAILONERROR => true,
    //                     CURLOPT_HTTPHEADER => array(
    //                       'Accept: application/json',
    //                       'api-key: 5040699d22f475172a18fbcab3dce423'
    //                     ),
    //                   ));
                      
    //                 $response = curl_exec($curl);
    //                 if (curl_errno($curl)) {
    //                     $error_msg = curl_error($curl);
    //                 }
    //                 if (!json_decode($response)) {
    //                     $order->status = 'Error API';
    //                     $order->print_label = 9;
    //                     $order->save();
    //                 }else {

    //                     $data = json_decode($response)->data;
    //                     if ($data->label->PDF != null) {
    //                         ConvertApi::setApiSecret('5iD05USuT9rdtMNK');
    //                         $result = ConvertApi::convert('jpg', ['File' => $data->label->PDF], 'pdf');
    //                         $result->saveFiles(public_path().'/labels/label_'.$order->id.'.jpg');
    //                     }else {
    //                         $order->status = 'Rechazado por Carrier';
    //                         $order->print_label = 10;
    //                         $order->save();
    //                     }
                        

    //                     $manifiestos[] = [
    //                         'id' => $order->id,
    //                         'status' => 'impreso'
    //                     ];
    //                     $history_orders_ids[] = [
    //                         'order_id' => $order->id
    //                     ];
    //                 }
    //             }else {
    //                 $manifiestos[] = [
    //                     'id' => $order->id,
    //                     'status' => 'impreso'
    //                 ];
    //                 $history_orders_ids[] = [
    //                     'order_id' => $order->id
    //                 ]; 
    //             }
                
    //         }
    //         $data = [
    //             'update' => $manifiestos
    //         ];

    //         $result = $woocommerce->post('orders/batch', $data);
    //         if (! $result) {
    //             echo("❗Error al Generar el Manifiesto \n");
    //         } else {
    //             print("✔ Manifiesto Generado correctamente \n");
    //         }
    
    //         PDF::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);
    //         $orders = Order::where('print_label', 0 )->join('shippings', 'orders.id', '=' , 'shippings.order_id')->get();
    
    //         $pdf = PDF::loadHtml(ob_get_clean());
    //         $pdf = PDF::loadView('manifiestos.all_manifiestos', compact('orders'));
    //         return $pdf->download('manifiesto_'.date('Y-m-d H:i:s').'.pdf');
    
    //         // return view('manifiestos.all_manifiestos',compact('orders'));
    //     }else {
    //         return redirect()->route('manifiestos.index');
    //     }
       

    // }

    public function generarTodosManifiestos()
    {
        // $orders = Order::where('status', 'Pagado')->get();
    
        // if ($orders->isEmpty()) {
        //     return redirect()->route('manifiestos.index');
        // }
    
        // $manifiestos = [];
        // $history_orders_ids = [];
    
        // foreach ($orders as $order) {
        //     // if ($order->shipping_method === 'Bluexpress') {
        //     //     // Simulamos la respuesta de la API
        //     // } else {
        //     //     $labelPdf = null;
        //     // }
        //     $labelPdf = 'manifiestos/pdf';
    
        //     if ($labelPdf !== null) {
        //         $dompdf = new Dompdf();
        //         $dompdf->loadHtml('<h1>Etiqueta</h1>');
        //         $dompdf->render();
        //         $output = $dompdf->output();
        //         file_put_contents(public_path() . '/labels/label_' . $order->id . '.pdf', $output);
        //     } else {
        //         $order->status = 'Rechazado por Carrier';
        //         $order->print_label = 10;
        //         $order->save();
        //     }
    
        //     $manifiestos[] = [
        //         'id' => $order->id,
        //         'status' => 'impreso'
        //     ];
    
        //     $history_orders_ids[] = [
        //         'order_id' => $order->id
        //     ];
        // }
    
        // $data = [
        //     'update' => $manifiestos
        // ];
    
        // Aquí puedes hacer lo que quieras con los datos de $manifiestos y $history_orders_ids
        
        // $orders = Order::join('customers', 'orders.customer_id', '=', 'customers.id')->latest('orders.id')->paginate(16);

        $orders = Order::where('print_label', 0)
        ->join('customers', 'orders.customer_id', '=', 'customers.id')
        ->select('*', 'orders.id as order_id')
        ->get();

        PDF::setOptions(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);
        // $orders = Order::where('print_label', 3 )->join('customers', 'orders.customer_id', '=' , 'customers.id')->get();

        $pdf = PDF::loadHtml(ob_get_clean());
        $pdf = PDF::loadView('manifiestos.all_manifiestos', compact('orders'));
        return $pdf->download('manifiesto_'.date('Y-m-d H:i:s').'.pdf');

        // return view('manifiestos.all_manifiestos', compact('orders'));
        
        // // Carga la vista como una cadena HTML
        // $html = view('manifiestos.pdf', compact('orders'))->render();
    
        // $dompdf = new Dompdf();
        // $dompdf->loadHtml($html);
    
        // // Renderiza el PDF
        // $dompdf->render();
    
        // // Descarga el archivo PDF generado
        // return $dompdf->stream('manifiestos.pdf');
    }

    public function excludeManifiesto(Request $request) {

        $ids = $request->selected_orders;
        foreach ($ids as $key => $id) {
            Order::where('id', $id)->update(['print_label' => '2']);
        }
        return response()->json(['success' => true]);
    
    }

}
