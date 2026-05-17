<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Brand;
use App\Models\Product;
use App\Models\SuppliersBrands;
use App\Models\Country;
use App\Models\LogisticsGroup;

use App\Exports\SampleExport;
use App\Imports\BrandImport;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $brand_name = $request->name;
        $brand_slug = $request->slug;
        $brand_quantity = $request->show_brands_quantity;
        $brands = Brand::latest()
            ->select('brands.*', 'logistics_groups.name as logistic_group_name')
            ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
            ->where('brands.name', 'LIKE', "%$brand_name%")
            ->where('brands.slug', 'LIKE', "%$brand_slug%")
            ->orderBy('brands.name')
            ->paginate($brand_quantity);

        return view('brands.index', [
            'brands' => $brands,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('brands.create', [
            'logistic_groups' => LogisticsGroup::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $brand = new Brand;
        $brand->name = $request->name;
        if ($request->slug == null) {
            $brand->slug = Str::slug($request->name);
        } else {
            $brand->slug = $request->slug;
        }
        $brand->logistic_group = $request->logistic_group;
        $brand->publish = $request->publish;
        $brand->save();

        $brand_id = $brand->id;

        //Paises en marcas
        $countries = $request->countries;
        $brand_country_table = $request->brand_country_table;
        $delivery_day_table = $request->delivery_day_table;
        $end_delivery_day_table = $request->end_delivery_day_table;
        $delivery_day_2_table = $request->delivery_day_2_table;
        $end_delivery_day_2_table = $request->end_delivery_day_2_table;
        $delivery_day_3_table = $request->delivery_day_3_table;
        $end_delivery_day_3_table = $request->end_delivery_day_3_table;
        $shipping_information_table = $request->shipping_information_table;
        $restriction = $request->restriction;

        if ($request->brand_country_table) {
            foreach ($brand_country_table as $key => $country) {
                $brand_country = new SuppliersBrands;
                $brand_country->brand_id = $brand_id;
                $brand_country->country = $brand_country_table[$key];
                $brand_country->delivery_day = $delivery_day_table[$key];
                $brand_country->end_delivery_day = $end_delivery_day_table[$key];
                $brand_country->delivery_day_2 = $delivery_day_2_table[$key];
                $brand_country->end_delivery_day_2 = $end_delivery_day_2_table[$key];
                $brand_country->delivery_day_3 = $delivery_day_3_table[$key];
                $brand_country->end_delivery_day_3 = $end_delivery_day_3_table[$key];
                $brand_country->shipping_information = $shipping_information_table[$key];
                $brand_country->restrictions = $restriction[$key];
                $shipping_information_table = $request->shipping_information_table;
                $brand_country->save();
            }
        }

        return redirect()->route('brands.edit', $brand)->with('status', 'Marca creada correctamente');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Brand $brand)
    {
        $data = [
            'brand' => $brand,
            'countries' => SuppliersBrands::where('brand_id', $brand->id)->paginate(15),
            'logistic_groups' => LogisticsGroup::all(),
        ];

        return view('brands.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Brand $brand)
    {
        $publish = isset($request->publish) ? 1 : 0;

        $brand->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'logistic_group' => $request->logistic_group,
            'publish' => $publish,
        ]);

        if ($request->name) {
            $delivery_brand_ids = $request->delivery_brand_id;
            $country_brands = $request->brand_country_table;
            $delivery_day_table = $request->delivery_day_table;
            $end_delivery_day_table = $request->end_delivery_day_table;
            $delivery_day_2_table = $request->delivery_day_2_table;
            $end_delivery_day_2_table = $request->end_delivery_day_2_table;
            $delivery_day_3_table = $request->delivery_day_3_table;
            $end_delivery_day_3_table = $request->end_delivery_day_3_table;
            $shipping_information_table = $request->shipping_information_table;
            $restriction = $request->restriction;

            if ($country_brands) {
                foreach ($country_brands as $key => $country_id) {
                    $current_delivery_brand_id = $delivery_brand_ids[$key] ?? null;
                    $code = Country::where('id', $country_id)->first()->code;
                    SuppliersBrands::updateOrCreate(
                        [
                            'id' => $current_delivery_brand_id,
                            'brand_id' => $brand->id
                        ],
                        [
                            'brand_id' => $brand->id,
                            'country' => $code,
                            'delivery_day' => $delivery_day_table[$key] ?? null,
                            'end_delivery_day' => $end_delivery_day_table[$key] ?? null,
                            'delivery_day_2' => $delivery_day_2_table[$key] ?? null,
                            'end_delivery_day_2' => $end_delivery_day_2_table[$key] ?? null,
                            'delivery_day_3' => $delivery_day_3_table[$key] ?? null,
                            'end_delivery_day_3' => $end_delivery_day_3_table[$key] ?? null,
                            'shipping_information' => $shipping_information_table[$key] ?? null,
                            'restrictions' => $restriction[$key] ?? null
                        ]
                    );
                }
            }
        }

        return redirect()->route('brands.edit', $brand)->with('status', 'Marca actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Brand $brand)
    {
        $brand_country = SuppliersBrands::where('brand_id', $brand->id)->get();
        $brand_country->each->delete();
        $brand->delete();

        if (request()->ajax()) {
            session()->flash('status', 'Marca eliminada correctamente');
            return response()->json([
                'redirect' => route('brands.edit', $brand->brand_id)
            ]);
        }

        return back()->with('status', 'Marca eliminada correctamente');
    }

    /**
     * Get the product brand.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function obtenerPorMarca($id)
    {
        $productos = Product::where('brand_id', $id)->get();

        return response()->json($productos);
    }

    public function exportBrand()
    {
        return Excel::download(new SampleExport, 'Ejemplo Marcas Simples.csv');
    }

    public function importBrand(Request $request)
    {
        $file = $request->file('fileImport');
        Excel::import(new BrandImport, $file);

        return back();
    }

    public function updateStatus(Request $request, $id)
    {
        $brand = Brand::find($id);
        if (!$brand) {
            return response()->json(['error' => 'Marca no encontrada'], 404);
        }
        $brand->publish = $request->input('published');
        $brand->save();

        return response()->json(['message' => 'Estado de la marca actualizado correctamente']);
    }

    public function getBrand($ids)
    {
        $ids = explode(",", $ids);

        $brand = Product::latest("products.created_at")
            ->select('products.id as products_id',
                     'products.seo',
                     'brands.id as brands_id',
                     'brands.name as brands_name',
                     'logistics_groups.id as logistics_groups_id',
                     'logistics_groups.name as logistics_groups_name',
                     'suppliers.id as suppliers_id',
                     'suppliers.name as suppliers_name',
                     'categories.id as categories_id',
                     'categories.name as categories_name',
                     'categories.slug as categories_slug',
                     'cat2.id as cat2_id',
                     'cat2.name as cat2_name',
                     'cat2.slug as cat2_slug',
                     'cat1.id as cat1_id',
                     'cat1.name as cat1_name',
                     'cat1.slug as cat1_slug')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
            ->join('suppliers', 'suppliers.id', '=', 'products.supplier_id')
            ->join('categories', 'categories.id', '=', DB::raw("json_extract(replace(products.categories_id, '\"', ''), '$[0]')"))
            ->join('categories as cat2', 'cat2.id', '=', 'categories.parent_id')
            ->leftJoin('categories as cat1', 'cat1.id', '=', 'cat2.parent_id')
            ->whereIn('products.id', $ids)
            ->get();

        return response()->json($brand);
    }

    public function getBrands()
    {
        $brands = Brand::latest('brands.created_at')
            ->select(
                'brands.id', 
                'brands.name', 
                'logistics_groups.id as logistics_group_id',
                'logistics_groups.name as logistics_group_name'            )
            ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
            ->where('brands.publish', 1)
            ->orderBy('brands.name')
            ->get();

        return response()->json($brands);
    }

   public function getBrandsAll()
   {
      $brands = Brand::latest('brands.created_at')
            ->select(
                'suppliers.name as proveedor', 
                'brands.name as marca', 
                'countries.name as pais', 
                'suppliers_brands.delivery_day',
                'suppliers_brands.end_delivery_day',
                'suppliers_brands.delivery_day_2',
                'suppliers_brands.end_delivery_day_2',
                'suppliers_brands.delivery_day_3',
                'suppliers_brands.end_delivery_day_3',
                'suppliers_brands.shipping_information',
                DB::raw('IF(brands.publish=1, "si", "no")'),
                'suppliers_brands.restrictions',
                'logistics_groups.name as logistics_group_name'
            )
            ->join('suppliers_brands', 'suppliers_brands.brand_id', '=', 'brands.id')
            ->join('suppliers', 'suppliers.id', '=', 'suppliers_brands.supplier_id')
            ->join("countries", DB::raw("countries.code collate UTF8MB4_SPANISH_CI"), "=", "suppliers_brands.country")
            ->join('logistics_groups', 'logistics_groups.id', '=', 'brands.logistic_group')
            ->where('brands.publish', 1)
            ->get();

      return response()->json($brands);
   }

}
