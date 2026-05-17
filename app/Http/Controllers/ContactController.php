<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

use App\Models\Option;
use App\Models\Contact;
use App\Models\Template;
use App\Models\NotifysType;
use App\Models\Coupon;
use App\Models\TypeContact;
use App\Models\Product;
use App\Models\Variation;
use App\Models\Categories;

use App\Mail\Contact as contactMail;
use App\Mail\UserRegister;
use App\Mail\RestorePassword;
use App\Mail\SuscriberNewletter;
use App\Mail\NotificationStock;
use Exception;
use PhpParser\Node\Stmt\TryCatch;

class ContactController extends Controller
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
            'api-key' => $this->brevo_api_key,
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $contacts = Contact::latest()
                ->select("contacts.*", "type_contacts.name as type_contacts_name")
                ->join("type_contacts", "type_contacts.id", "=", "contacts.type_contact")
                ->get();

            return response()->json(['data' => json_decode($contacts, true),]);
        }

        return view('contacts.index');
    }

    /**
     * Json a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function json()
    {
        $contacts = Contact::latest()
            ->select("contacts.*", "type_contacts.name as type_contacts_name")
            ->join("type_contacts", "type_contacts.id", "=", "contacts.type_contact")
            ->orderBy("contacts.country", "desc")
            ->get();

        return response()->json([
            'data' => json_decode($contacts, true),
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
        $contact = Contact::firstOrCreate([
            "type_contact" => $request->type_contact,
            "email" => $request->email
        ], [
            "type_contact" => $request->type_contact,
            "first_name" => $request->first_name,
            "last_name" => $request->last_name,
            "delivery_problem" => $request->delivery_problem,
            "customer_service" => $request->customer_service,
            "others_service" => $request->others_service,
            "message" => $request->message,
            "privacy_policy" => $request->privacy_policy
        ]);

        return ['contact' => $contact, 'wasRecentlyCreated' => $contact->wasRecentlyCreated];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);
        if ($contact) $contact->delete();

        return redirect("contact");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function unsubscribe_newletter($code)
    {
        $response = ['message' => '', 'success' => false];

        try {
            $code = trim($code);
            $contact = Contact::where("confirmation_code", $code)->first();

            if ($contact) {
                $contact->delete();
                $response = ['message' => 'Dado de baja satisfactoriamente!', 'success' => true];
            } else {
                $response = ['message' => 'No se encontró el contacto.', 'success' => false];
            }
        } catch (\Exception $e) {
            $response = ['message' => $e->getMessage(), 'success' => false];
            return response()->json($response);
        }

        return response()->json($response);
    }

    /**
     * Get template.
     *
     */
    public function getUrlTemplate()
    {
        $response = [];

        $options = json_decode($this->getOptions(1));
        $suscriber_newletter = json_decode($options->suscriber_newletter);
        if ($suscriber_newletter->status == 1) {
            $id = $suscriber_newletter->template;
            $template = Template::where("id", $id)->first();

            $response = [
                "type" => "template",
                "url" => "{$template->route}.{$template->name}.{$template->name}"
            ];
        } else {
            $notifysType = NotifysType::where("code", "NW")->first();

            $response = [
                "type" => "view",
                "body" => $notifysType->body
            ];
        }

        return $response;
    }

    /**
     * Get coupon.
     *
     */
    public function getCoupon()
    {
        $options = json_decode($this->getOptions(1));
        $suscriber_newletter = json_decode($options->suscriber_newletter);
        $coupon = Coupon::where("id", $suscriber_newletter->coupon)->first();

        return json_decode($coupon);
    }

    /**
    * Proccess template for promotion.
    *
    * @return Array
    */
    public function proccess_coupons($notifysType) {
        $data = [];

        // Procesamiento de cupones.
        if (isset($notifysType->coupons) && count(json_decode($notifysType->coupons, true)) > 0) {
            $coupons = Coupon::latest()
                ->whereIn("id", json_decode($notifysType->coupons, true))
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

        return $data;
    }

    /**
     * Send subcriber newletter.
     *
     */
    public function send_subscriber(Request $request) {
        $response = [ "message" => "", "status" => false ];
        $code = (string)Str::uuid();

        $contact = Contact::firstOrCreate([
            "type_contact" => $request->type_contact,
            "email" => $request->email
        ], [
            "type_contact" => $request->type_contact,
            "email" => $request->email,
            "name" => $request->name,
            "privacy_policy" => $request->privacy_policy,
            "confirmation_code" => $code
        ]);

        if ($contact->wasRecentlyCreated || !isset($request->name)) {
            $url_store = env('URL_STORE');
            $url = "{$url_store}/register/verify/{$code}";
            $urlu = "{$url_store}/unsubscribe_newletter/{$code}";
            $notifysType = NotifysType::where("code", "NW")->first();

            if (isset($notifysType->template)) {
                $route["type"] = "template";
            } else {
                $route["type"] = "html";
            }

            $recipient = $request->email;
            $route = $this->getUrlTemplate();
            $data["subject"] = "{$notifysType->name}";
            $subject = "{$notifysType->name}";

            if ($route["type"] == "template") {
                // Procesamiento de cupones.
                $coupon = $this->getCoupon();
                $coupons = $this->proccess_coupons($notifysType);
                $mail = new SuscriberNewletter($request, $subject, $route, $url, $urlu, $coupon, $coupons);
            } else {
                $route = [
                    "type" => "view",
                    "url" => "emails.suscriber_newletter_client",
                    "body" => $route["body"]
                ];
                $mail = new SuscriberNewletter($request, $subject, $route, $url);
            }

            $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
            Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

            $response["message"] = "Te hemos enviado un correo eléctronico para que confirmes tu e-mail.";
            $response["status"] = true;
        } else {
            $response["message"] = "Correo ya existe!";
            $response["status"] = false;
        }

        return json_encode($response);
    }

    /**
     * Get options the company
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getOptions($id)
    {
        $option = Option::latest("options.id")
            ->select("options.*", "countries.name as country_name", "provinces.name as province_name", "cities.name as city_name")
            ->join("countries", "countries.code", "=", "options.country")
            ->join("provinces", "provinces.id", "=", "options.province")
            ->join("cities", "cities.id", "=", "options.city")
            ->where("options.id", $id)
            ->first();

        return json_encode($option);
    }

    /**
     * Send email contact
     *
     * @return \Illuminate\Http\Response
     */
    public function send_contact(Request $request) {
        $response = [ "message" => "", "status" => false ];
        $result = $this->store($request);

        if ($result['wasRecentlyCreated']) {
            $mail_contact = env('MAIL_CONTACT');
            $recipients = ["{$mail_contact}"];
            foreach ($recipients as $recipient) {
                $mail = new contactMail($request);
                $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_CONTACT');
                Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));
            }

            $response["message"] = "Mensaje enviado!";
            $response["status"] = true;
        } else {
            $response["message"] = "Correo ya existe!";
            $response["status"] = false;
        }

        return json_encode($response);
    }

    /**
     * Get confirm email code
     */
    public function register_verify(Request $request) {
        $url_store = env('URL_STORE');
        $urlu = null;
        $response = FALSE;
        $recipient = null;
        $contact = null;
        $coupons = [];
        $code = null;

        if (isset($request->code)) {
            $contact = Contact::where("confirmation_code", trim($request->code))->first();
            $contact->confirmed = 1;
            $response = $contact->save();
            if (isset($response)) {
                $recipient = $contact->email;
                $code = $contact->confirmation_code;
                $urlu = "{$url_store}/unsubscribe_newletter/{$code}";
            }
        } else {
            $recipient = $request->email;
        }

        if (isset($response) || isset($request->email)) {
            $url = null;
            $notifysType = NotifysType::where("code", "BN")->first();

            if (isset($notifysType->template)) {
                // Procesamiento de cupones.
                $coupons = $this->proccess_coupons($notifysType);

                $template = Template::where("id", intval($notifysType->template))->first();
                $route = [
                    "type" => "template",
                    "url" => "{$template->route}.{$template->name}.{$template->name}",
                    "body" => $notifysType->template
                ];
            } else {
                $route = [
                    "type" => "view",
                    "url" => "emails.suscriber_newletter_client",
                    "body" => $notifysType->body
                ];
            }

            $data["subject"] = "{$notifysType->name}";
            $subject = "{$notifysType->name}";
            $mail = new SuscriberNewletter($contact, $subject, $route, $url, $urlu, null, $coupons);
            $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
            Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));
        }

        return $response;
    }

    /**
     * Get contacts brevo
     */
    public function contacts_brevo(Request $request)
    {
        $response = ["message" => "Sincronización satisfactoria!", "value" => true];
        $page = 1;
        $offset = 0;
        $limit = 1000;
        $brevo_url = $this->brevo_url;

        try {
            $contacts_brevo = json_decode(
                Http::withHeaders($this->headers)
                    ->get("{$this->brevo_url}contacts?limit={$limit}&offset={$offset}&sort=desc")
            );

            if (isset($contacts_brevo->code)) {
                if ($contacts_brevo->code == 'unauthorized') {
                    $response = ["message" => "Error de autenticación con Brevo, verifique la API KEY!", "value" => false];
                }
            } else {
                $lists = json_decode(Http::withHeaders($this->headers)->get("{$brevo_url}contacts/lists"));

                if (isset($contacts_brevo)) {
                    var_dump($contacts_brevo);
                    $total_page = ceil($contacts_brevo->count / 1000);

                    while ($page < $total_page) {
                        if ($page > 1) {
                            $offset = $offset + $limit + 1;

                            $contacts_brevo = json_decode(
                                Http::withHeaders($this->headers)
                                    ->get("{$brevo_url}contacts?limit={$limit}&offset={$offset}&sort=desc")
                            );
                        }

                        foreach ($contacts_brevo->contacts as $cb) {
                            $typeContact = null;

                            foreach ($lists->lists as $s) {
                                if (count($cb->listIds) > 0) {
                                    if ($s->id === $cb->listIds[0]) {
                                        $typeContact = TypeContact::updateOrCreate([
                                            "name" => $s->name,
                                        ], [
                                            "name" => $s->name,
                                        ]);
                                    }
                                }
                            }

                            if (isset($typeContact)) {
                                $typeContact = json_decode($typeContact);
                                $typeContact_id = $typeContact->id;
                            } else {
                                $typeContact_id = 2;
                            }

                            $contact = Contact::updateOrCreate([
                                "email" => $cb->email,
                            ], [
                                "type_contact" => $typeContact_id,
                                "firts_name" => null,
                                "last_name" => null,
                                "email" => $cb->email,
                                "telephone" => null,
                                "delivery_problem" => null,
                                "customer_service" => null,
                                "others_service" => null,
                                "message" => null,
                                "privacy_policy" => 0,
                                "confirmed" => 1,
                                "confirmation_code" => null,
                            ]);
                        }

                        $page++;
                    }
                }
            }
        } catch (Exception $e) {
            $response = ["message" => $e->getMessage(), "value" => false];
        }

        return response()->json($response);
    }

    /**
     * Create notific stock.
     *
     */
    public function add_notification_stock(Request $request)
    {
        $response = ["message" => "", "status" => false];
        $exist = false;

        $contacts = Contact::where("email", $request->email)
            ->where("type_contact", $request->type_contact)
            ->where("confirmed", 0)
            ->get();

        foreach ($contacts as $contact) {
            $message = json_decode($contact->message);

            if (isset($message->sku) && $message->sku == $request->sku) {
                $exist = true;
                break;
            }
        }

        if ($exist) {
            $response["message"] = "Para el producto existe una notificación configurada!";
            $response["status"] = false;
        } else {
            $message = json_encode(["sku" => $request->sku, "variations_id" => $request->variations_id]);

            $contact = Contact::create([
                "type_contact" => $request->type_contact,
                "email" => $request->email,
                "privacy_policy" => $request->privacy_policy,
                "message" => $message
            ]);

            $response["message"] = "Notificación creada satisfactoriamente!, <br>le estaremos avisando cuando haya stock!";
            $response["status"] = true;
        }

        return response()->json($response);
    }

    /**
     * Send email notific stock.
     *
     */
    public function send_notification_stock(Request $request, $email=null, $id=null) {
        $url_store = env('URL_STORE');
        $urlu = null;
        $code = null;
        $response = ["message" => "", "status" => false];
        $contact = null;

        if (!isset($email)) {
            $message = json_encode([
                "sku" => $request->sku,
                "variations_id" => $request->variations_id
            ]);
            $email = $request->email;
            $contact = Contact::where("message", "like", '%"'. $request->sku .'"%')
               ->where("email", $request->email)
               ->first();
        } else {
            $contact = Contact::where("id", $id)->first();
        }
        
        if ($contact) {
            $recipient = $contact->email;

            $contact_nw = Contact::where("email", $email)
                ->where("type_contact", 1)
                ->first();
            if ($contact_nw) {
                $code = $contact_nw->confirmation_code;
                $data["urlu"] = "{$url_store}/unsubscribe_newletter/{$code}";
            } else {
                $data["urlu"] = $urlu;
            }

            $message = json_decode($contact->message);
            $product = Product::where("sku", $message->sku)->first();
            if ($product) {
                $data["productos"] = $product->name;

                $url_store = env('URL_STORE');
                $seo = $product->seo;
                $data["url"] = "{$url_store}/details/{$seo}";

                if ($message->variations_id) {
                    $variation = Variation::where("id", $message->variations_id)->first();
                    if ($variation) $data["variacion"] = $variation->name;
                }
            }

            $data["subject"] = "Notificación de stock";
            $notifysType = NotifysType::where("code", "NS")->first();

            if ($notifysType->template == 0) {
                $data["type"] = "html";
                $data["body"] = $notifysType->body;
            } else {
                // Añadir cupones si existen.
                $coupons = $this->proccess_coupons($notifysType);
                if (isset($coupons) && count($coupons) > 0) {
                    foreach($coupons as $key => $value) {
                        if (!is_array($value)) {
                            $data[$key] = $value;
                        }
                    }
                }

                $data["type"] = "template";
                $data["body"] = $notifysType->template;
            }

            $data["subject"] = "{$notifysType->name}";
            $mail = new NotificationStock($data);
            $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
            $failures = Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

            if (!$failures) {
                $contact->update(["confirmed" => 1]);
                $response["message"] = "Mensaje enviado!";
                $response["status"] = true;
            } else {
                $response["message"] = "Error al enviar el mensaje.";
                $response["status"] = false;
            }
        }else{
            $response["message"] = "Contacto no encontrado. Error al enviar el mensaje.";
            $response["status"] = false;
        }

        return json_encode($response);
    }

    /**
     * Send email user register.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_user_register(Request $request)
    {
        $data = [];
        $response = ["message" => "", "status" => false];

        if (isset($request->data)) {
            $data = $request->data;
            $code = $data["code"];
            $recipient = $data["email"];
        } else {
            $code = (string)Str::uuid();
            $recipient = $request->email;
        }

        $data["subject"] = "Registro de usuario";
        $url_store = env('URL_STORE');
        $data["url"] = "{$url_store}/user_register/verify/{$code}";
        $data["urlu"] = "{$url_store}/unsubscribe_newletter/{$code}";
        $notifysType = NotifysType::where("code", "SR")->first();

        if (isset($notifysType->template)) {
            $data["type"] = "template";
            $data["body"] = $notifysType->template;

            // Añadir cupones si existen.
            $coupons = $this->proccess_coupons($notifysType);
            if (isset($coupons) && count($coupons) > 0) {
                foreach($coupons as $key => $value) {
                    if (!is_array($value)) {
                        $data[$key] = $value;
                    }
                }
            }
        } else {
            $data["type"] = "html";
            $data["body"] = $notifysType->body;
        }

        $data["subject"] = "{$notifysType->name}";
        $mail = new UserRegister($data);
        $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
        Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

        $response["message"] = "Mensaje enviado!";
        $response["status"] = true;

        return json_encode($response);
    }

    /**
     * Send email user register.
     *
     * @return \Illuminate\Http\Response
     */
    public function last_send_user_register(Request $request) {
        $url_store = env('URL_STORE');
        $data = [];
        $response = [ "message" => "", "status" => false ];

        if (isset($request->data)) {
            $data = $request->data;
            $recipient = $data["email"];
            $account = json_decode($data["account"]);
            $first_name = $account->first_name ?? '';
            $last_name = $account->last_name ?? '';
            $data["nombrecliente"] = "{$first_name} {$last_name}";
            $data["usuario"] = "{$account->user}";
        } else {
            $recipient = $request->email;
            $account = json_decode(json_encode($request->account));
            $first_name = $account->first_name ?? '';
            $last_name = $account->last_name ?? '';
            $data["nombrecliente"] = "{$first_name} {$last_name}";
            $user = $account->user ?? '';
            $data["usuario"] = "{$user}";
        }

        $data["subject"] = "Bienvenido registro de usuario";
        $data["correoelectronico"] = $request->email;
        $notifysType = NotifysType::where("code", "BV")->first();

        $contact = Contact::where("email", $request->email)->first();
        if (isset($contact)) {
            $code = $contact->confirmation_code;
            $data["urlu"] = "{$url_store}/unsubscribe_newletter/{$code}";
        }

        if (isset($notifysType->template)) {
            $data["type"] = "template";
            $data["body"] = $notifysType->template;

            // Añadir cupones si existen.
            $coupons = $this->proccess_coupons($notifysType);
            if (isset($coupons) && count($coupons) > 0) {
                foreach($coupons as $key => $value) {
                    if (!is_array($value)) {
                        $data[$key] = $value;
                    }
                }
            }
        } else {
            $data["type"] = "html";
            $data["body"] = $notifysType->body;
        }

        $data["subject"] = "{$notifysType->name}";
        $mail = new UserRegister($data);
        $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
        Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

        $response["message"] = "Mensaje enviado!";
        $response["status"] = true;

        return json_encode($response);
    }

    /**
     * Send restore password.
     *
     * @return \Illuminate\Http\Response
     */
    public function send_restore_password(Request $request) {
        $response = [ "message" => "", "status" => false ];

        if (isset($request->code)) {
            $code = $request->code;
        } else {
            $code = (string)Str::uuid();
        }

        $url_store = env('URL_STORE');
        $data["url"] = "{$url_store}/confirm_restore_password/{$code}";
        $data["urlu"] = "{$url_store}/unsubscribe_newletter/{$code}";
        $notifysType = NotifysType::where("code", "RC")->first();

        if (isset($notifysType->template)) {
            $data["type"] = "template";
            $data["body"] = $notifysType->template;

            // Añadir cupones si existen.
            $coupons = $this->proccess_coupons($notifysType);
            if (isset($coupons) && count($coupons) > 0) {
                foreach($coupons as $key => $value) {
                    if (!is_array($value)) {
                        $data[$key] = $value;
                    }
                }
            }
        } else {
            $data["type"] = "html";
            $data["body"] = $notifysType->body;
        }

        $data["subject"] = "{$notifysType->name}";
        $recipient = $request->email;
        $mail = new RestorePassword($data);
        $from = isset($notifysType->from) ? $notifysType->from : env('MAIL_MARKETING');
        Mail::to($recipient)->send($mail->from($from, env("APP_NAME_STORE")));

        $response["message"] = "Mensaje enviado!";
        $response["status"] = true;

        return json_encode($response);
    }

    /**
     * Display a listing exportacion basic contacts.
     *
     * @return \Illuminate\Http\Response
     */
    public function getExportacionBasicContacts(Request $request)
    {
        $contacts = Contact::latest("contacts.created_at")
            ->select(
                "contacts.id", 
                "contacts.type_contact", 
                "type_contacts.name as type_contacts_name",
                "contacts.email", 
                "contacts.firts_name", 
                "contacts.last_name", 
                "contacts.telephone", 
                "contacts.privacy_policy",
                "contacts.created_at",
                "contacts.confirmed",
                "contacts.updated_at",
            )
            ->join("type_contacts", "type_contacts.id", "=", "contacts.type_contact")
            ->get();

        return response()->json($contacts);
    }

    /**
     * Product show.
     *
     */
    public function product_show(Request $request){
        $html = "";
        $contact = Contact::where("id", $request->id)->first();

        if ($contact) {
            $message = json_decode($contact->message);
            $product = Product::where("sku", $message->sku)->first();

            if ($product) {
                $data["product_type"] = $product->product_type;
                $data["product_name"] = $product->name;
                $data["product_sku"] = $product->sku;
                $url_crm = env('APP_URL');
                
                if ($message->variations_id) {
                    $variation = Variation::where("id", $message->variations_id)->first();
                    if ($variation) {
                        $data["variation_name"] = $variation->name;
                        $variation_image = explode(',', $variation->images)[0];
                        $data["product_image"] = "{$url_crm}{$variation_image}";
                    }
                } else {
                    $product_image = explode(',', $product->images)[0];
                    $data["product_image"] = "{$url_crm}{$product_image}";
                }
            }
        }

        $html .= view('contacts.product-show', compact('data'))->render();

        return $html;
    }

    /**
     * 
     */
    public function sincronizar_historicals() {
        $response = [
            "message" => "Sincronización satisfactoria!", 
            "value" => true
        ];

        try {
            $contacts = Contact::latest()
                ->select("contacts.id", 
                         "historicals.billing_email", 
                         "historicals.delivery_country_code", 
                         "historicals.billing_name", 
	                     "historicals.billing_phone", 
                         "historicals.billing_state", 
                         "historicals.billing_city", 
                         "historicals.billing_postal_code", 
                         "historicals.product_sku")
                ->join("historicals", "historicals.billing_email", "=", DB::raw("contacts.email collate utf8mb4_unicode_ci"))
                ->get();

            foreach ($contacts as $contact) {
                $contact_update = Contact::find($contact->id);
                $product_sku = $contact->product_sku;

                $product_variation = Product::latest("products.created_at")
                    ->select("products.sku", 
                             "variations.sku",
                             DB::raw("replace(replace(JSON_EXTRACT(replace(products.categories_id, '\"', ''), '$'), '[', ''), ']', '') as products_categories_id"))
                    ->leftJoin("variations", "variations.parent_sku", "=", "products.sku")
                    ->where(function ($query) use ($product_sku) {
                        $query->where("products.sku", "=", $product_sku)
                              ->orWhere("variations.sku", "=", $product_sku);
                    })->get();

                if (count(json_decode($product_variation)) > 0) {
                    foreach (json_decode($product_variation)  as $pv) {
                        $category_id = '';
                        $category_name = '';
                        if (isset($pv)) {
                            $category = Categories::select("id", "name")->where("id", $pv->products_categories_id)->first();
                            if (isset($category)) {
                                $category_id = $category->id;
                                $category_name = $category->name;
                            }
                        }
                        
                        $contact_update->update([
                            "categorie_id" => $category_id,
                            "categorie_name" => $category_name,
                        ]);
                    }
                }

                $name = explode(" ", trim($contact->billing_name));
                if (!is_array($name)) {
                    $firts_name = '';
                    $last_name = '';
                } else {
                    $firts_name = isset($name[0]) ? $name[0]:'';
                    $last_name = isset($name[1]) ? $name[1]:'';
                }

                $contact_update->update([
                    "firts_name" => $firts_name,
                    "last_name" => $last_name,
                    "telephone" => $contact->billing_phone,
                    "city" => $contact->billing_city,
                    "country" => $contact->delivery_country_code,
                    "state" => $contact->billing_state,
                    "postal_code" => $contact->billing_postal_code,
                ]);
            }
        } catch (Exception $e) {
            $response = ["message" => $e->getMessage(), "value" => false];
        }

        return response()->json($response);
    }

}
