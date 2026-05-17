<?php

namespace App\Http\Controllers;

use App\Models\NotifysType;
use App\Models\NotifysClient;
use App\Models\Template;
use App\Models\Coupon;

use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class TransactionalController extends Controller
{
   /**
    * Types the notifys clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request) {
      return view('transactional.index', [
         "notifys_types" => NotifysType::select("notifys_types.*", "templates.name as templates_name")
            ->leftJoin("templates", "templates.id", "=", "notifys_types.template")
            ->get(),
         "templates" => Template::where("type", "transactional")->get(),
      ]);
   }

   /**
    * Json types the notifys clients.
    *
    */
   public function json(Request $request) {
      $notifys_types = NotifysType::select("notifys_types.*", "templates.name as templates_name")
         ->leftJoin("templates", "templates.id", "=", "notifys_types.template")
         ->get();

      return response()->json([
         "data" => json_decode($notifys_types, true),
      ]);
   }

   /**
    * Create the notify.
      *
      * @return \Illuminate\Http\Response
      */
   public function create(Request $request)
   {
      $data = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(NotifysType::all()->max("id")) + 1;
      $data["templates"] = Template::where("type", "transactional")->get();
      $data["coupons"] = Coupon::get();

      return view('transactional.create', $data);
   }

   /**
    * Store a newly created notify.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $notifysType = new NotifysType();
      $notifysType->code = $request->code;
      $notifysType->name = $request->name;
      $notifysType->from = $request->from;
      $notifysType->template = $request->template;
      $notifysType->coupons = $request->coupons !== null ? json_encode($request->coupons) : json_encode([]);
      $notifysType->body = $request->body;
      $notifysType->save();

      return redirect("transactional")->with('status', 'Notificación procesada satisfactoriamente!');
   }

   /**
    * Show the form for editing the notify.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function edit($id)
   {
      $data = [];
      $data["operation"] = "edit";
      $data["new_id"] = intval(NotifysType::all()->max("id")) + 1;
      $data["notify"] = NotifysType::where("id", "=", $id)->first();
      $data["templates"] = Template::where("type", "transactional")->get();
      $data["coupons"] = Coupon::get();

      if (isset($data["notify"])) {
         $data["notify_coupons"] = $data["notify"]->coupons == null ? json_decode("[]", true) : json_decode($data["notify"]->coupons, true);
      }

      return view('transactional.create', $data);
   }

   /**
    * Update the notify.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, $id)
   {
      NotifysType::where('id', '=', $id)
         ->update([
            'code' => $request->code,
            'name' => $request->name,
            'from' => $request->from,
            'template' => $request->template,
            'coupons' => $request->coupons !== null ? json_encode($request->coupons) : json_encode([]),
            'body' => $request->body
         ]);

      return redirect("transactional")->with('status', 'Notificación actualizada satisfactoriamente!');
   }

   /**
    * Remove the specified notify.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $notifysType = NotifysType::find($id);
      if ($notifysType) $notifysType->delete();

      return redirect("transactional")->with('status', 'Notificación: <small class="text-muted">'.$notifysType->name.'</small> eliminada satisfactoriamente!');
   }

   /**
    * Types the notifys clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */
   function notifys_types(Request $request){
      if(!isset($request->id)) return NotifysType::get();
         else return NotifysType::where("id", "=", $request->id)->first();
   }

   /**
    * Get api types the notifys clients.
    *
    * @param \Illuminate\Http\Request $request
    * @param int $id
    */
   function get_notifys_types(Request $request){
      return Response()->json($this->notifys_types($request));
   }

   /**
    * The add notify clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */
   function add_notify_type(Request $reqest)
   {
      $notifys_type = NotifysType::create([
         "code" => $reqest->code,
         "name" => $reqest->name,
         "body" => $reqest->body
      ]);

      return redirect("notifytypes")->with('status', 'Tipo de notificación creada satisfactoriamnete!');
   }

   /**
    * Update the notify type.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function update_notify_type(Request $request, $id)
   {
      NotifysType::where('id', '=', $id)
         ->update([
            'code' => $request->code,
            'name' => $request->name,
            'body' => $request->body
         ]);

      return redirect("notifytypes")->with('status', 'Tipo de notificación actualizada satisfactoriamnete!');
   }

   /**
    * The notifys clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */
   function notifys_clients(Request $request){
      return NotifysClient::get();
   }

   /**
    * The get api notifys clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response\Json
    */
   function get_notifys_clients(Request $request){
      return response()->json($this->notifys_clients($request));
   }

   /**
    * The add notify clients.
    *
    * @param \Illuminate\Http\Request $request
    * @return \Illuminate\Http\Response
    */
   function add_notify_client(Request $reqest, $status)
   {
      $notifys_client = new NotifysClient();
      $notifys_client->type_notify_id = $reqest->type_notify_id;
      $notifys_client->sender = $reqest->sender;
      $notifys_client->order_id = $reqest->order_id;
      $notifys_client->for = $reqest->for;
      $notifys_client->with_copy = $reqest->with_copy;
      $notifys_client->affair = $reqest->affair;
      $notifys_client->body = $reqest->body;
      $notifys_client->status = $status;
      $notifys_client->save();
   }

   /**
    * Send email client.
    *
    * @param \Illuminate\Http\Request $reqest
    * @return \Illuminate\Http\Response
    */
   function send_notify_client(Request $reqest){
      $status = Mail::to($reqest->for)
         ->cc($reqest->with_copy)
         ->send($reqest->body);

      $status = TRUE;
      $this->add_notify_client($reqest, $status);

      return redirect()->route('orders.edit', $reqest->order_id);
   }

}
