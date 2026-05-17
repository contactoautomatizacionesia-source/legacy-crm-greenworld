<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\ExportLog;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\FromCollection;

class OrderExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $orders;

    public function __construct($orders)
    {
        $this->orders = $orders;
    }

    public function view(): View
    {
        $orders = $this->orders;
        return view('exports.ordersExport', compact('orders'));
    }
    
}
