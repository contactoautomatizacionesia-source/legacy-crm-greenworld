<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;

class FilterProductsComponent extends Component
{


    public function render()
    {
        return view('livewire.filter-products-component',[
            'products' => Product::all(),
        ]);

    }
}
