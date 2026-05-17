<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Supplier;
use App\Models\SuppliersBrands;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupplierController extends Controller
{

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $supplier_name = $request->name;
      $supplier_slug = $request->slug;

      $suppliers = Supplier::when($supplier_name, function ($query) use ($supplier_name) {
         return $query->where('name', 'LIKE', "%$supplier_name%");
      })
      ->when($supplier_slug, function ($query) use ($supplier_slug) {
         return $query->where('slug', 'LIKE', "%$supplier_slug%");
      })
      ->orderBy('name')
      ->latest()
      ->paginate(8);

      return view('suppliers.index', [
         'suppliers' => $suppliers,
      ]);
   }

   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function create()
   {
      return view('suppliers.create');
   }

   /**
    * Store a newly created resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $supplier = new Supplier;
      $supplier->name = $request->supplier_name;
      if ($request->slug == null) {
         $supplier->slug = Str::slug($request->supplier_name);
      }else{
         $supplier->slug = $request->supplier_slug;
      }
      $supplier->publish = $request->publish_supplier;
      $supplier->supplier_editor = $request->suppliers_editor;
      $supplier->save();

      return redirect()->route('suppliers.edit', $supplier);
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
   public function edit(Supplier $supplier)
   {
      $brands = SuppliersBrands::select("brands.*", "suppliers_brands.supplier_id")
         ->join("brands", "brands.id", "=", "suppliers_brands.brand_id")
         ->where("suppliers_brands.supplier_id", $supplier->id)
         ->groupBy('suppliers_brands.brand_id')
         ->paginate(10);

      $supplier_brands = SuppliersBrands::where("supplier_id", $supplier->id)->get();

      return view('suppliers.edit',[
         'supplier' => $supplier,
         'brands' => $brands,
         'supplier_brands' => $supplier_brands
      ]);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, Supplier $supplier)
   {
      $supplier->update([
         'name' => $request->supplier_name,
         'slug' => $request->supplier_slug,
         'supplier_editor' => $request->suppliers_editor,
         'publish' => $request->publish_supplier,
      ]);

      return redirect()->route('suppliers.edit', $supplier);
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy(Supplier $supplier)
   {
      $supplier->delete();

      return back();
   }

}
