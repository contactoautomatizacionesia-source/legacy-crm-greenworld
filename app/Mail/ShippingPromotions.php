<?php

namespace App\Mail;

use App\Models\ShippingPromotion;
use App\Models\Template;

use App\Http\Controllers\ShippingPromotionController;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class ShippingPromotions extends Mailable
{
   use Queueable, SerializesModels;
   public $request;
   public $url;
   public $urlu;

   /**
    * Create a new message instance.
    *
    * @return void
    */
   public function __construct(Request $request, $url, $urlu)
   {
      $this->request = $request;
      $this->url = $url;
      $this->urlu = $urlu;
   }

   /**
    * Get template.
    *
    */
   public function getUrlTemplate($id)
   {
      $template = Template::where("id", $id)->first();
      return "{$template->route}.{$template->name}.{$template->name}";
   }

   /**
    * Build the message.
    *
    * @return $this
    */
   public function build()
   {
      $request = $this->request;
      
      $shippingPromotion = ShippingPromotion::where("id", $request->id)->first();
      $subject = $shippingPromotion->subject;

      $route = $this->getUrlTemplate($shippingPromotion->template);

      $sp_date = date('d-m-Y h:i:s A');

      $spc = new ShippingPromotionController();
      $data = $spc->proccess_template_promotion($sp_date, $shippingPromotion);

      $data["url"] = $this->url;
      $data["urlu"] = $this->urlu;

      return $this->subject($subject)->markdown($route, $data);
   }

}
