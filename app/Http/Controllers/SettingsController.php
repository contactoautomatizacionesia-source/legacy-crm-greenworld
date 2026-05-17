<?php

namespace App\Http\Controllers;

use App\Http\Controllers\CountriesController;

use App\Models\City;
use App\Models\Province;
use App\Models\Option;
use App\Models\TypePayment;
use App\Models\Categories;
use App\Models\Template;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\OptionsHome;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\languajes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index() {
      $data = [];

      $data['__lan'] = [
         'es' => [
            "Suscribete a nuestra newsletter y consigue",
            "de descuento en tu próxima compra.",
            "Además te pondremos al día en ofertas, descuentos y consejos.",
         ],
         'en' => [
            "Subscribe to our newsletter and get",
            "discount on your next purchase.",
            "We will also keep you up to date on offers, discounts and tips.",
         ],
         'de' => [
            "Abonnieren Sie unseren Newsletter und erhalten Sie",
            "rabatt auf Ihren nächsten Einkauf.",
            "Wir halten Sie auch über Angebote, Rabatte und Ratschläge auf dem Laufenden.",
         ],
         'fr' => [
            "Abonnez-vous à notre newsletter et obtenez",
            "une réduction sur votre prochain achat.",
            "Nous vous tiendrons également au courant des offres, des réductions et des conseils.",
         ],
         'it' => [
            "Iscriviti alla nostra newsletter e ricevi",
            "uno sconto sul tuo prossimo acquisto.",
            "Ti terremo anche aggiornato su offerte, sconti e consigli.",
         ],
         'pt' => [
            "Inscreva-se na nossa newsletter e receba",
            "um desconto na sua próxima compra.",
            "Nós também o manteremos atualizado sobre ofertas, descontos e dicas.",
         ],
      ];

      $options = json_decode(Option::where("active", 1)->first());
      $data["options"] = $options;

      if ($options->suscriber_newletter!==null) {
         $data["suscriber_newletter"] = json_decode($options->suscriber_newletter, true);
      } else {
         // type = percentage, amount
         $suscriber_newletter = json_encode([
            "status" => 0,
            "coupon" => null,
            "template" => null,
            "send_conditions" => 'policies_/legal_notice_conditions_use',
            "privacy_policy" => 'policies_/privacy_policy',
            "texts" => "",
         ], true);

         $data["suscriber_newletter"] = json_decode($suscriber_newletter);
      }

      $data["sales_rules"] = json_decode($options->sales_rules);
      $data["languajes"] = json_decode(languajes::get());
      $data["coupons"] = json_decode(Coupon::get());
      $data["templates"] = json_decode(Template::where("type", "transactional")->get());
      $data["categories"] = json_decode(Categories::get());
      $data["countries"] = json_decode(json_encode((new CountriesController())->getCountries(), JSON_UNESCAPED_UNICODE));
      $data["provinces"] = json_decode(Province::where("code", "like", "%{$data["options"]->country}%")->orderBy("name", "asc")->get());
      
      $data["cities"] = json_decode(City::select("cities.*")
         ->where("code", "like", "%{$data["options"]->country}%")
         ->orderBy("name", "asc")
         ->get()
      );
      $data["products"] = Product::latest()
         ->select("id", "sku", "name")
         ->where("publish", 1)
         ->get();
      $data["suppliers"] = Supplier::latest()
         ->select("id", "slug", "name")
         ->where("publish", 1)
         ->get();
      $data["brands"] = Brand::latest()
         ->select("id", "slug", "name")
         ->where("publish", 1)
         ->get();

      $data["type_payments"] = TypePayment::all();

      return view('settings.index', $data);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, $id) {
      if ($request->options === "general-options") {
         Option::where("id", $id)->update([
            "active" => $request->active === "on" ? 1 : 0,
            "company_name" => $request->company_name,
            "email" => $request->email,
            "telephone" => $request->telephone,
            "whatsapp" => $request->whatsapp,
            "country" => $request->country,
            "province" => $request->province,
            "city" => $request->city,
            "address" => $request->address,
            "postal_code" => $request->postal_code,
            "banking_entity" => $request->banking_entity,
            "account_number" => $request->account_number,
            "postal_code" => $request->postal_code,
            "facebook" => $request->facebook,
            "x" => $request->x,
            "instagram" => $request->instagram,
            "linkedin" => $request->linkedin,
            "youtube" => $request->youtube,
            "type_management_stock" => $request->type_management_stock,
            "invoice_number" => $request->invoice_number,
         ]);
      }

      if ($request->options === "config-pages")
      {
         foreach($request->id as $key => $id)
         {
            $options = [];

            if ($id == 1) {
               $options = [ // 1.- Card debit of credit.
                  "card_test" => $request->card_test === "on" ?1:0,
                  "card_url_test" => $request->card_url_test,
                  "card_url_prod" => $request->card_url_prod,
                  "card_code_fuc" => $request->card_code_fuc,
                  "card_terminal_number" => $request->card_terminal_number,
                  "card_secret_key" => $request->card_secret_key,
               ];
            } elseif ($id == 2) {
               $options = [ // 2.- Paypal.
                  "paypal_test" => $request->paypal_test === "on" ?1:0,
                  "paypal_deadlines" => $request->paypal_deadlines === "on" ?1:0,
                  "paypal_id_user" => $request->paypal_id_user,
                  "paypal_key" => $request->paypal_key,
                  "paypal_comission" => $request->paypal_comission,
               ];
            } elseif ($id == 3) {
               $options = [ // 3.- Transferencia bancaria.
                  "national_bank_1" => $request->national_bank_1,
                  "national_account_1" => $request->national_account_1,
                  "national_bank_2" => $request->national_bank_2,
                  "national_account_2" => $request->national_account_2,
                  "international_bank" => $request->international_bank,
                  "international_account" => $request->international_account,
               ];
            } elseif ($id == 4) {
               $options = [ // 4.- Contrareembolso.
                  "cashondelivery_comission_minimun" => $request->cashondelivery_comission_minimun,
                  "cashondelivery_comission_maximun" => $request->cashondelivery_comission_maximun,
               ];
            } elseif ($id == 5) {
               $options = [ // 5.- Bizum.
                  "bizum_test" => $request->bizum_test === "on" ?1:0,
                  "bizum_code_fuc" => $request->bizum_code_fuc,
                  "bizum_terminal_number" => $request->bizum_terminal_number,
                  "bizum_secret_key" => $request->bizum_secret_key,
               ];
            } elseif ($id == 6) {
               $options = [ // 6.- Google pay.
                  "google_pay_test" => $request->google_pay_test === "on" ?1:0,
                  "google_pay_code_fuc" => $request->google_pay_code_fuc,
                  "google_pay_terminal_number" => $request->google_pay_terminal_number,
                  "google_pay_secret_key" => $request->google_pay_secret_key,
                  "google_pay_trade_code" => $request->google_pay_trade_code,
               ];
            }

            TypePayment::where("id", $id)->update([
               "name" => $request->name[$key],
               "invoice_code" => $request->invoice_code[$key],
               "options" => json_encode($options),
               "active" => (isset($_POST["active".$id])) ? (($_POST["active".$id] === "on") ? 1 : 0) : 0
            ]);
         }
      }

      if ($request->options === "notif-topbar")
      {
         Option::where("id", $id)->update([
            "notif_toolbar_status" => $request->notif_toolbar_status==='NULL' ? NULL : $request->notif_toolbar_status,
            "notif_toolbar_text" => $request->notif_toolbar_text
         ]);
      }

      if ($request->options === "category-rules")
      {
         $sales_rules = [];

         $sales_rules["categories"] = [
            "list" => $request->categories_rules,
            "minimum_spending" => $request->minimum_spending,
            "avoid_coupons" => $request->avoid_coupons,
            "products_rules" => $request->products_rules,
            "supplires_rules" => $request->supplires_rules
         ];

         $sales_rules["brands"] = [
            "list" => $request->brands_rules,
            "minimum_spending" => $request->minimum_spending_brand,
            "avoid_coupons" => $request->avoid_coupons_brand,
            "products_rules" => $request->brand_products_rules,
            "supplires_rules" => $request->brand_supplires_rules
         ];

         Option::where("id", $id)->update([
            "sales_rules" => json_encode($sales_rules)
         ]);
      }

      if ($request->options === "suscriber-newletter")
      {
         $languajes = json_decode(languajes::get());
         $lan__ = [];
         foreach($languajes as $key => $lan) {
            $lan__ = array_merge($lan__, ["{$lan->code}" => [
               $_REQUEST["subscribe_newsletter_{$lan->code}_1"],
               $_REQUEST["subscribe_newsletter_{$lan->code}_2"],
               $_REQUEST["subscribe_newsletter_{$lan->code}_3"],
            ]]);
         }

         $suscriber_newletter = [
            "status" => $request->suscriber_newletter_status,
            "coupon" => $request->suscriber_newletter_coupon,
            "template" => $request->suscriber_newletter_template,
            "send_conditions" => $request->send_conditions,
            "privacy_policy" => $request->privacy_policy,
            "texts" => $lan__
         ];

         Option::where("id", $id)->update([
            "suscriber_newletter" => json_encode($suscriber_newletter)
         ]);
      }

      return redirect()->route('settings.index')->with("option", $request->options);
   }

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function home(Request $request)
   {
      $data = [];
      $data["operation"] = "new";

      $data["products"] = Product::get();
      $data["banner"] = OptionsHome::where("type", "banner")->first();
      $data["featured"] = OptionsHome::where("type", "featured")->first();

      $data["brands"] = Brand::get();
      $data["featured_brands"] = OptionsHome::where("type", "featured_brands")->first();

      return view('settings.home', $data);
   }

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      /** BANNER */
      if ($request->option === "banner") {
         $files = $_FILES;

         if(!file_exists(public_path("config_home"))) {
            mkdir(public_path("config_home"), 0777);
         }

         $banner = OptionsHome::where("type", "banner")->first();
         $images = json_decode($banner->images, true);
         $image1 = $images["image1"];
         $image2 = $images["image2"];
         $image3 = $images["image3"];

         if ($files["image1"]["name"] == "") {
            $images["image1"] = $image1;
            $images["image1"]["url"] = isset($request->url_banner_1) ? $request->url_banner_1 : null;
         } else {
            $images["image1"] = [
               "name" => $files["image1"]["name"],
               "full_path" => $files["image1"]["full_path"],
               "type" => $files["image1"]["type"],
               "image_name" =>  "banner_image_1.".explode('/', $files['image1']['type'])[1],
               "image" => "config_home/banner_image_1.".explode('/', $files['image1']['type'])[1],
               "path" => public_path("config_home"),
               "url" => isset($request->url_banner_1) ? $request->url_banner_1 : null
            ];
         }

         if ($files["image2"]["name"] == "") {
            $images["image2"] = $image2;
            $images["image2"]["url"] = isset($request->url_banner_2) ? $request->url_banner_2 : null;
         } else {
            $images["image2"] = [
               "name" => $files["image2"]["name"]!="" ? $files["image2"]["name"] : null,
               "full_path" => $files["image2"]["full_path"]!="" ? $files["image2"]["full_path"] : null,
               "type" => $files["image2"]["type"]!="" ? $files["image2"]["type"] : null,
               "image_name" => $files["image2"]['type']!="" ? "banner_image_2.".explode('/', $files['image2']['type'])[1] : null,
               "image" => $files["image2"]['type']!="" ? "config_home/banner_image_2.".explode('/', $files['image2']['type'])[1] : null,
               "path" => $files["image2"]!="" ? public_path("config_home") : null,
               "url" => isset($request->url_banner_2) ? $request->url_banner_2 : null
            ];
         }

         if ($files["image3"]["name"] == "") {
            $images["image3"] = $image3;
            $images["image3"]["url"] = isset($request->url_banner_3) ? $request->url_banner_3 : null;
         } else {
            $images["image3"] = [
               "name" => $files["image3"]["name"]!="" ? $files["image3"]["name"] : null,
               "full_path" => $files["image3"]["full_path"]!="" ? $files["image3"]["full_path"] : null,
               "type" => $files["image3"]["type"]!="" ? $files["image3"]["type"] : null,
               "image_name" => $files["image3"]['type']!="" ? "banner_image_3.".explode('/', $files['image3']['type'])[1] : null,
               "image" => $files["image3"]['type']!="" ? "config_home/banner_image_3.".explode('/', $files['image3']['type'])[1] : null,
               "path" => $files["image3"]!="" ? public_path("config_home") : null,
               "url" => isset($request->url_banner_3) ? $request->url_banner_3 : null
            ];
         }

         $optionsHome = OptionsHome::updateOrCreate([
            'id' => $request->id_banner
         ],[
            'type' => $request->type_banner,
            'title' => $request->title_banner,
            'products' => null, //json_encode($request->products),
            'images' => json_encode($images),
         ]);

         move_uploaded_file($files["image1"]["tmp_name"], public_path($images['image1']['image']));
         move_uploaded_file($files["image2"]["tmp_name"], public_path($images["image2"]["image"]));
         move_uploaded_file($files["image3"]["tmp_name"], public_path($images["image3"]["image"]));
      }

      /** DESTACADOS */
      if ($request->option === "featured") {
         $optionsHome = OptionsHome::updateOrCreate([
            'id' => $request->id_featured
         ],[
            'type' => $request->type_featured,
            'title' => $request->title_featured,
            'products' => json_encode($request->products_featured)
         ]);
      }

      /** MARCAS DESTACADOS */
      if ($request->option === "featured_brands") {
         $optionsHome = OptionsHome::updateOrCreate([
            'id' => $request->id_featured_brands
         ],[
            'type' => $request->type_featured_brands,
            'title' => $request->title_featured_brands,
            'products' => json_encode($request->featured_brands)
         ]);
      }

      return redirect('settings/home');
   }

   /**
    * API get config banner.
    *
    * @return \Illuminate\Http\Response
    */
   public function getConfigBanner(Request $request)
   {
      return response()->json(OptionsHome::where("type", "banner")->first());
   }

   /**
    * API get config featured.
    *
    * @return \Illuminate\Http\Response
    */
   public function getConfigFeatured(Request $request)
   {
        $response = [];

        $optionsHome = OptionsHome::where("type", "featured")->first();
        if (!$optionsHome) return $response;

        $ids = collect(json_decode($optionsHome->products))->map(fn($id) => intval($id))->toArray();

        $products = Product::latest('products.created_at')
            ->select('id', 'name', 'seo', 'short_description', 'sku', 'product_type', 'images')
            ->where("publish", 1)
            ->whereIn("id", $ids)
            ->get();

        $skus = $products->pluck('sku')->toArray();

        // Obtener precios para productos simples
        $simplePrices = DB::table('products')
            ->select('products.sku', 'inventories.regular_price', 'inventories.sale_price')
            ->leftJoin('inventories', 'inventories.sku', '=', 'products.sku')
            ->whereIn('products.sku', $skus)
            ->get()
            ->keyBy('sku');

        // Obtener precios para productos variables
        $variablePrices = DB::table('products')
            ->select('products.sku', 'inventories.regular_price', 'inventories.sale_price')
            ->leftJoin('variations', 'variations.parent_sku', '=', 'products.sku')
            ->leftJoin('inventories', 'inventories.id', '=', 'variations.inventory_id')
            ->whereIn('products.sku', $skus)
            ->orderByRaw("cast(inventories.regular_price as float) asc")
            ->get()
            ->keyBy('sku');

        foreach ($products as $item) {
            $sale_price = 0;
            $regular_price = 0;

            $priceData = $item->product_type === 'simple'
                ? $simplePrices[$item->sku] ?? null
                : $variablePrices[$item->sku] ?? null;

            if ($priceData && isset($priceData->regular_price)) {
                $regular_price = floatval(str_replace(",", ".", $priceData->regular_price));
                if (isset($priceData->sale_price)) {
                    $sale_price = floatval(str_replace(",", ".", $priceData->sale_price));
                }
            }

            if (($sale_price + $regular_price) > 0) {
                $response[] = [
                    'id' => $item->id,
                    'sku' => $item->sku,
                    'seo' => $item->seo,
                    'name' => $item->name,
                    'short_description' => $item->short_description,
                    'product_type' => $item->product_type,
                    'images' => $item->images,
                    'sale_price' => $sale_price,
                    'regular_price' => $regular_price
                ];
            }
        }

      return response()->json($response);
   }

   /**
    * API get config featured brands.
    *
    * @return \Illuminate\Http\Response
    */
   public function getConfigFeaturedBrands(Request $request)
   {
      $brands = [];
      $optionsHome = OptionsHome::where("type", "featured_brands")->first();

      if(isset($optionsHome)) {
         $ids = [];

         foreach(json_decode($optionsHome->  products) as $id) {
            array_push($ids, intval($id));
         }

         $brands = Brand::latest('brands.created_at')
            ->select('brands.id', 'brands.name', 'brands.slug', 'brands.publish')
            ->where("brands.publish", 1)
            ->whereIn("brands.id", $ids)
            ->get();
      }

      return response()->json($brands);
   }

}
