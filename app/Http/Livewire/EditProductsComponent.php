<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Product;

class EditProductsComponent extends Component
{

    public function render()
    {
        $product = Product::findOrFail(2);
        return view('livewire.edit-products-component', compact('product'));
    }

    public function edit() {
        $product = Product::findOrFail(2);
        $product->name = 'Angel La Para';
        
        return redirect()->route('products.edit', 2);
    }
}
