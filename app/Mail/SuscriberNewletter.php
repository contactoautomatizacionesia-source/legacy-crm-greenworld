<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuscriberNewletter extends Mailable
{
    use Queueable, SerializesModels;
    public $request;
    public $route;
    public $url;
    public $coupon;
    public $subject;
    public $coupons;
    public $urlu;

    /**
     * Create a new message instance.
     *
     * @return void
     */
   public function __construct($request, $subject, $route, $url=null, $urlu=null, $coupon=null, $coupons=null)
   {
      $this->request = $request;
      $this->route = $route;
      $this->url = $url;
      $this->urlu = $urlu;
      $this->coupon = $coupon;
      $this->coupons = $coupons;
      $this->subject = $subject;
   }

    /**
     * Build the message.
     *
     * @return $this
     */
   public function build() {
      $data = [];
      $route = $this->route;
      $request = $this->request;

      $data["fecha"] = date('d-m-Y h:i:s A');
      $data["type_contact"] = isset($request->type_contact) ? $request->type_contact : "";
      $data["email"] = isset($request->email) ? $request->email : "";
      $data["name"] = isset($request->name) ? $request->name : "";
      $data["privacy_policy"] = isset($request->privacy_policy) ? $request->privacy_policy : "";
      $data["url"] = isset($this->url) ? $this->url : "";
      $data["urlu"] = isset($this->urlu) ? $this->urlu : "";

      if ($route["type"] == "template") {
         $cupon = "";
         if (isset($this->coupon)) {
            $cupon = " Código: ".$this->coupon->code.", por ";
            if ($this->coupon->discount_type === "fixed_cart")
               $cupon.= "la cantidad de ".$this->coupon->amount."€ de descuento.";
               else $cupon.= "un porcentaje del ".$this->coupon->amount."% de descuento.";
         }
         
         $data["cupon"] = $cupon;
      } else {
         $data["body"] = $route["body"];
      }

      // Añadir cupones si existen.
      if (isset($this->coupons) && count($this->coupons) > 0) {
         foreach($this->coupons as $key => $value) {
            if (!is_array($value)) {
               $data[$key] = $value;
            }
         }
      }

      return $this->subject($this->subject)->markdown($route["url"], $data);
   }
}
