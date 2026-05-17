<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\DeliveryDateBrand;
use App\Models\Country;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BrandImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $publish = ($row['publish'] == "si") ? 1 : 0;
        $slug = strtolower(Str::slug($row['name']));
        $brand = Brand::updateOrCreate([
            'name' => $row['name'],
            'slug' => $slug,
            'publish' => $publish,
        ]);

        $brand->save();

        $country = Country::where("code", $row["country"])->first();
        $visible = ($row['visible'] == "si") ? 1 : 0;

        $deliveryDate = new DeliveryDateBrand([
            'brand_id' => $brand->id,
            'country' => $country->code,
            'delivery_day' => $row['delivery_day'],
            'end_delivery_day' => $row['end_delivery_day'],
            'delivery_day_2' => $row['delivery_day_2'],
            'end_delivery_day_2' => $row['end_delivery_day_2'],
            'delivery_day_3' => $row['delivery_day_3'],
            'end_delivery_day_3' => $row['end_delivery_day_3'],
            'shipping_information' => $row['shipping_information'],
            'visible' => $visible,
            'restriction' => $row['restriction'],
        ]);

        $deliveryDate->save();

        return $brand;
    }
}
