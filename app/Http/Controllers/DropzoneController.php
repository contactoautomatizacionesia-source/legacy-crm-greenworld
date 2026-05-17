<?php

namespace App\Http\Controllers;

use App\Models\ShippingClass;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class DropzoneController extends Controller
{
   /**
    * Generate image upload view
    *
    * @return void
    */
   public function index(): View
   {
      return view('dropzone');
   }

   /**
    * Image upload code
    *
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request): JsonResponse
   {
    $file = $request->file('file');

    $fileName = time().'.'.$file->extension();
    $file->move(public_path('uploads'), $fileName);

    $newFile = public_path('uploads') . "/". $fileName;

    // Si viene el campo replace_rules, eliminamos las reglas existentes del método
    if ($request->has('replace_rules') && $request->replace_rules) {
       // Suponiendo que tienes un modelo ShippingRule relacionado con method_id
       \App\Models\ShippingRule::where('method_id', $request->method_id)->delete();
    }

    $linea = 0;
    $fOpen = fopen($newFile, "r");
    $delimiter = strpos(file_get_contents($newFile), ';') !== false ? ';' : ',';
    while (($datos = fgetcsv($fOpen, 0, $delimiter)) == true) {
       $num = count($datos);

       if ($linea > 0) {
        $shippingClass = ShippingClass::where("slug", "like", "%".trim($datos[0])."%")->first();
        if ($shippingClass) {
            $class_id = $shippingClass->id;
        } else {
            $class_id = null;
        }
        $shippingZoneMethod = [
           "method_id" => $request->method_id,
           "class_id" => $class_id,
           "condition" => $datos[1],
           "rango_min" => $datos[2],
           "rango_max" => $datos[3],
           "coste" => $datos[4],
           "coste_unit" => $datos[5]
        ];

        $src = new ShippingRuleController();
        $src->new($shippingZoneMethod);
       }

       $linea++;
    }
    fclose($fOpen);

    return redirect("shippingzonemethods/".$request->method_id."/edit?")->with('status', 'Archivo importado satisfactoriamente! ');
   }

   /**
    * Image delete code
    *
    * @return void
    */
   public function delete(Request $request)
   {
      $image = $request->file('file');

      $imageName = time().'.'.$image->extension();
      $image->delete(public_path('uploads') . $imageName);

      return true;
   }


}
