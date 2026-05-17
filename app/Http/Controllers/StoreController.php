<?php

namespace App\Http\Controllers;

use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\CoinsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;

use App\Models\Coupon;

use Illuminate\Http\Request;

class StoreController extends Controller
{
   /**
    * The get methods controller.
    * 
    */
   public function get_controller()
   {
      $data = [];

      $data["options"] = json_decode((new ContactController())->getOptions(1), true);
      $newletter = $data["options"]["suscriber_newletter"];
      if ($newletter===NULL)
      {
         $data["newletter"] = [
            "status" => 0,
            "coupon" => NULL,
            "template" => NULL
         ];
         $data["coupon"] = NULL;
      }
      else
      {
         $data["newletter"] = json_decode($newletter, true);
         $newl = json_decode($newletter);
         $coupon = Coupon::where("id", $newl->coupon)->first();
         $data["coupon"] = json_decode($coupon, true);
      }

      $data["languages"] = json_decode((new LanguagesController())->getLanguages(), true);
      $data["coins"] = json_decode((new CoinsController())->getCoins(), true);
      $data["categories"] = json_decode(json_encode((new CategoriesController())->getCategories()), true);

      return response()->json($data);
   }

   /**
    * The get methods home.
    * 
    */
   public function get_home(Request $request)
   {
      $data = [];
      $rand = null;

      $productController = new ProductController();
      $data["max"] = $productController->getMax();

      // if($data["max"] > 0) $rand = random_int(1, $data["max"]-10);
      // $data["banner"] = json_decode($productController->getBanner($rand), true);
      // if($data["max"] > 0) $rand = random_int(1, $data["max"]-10);
      // $data["featuredProducts"] = json_decode($productController->getFeaturedProducts($request, $rand), true);
      // if($data["max"] > 0) $rand = random_int(1, $data["max"]-10);
      // $data["weeklyBestDeals"] = json_decode($productController->getWeeklyBestDeals($rand), true);
      // if($data["max"] > 0) $rand = random_int(1, $data["max"]-10);
      // $data["newProducts"] = json_decode($productController->getNewProducts($rand), true);
      // if($data["max"] > 0) $rand = random_int(1, $data["max"]-10);
      // $data["browserRecentPost"] = json_decode($productController->getBrowserRecentPost($rand), true);

      $productController = null;

      return response()->json($data);
   }
}
