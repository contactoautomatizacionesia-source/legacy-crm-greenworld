<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Attribute;
use App\Models\AttributeValue;

class EditSelectComponent extends Component
{

    public $attribute, $attribute_value;
    public $attributes = [], $attribute_values = [];

    public function mount()
    {
        $this->attributes = Attribute::all();
        $this->attribute_values = AttributeValue::all();
    }

    public function updatedattribute($value)
    {
        $this->attribute_values = AttributeValue::where('attribute_id', 1)->get();
        $this->attribute_values = $this->attribute_values->first()->id ?? null;
    }

    public function render()
    {
        return view('livewire.edit-select-component');
    }
}
