<?php

namespace App\Http\Controllers;

use App\Models\ShippingPromotion;
use App\Models\Template;
use App\Models\Coupon;
use App\Models\Selection;
use App\Models\Blog;
use App\Models\Product;
use App\Models\Contact;

use App\Mail\ShippingPromotions;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class ShippingPromotionController extends Controller
{
   private $brevo_url = null;
   private $brevo_api_key = null;
   private $headers = null;

   /**
    * construct
    */
   public function __construct()
   {
      $this->brevo_url = env("BREVO_URL");
      $this->brevo_api_key = env("BREVO_API_KEY");
      $this->headers = [
         'accept' => 'application/json',
         'content-Type' => 'application/json',
         'api-key' => "{$this->brevo_api_key}"
      ];
   }

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $shipping_promotions = ShippingPromotion::latest()
         ->select(
            "shipping_promotions.*",
            "templates.id as templates_id",
            "templates.type as templates_type",
            "templates.name as templates_name",
            "templates.route as templates_route",
         )
         ->leftJoin("templates", "templates.id", "=", "shipping_promotions.template")
         ->orderBy('id', 'desc')
         ->paginate(8);

      // $brevo_url = env("BREVO_URL");
      // $brevo_api_key = env("BREVO_API_KEY");
      // $sp_brevo = Http::withHeaders([
      //    "accept" => "application/json",
      //    "API-key" => "{$brevo_api_key}"
      // ])
      // ->get("{$brevo_url}emailCampaigns?limit=50&offset=0&sort=desc");

      // $response = json_decode($sp_brevo, true)["campaigns"];
      // $total = count($response);
      // $response = json_decode(json_encode($response));

      // $perPage = 10;
      // if (isset($request->page)) $currentPage = intval($request->page); else $currentPage = 1;
      // $offset = ($currentPage - 1) * $perPage;
      // $currentElements = array_slice($response, $offset, $perPage, true);
      // $response = new LengthAwarePaginator($currentElements, $total, $perPage, $currentPage, [
      //    "path" => $request->url(),
      //    "query" => $request->query(),
      // ]);

      // $response = json_decode(json_encode($response));
   
      return view('shipping_promotions.index', [
         'shipping_promotions' => $shipping_promotions,
         // "data_brevo" => $response
      ]);
   }

   /**
    * Json a listing of the resource.
    *
    */
   public function json(Request $request)
   {
      $shipping_promotions = ShippingPromotion::latest()
         ->select(
            "shipping_promotions.*",
            "templates.id as templates_id",
            "templates.type as templates_type",
            "templates.name as templates_name",
            "templates.route as templates_route",
         )
         ->leftJoin("templates", "templates.id", "shipping_promotions.template")
         ->orderBy('id', 'desc')
         ->get();

      return response()->json([
         'data' => json_decode($shipping_promotions),
      ]);
   }
 
   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function create()
   {
      return view('shipping_promotions.promotion', [
         "operation" => "new",
         "templates" => Template::where("type", "promotion")->orWhere("type", "cupon")->get(),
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
      $shipping_promotion = new ShippingPromotion;
      $shipping_promotion->subject = $request->subject;
      $shipping_promotion->template = $request->template;
      $shipping_promotion->promotion_code = $request->promotionalCode!==null ? json_encode($request->promotionalCode) : json_encode([]);
      $shipping_promotion->border_color = $request->border_color;
      $shipping_promotion->font_color_product = $request->font_color_product;
      $shipping_promotion->button_color_product = $request->button_color_product;
      $shipping_promotion->flash_products = $request->flashProduct!==null ? json_encode($request->flashProduct) : json_encode([]);
      $shipping_promotion->articles_blog = $request->articlesBlog!==null ? json_encode($request->articlesBlog) : json_encode([]);
      $shipping_promotion->scheduled_date = $request->date_scheduled;
      $shipping_promotion->selections = $request->selections!==null ? json_encode($request->selections) : json_encode([]);
      $shipping_promotion->allow_professionals = $request->professionals;
      $shipping_promotion->belong_groups = $request->groups;
      $shipping_promotion->bought_clients = $request->ifBought;
      $shipping_promotion->not_bought_clients = $request->noBought;
      $shipping_promotion->allow_no_purchase = isset($request->includeNoBoughtClientes) ? ($request->includeNoBoughtClientes=="on" ? "1":"0") : "0";
      $shipping_promotion->status_brevo = $request->status_brevo == "on" ? 1:0;
      $shipping_promotion->save();

      return $this->index($request);
   }

   /**
    * Show the form for creating a new resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function edit($id)
   {
      $data = [
         "operation" => "edit",
         "templates" => Template::where("type", "promotion")->orWhere("type", "cupon")->get(),
         "shipping_promotion" => ShippingPromotion::where("id", $id)->first(),
         "selec" => Selection::get(),
      ];

      return view('shipping_promotions.promotion', $data);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  \App\Models\ShippingPromotion  $shippingPromotion
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, ShippingPromotion $shippingPromotion)
   {
      ShippingPromotion::where("id", $shippingPromotion->id)
         ->update([
            "template" => $request->template,
            "subject" => $request->subject,
            "promotion_code" => $request->promotionalCode!==null ? json_encode($request->promotionalCode) : json_encode([]),
            "border_color" => $request->border_color,
            "font_color_product" => $request->font_color_product,
            "button_color_product" => $request->button_color_product,
            "flash_products" => $request->flashProduct!==null ? json_encode($request->flashProduct) : json_encode([]),
            "articles_blog" => $request->articlesBlog!==null ? json_encode($request->articlesBlog) : json_encode([]),
            "scheduled_date" => $request->date_scheduled,
            "selections" => $request->selections!==null ? json_encode($request->selections) : json_encode([]),
            "allow_professionals" => $request->professionals,
            "belong_groups" => $request->groups,
            "bought_clients" => $request->ifBought,
            "not_bought_clients" => $request->noBought,
            "allow_no_purchase" => isset($request->includeNoBoughtClientes) ? ($request->includeNoBoughtClientes==='on' ? '1':'0'):'0',
            "status_brevo" => $request->status_brevo == "on" ? 1:0,
         ]);

      return back();
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  \App\Models\ShippingPromotion  $shippingPromotion
    * @return \Illuminate\Http\Response
    */
   public function destroy(Request $request, ShippingPromotion $shippingPromotion)
   {
      ShippingPromotion::where("id", $shippingPromotion->id)->delete();
      return $this->index($request);
   }
 
   /**
     * Get coupon.
     *
     */
   public function getCoupon($id)
   {
      return Coupon::where("id", $id)->first();
   }

   /**
    * Send mail test shopping.
    *
    * @return \Illuminate\Http\Response
    */
   public function test_email(Request $request)
   {
      $response = [];
      $code = "";
      $recipients = 'hola@verdeyvida.com';

      if (isset($request->email)) {
         $contact = Contact::where("email", $request->email)->where("type_contact", 1)->first();
         if ($contact) {
            $code = $contact->confirmation_code;
         }
         $recipients = $request->email;
      }

      $url_store = env('URL_STORE');
      $url = "{$url_store}/register/verify/{$code}";
      $urlu = "{$url_store}/unsubscribe_newsletter/{$code}";

      $mail = new ShippingPromotions($request, $url, $urlu);
      $receibes = Mail::to($recipients)->send($mail->from(env('MAIL_MARKETING'), env("APP_NAME_STORE")));

      $response["message"] = "Promoción enviada.";
      $response["status"] = true;

      return response()->json(json_encode($response));
   }

   /**
    * List senders.
    *
    */
   public function senders() 
   {
      $response = json_decode(Http::withHeaders($this->headers)->get("{$this->brevo_url}senders"));
      return $response->senders;
   }

   /**
    * Email campaigns brevo.
    *
    * @return \Illuminate\Http\Response
    */
   public function email_campaigns(Request $request)
   {
      $response = [];
      $url = "";
      $code = "";

      $sp_date= $request->sp_date;
      $sp_status= $request->sp_status;
      $sp_id= $request->sp_id;

      $sp = ShippingPromotion::where("id", $sp_id)->first();
      $template = Template::where("id", $sp->template)->first();
      $route = "{$template->route}.{$template->name}.{$template->name}";

      $senders = $this->senders();
 
      $data = $this->proccess_template_promotion($sp_date, $sp);

      if (isset($request->email)) {
         $contact = Contact::where("email", $request->email)->where("type_contact", 1)->first();
         if ($contact) {
            $code = $contact->confirmation_code;
         }
         $url_store = env('URL_STORE');
         $url = "{$url_store}/unsubscribe_newsletter/{$code}";
      }

      $data["url"] = $url;

      $htmlContent = view($route, $data)->render();

      $body = [
         "tag"=> "Newsletter",
         "sender"=> [
            "name"=> $senders[0]->name,
            "email"=> $senders[0]->email,
            "id"=> $senders[0]->id
         ],
         "name"=> "Newsletter - Feb 2025",
         "htmlContent"=> $htmlContent,
         "templateId"=> 1,
         "scheduledAt"=> "2025-02-05T12:30:00+02:00",
         "subject"=> "Discover the New Collection !",
         "previewText"=> "Thanks for your order!",
         "replyTo"=> "hola@verdeyvida.com",
         "toField"=> "{FNAME} {LNAME}",
         "recipients"=> [
            "exclusionListIds"=> [
               8
            ],
            "listIds"=> [
               32
            ],
            "segmentIds"=> [
               23
            ]
         ],
         "attachmentUrl"=> "https://attachment.domain.com",
         "inlineImageActivation"=> true,
         "mirrorActive"=> true,
         "footer"=> "[DEFAULT_FOOTER]",
         "header"=> "[DEFAULT_HEADER]",
         "utmCampaign"=> "NL_05_2017",
         "params"=> [
            "FNAME"=> "Joe",
            "LNAME"=> "Doe"
         ],
         "sendAtBestTime"=> true,
         "abTesting"=> true,
         "subjectA"=> "Discover the New Collection!",
         "subjectB"=> "Want to discover the New Collection?",
         "splitRule"=> 50,
         "winnerCriteria"=> "open",
         "winnerDelay"=> 50,
         "ipWarmupEnable"=> true,
         "initialQuota"=> 3000,
         "increaseRate"=> 70,
         "unsubscriptionPageId"=> "62cbb7fabbe85021021aac52",
         "updateFormId"=> "6313436b9ad40e23b371d095",
         "emailExpirationDate"=> [
            "duration"=> 30,
            "unit"=> "weeks",
         ],
      ];

      $curl = curl_init();
      curl_setopt($curl, CURLOPT_URL, "{$this->brevo_url}emailCampaigns");
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($curl, CURLOPT_ENCODING, '');
      curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
      curl_setopt($curl, CURLOPT_TIMEOUT, 0);
      curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
      curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
      curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
      curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body));
      curl_setopt($curl, CURLOPT_HTTPHEADER, $this->headers);

      if (curl_exec($curl) === false) {
         $response["status"] = false;
         $response["message"] = "Curl error: ".curl_error($curl);
      } else {
         $curl_info = curl_getinfo($curl);
         $response["status"] = true;

         if ($curl_info['http_code'] === 401) {
            $response["message"] = "Operación completada! <br> Estatus code: {$curl_info['http_code']} No autorizado";
         } elseif ($curl_info['http_code'] === 500) {
            $response["message"] = "Operación completada! <br> Estatus code: {$curl_info['http_code']} Error interno del servidor";
         } elseif ($curl_info['http_code'] === 200 || $curl_info['http_code'] === 201) {
            $response["message"] = "Operación completada! <br> Estatus code: {$curl_info['http_code']} Exitosa";
         } else {
            $response["message"] = "Operación completada! <br> Estatus code: {$curl_info['http_code']} Desconocida";
         }
      }

      curl_close($curl);

      return response()->json(json_encode($response));
   }

   /**
    * Get shipping promotion post.
    *
    * @return \Illuminate\Http\Response
    */
   public function getShippingPromotion(Request $request)
   {
      $response = ShippingPromotion::latest()
         ->where("subject", "like", "%".$request->promotion."%")
         ->get();

      return response()->json($response);
   }

   /**
    * Get selections promotion post.
    *
    * @return \Illuminate\Http\Response
    */
   public function getSelections(Request $request)
   {
      $response = Selection::latest()
         ->whereIn("id", json_decode($request->selections, true))
         ->get();

      return response()->json($response);
   }

   /**
    * Get products promotion post.
    *
    * @return \Illuminate\Http\Response
    */
   public function getProducts(Request $request)
   {
      $response = Product::latest()
         ->whereIn("id", json_decode($request->products, true))
         ->get();

      return response()->json($response);
   }
 
   /**
    * Get coupones promotion post.
    *
    * @return \Illuminate\Http\Response
    */
   public function getCoupones(Request $request)
   {
      $response = Coupon::latest()
         ->whereIn("id", json_decode($request->coupons, true))
         ->get();

      return response()->json($response);
   }

   /**
    * Get articles blog promotion post.
    *
    * @return \Illuminate\Http\Response
    */
   public function getArticlesBlog(Request $request)
   {
      $response = Blog::latest()
         ->whereIn("id", json_decode($request->articles_blog, true))
         ->get();

      return response()->json($response);
   }

   /**
    * Proccess template for promotion.
    *
    * @return Array
    */
   public function proccess_template_promotion($sp_date, $sp)
   {
      $data = [];
      $data["fecha"] = date('d-m-Y h:i:s A', strtotime($sp_date));

      // Procesamiento de cupones.
      if (isset($sp->promotion_code)) {
         $coupons = Coupon::latest()
            ->whereIn("id", json_decode($sp->promotion_code, true))
            ->orderBy("amount", "desc")
            ->get();

         if (isset($coupons)) {
            $i = 1;
            foreach($coupons as $key => $coupon) {
               $i = $key+1;

               $data["nombre{$i}"] = $coupon->name;
               $data["fechafincupon{$i}"] = date("d-m-Y", strtotime($coupon->end_date));

               $amount = "";
               if ($coupon->discount_type==="fixed_cart")
                  $amount.= "de ".$coupon->amount."€";
                  else $amount.= "de un ".$coupon->amount."%";
               $data["amount{$i}"] = $amount;

               $data["condiciones{$i}"] = "Descuento {$data["amount{$i}"]}, importe mínimo {$coupon->minimum_amount}€ hasta {$data["fechafincupon{$i}"]}.";

               $i++;
            }
         }
      }

      // Procesamiento de productos.
      if (isset($sp->flash_products) && count(json_decode($sp->flash_products, true)) > 0) {
         $products = Product::latest('products.created_at')
            ->select('products.id', 'products.categories_id', 'products.sku', 'products.name', 'products.seo', 'products.product_type', 'products.images', 
                     'inventories.regular_price', 'inventories.sale_price')
            ->leftJoin("inventories", "inventories.sku", "=", "products.sku")
            ->whereIn("products.id", json_decode($sp->flash_products, true))
            ->get();

         $view["products"] = $products;
         $blocks = count($products)/3;
         $i = 1;
         while($i <= $blocks) {
            $view["block"] = $i;
            $view["url_store"] = env("URL_STORE");
            $view["border_color"] = $sp->border_color;
            $view["font_color"] = $sp->font_color_product;
            $view["button_color"] = $sp->button_color_product;
            $data["products{$i}"] = view('emails_templates_components.products', $view)->render();
            $i++;
         }
      }

      // Articulos del blog
      if (isset($sp->articles_blog) && count(json_decode($sp->articles_blog, true)) > 0) {
         $blogs = Blog::whereIn("id", json_decode($sp->articles_blog, true))->get();

         $view["blogs"] = $blogs;
         $i = 1;
         foreach($blogs as $blog) {
            $data["titulo{$i}"] = trim($blog->name);
            $data["descripcion{$i}"] = $blog->short_description;
            $data["url{$i}"] = env("URL_STORE")."/blog_details/".$blog->slug;
            $i++;
         }
      }

      // Selecciones
      if (isset($sp->selections) && count(json_decode($sp->selections, true)) > 0) {
         $selections = Selection::whereIn("id", json_decode($sp->selections, true))->get();

         $i = 1;
         foreach($selections as $key => $selection) {
            $i = $key + 1;

            $data["url{$i}"] = env("URL_STORE")."/selection/".$selection->url;

            // Procesamiento de productos selección.
            $productSelect = Product::latest('products.created_at')
               ->select('products.id', 
                        'products.categories_id', 
                        'products.sku', 
                        'products.seo', 
                        'products.name', 
                        'products.product_type', 
                        'products.images', 
                        'inventories.regular_price', 
                        'inventories.sale_price')
               ->leftJoin("inventories", "inventories.sku", "=", "products.sku")
               ->whereIn("products.id", json_decode($selection->products, true))
               ->limit(3)
               ->get();

            if(isset($productSelect)) {
               $view["url_store"] = env("URL_STORE");
               $view["border_color"] = $sp->border_color;
               $view["products"] = $productSelect;
               $data["seleccion{$i}"] = view('emails_templates_components.selections', $view)->render();
            }

            $i++;
         }
      }

      return $data;
   }

   /**
    * Activate of list promotions
    */
   public function activate($id) {
      $shipping_promotion = ShippingPromotion::find($id);
      $response = ShippingPromotion::where("id", $id)->update([
         "status_brevo" => ($shipping_promotion->status_brevo == 1 ? 0:1), 
      ]);

      return response()->json([
         "message" => "Acttivación procesada!",
         "value" => $response,
      ]);
   }
 
}
