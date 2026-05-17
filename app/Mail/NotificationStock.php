<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

use App\Models\Template;

class NotificationStock extends Mailable
{
   use Queueable, SerializesModels;
   public $data;

   /**
    * Create a new message instance.
    *
    * @return void
    */
   public function __construct($data)
   {
      $this->data = $data;
   }

   /**
    * Get template.
    *
    */
   public function getUrlTemplate($id){
      $template = Template::where("id", intval($id))->first();
      return "{$template->route}.{$template->name}.{$template->name}";
   }

   /**
    * Build the message.
    *
    * @return $this
    */
   public function build(){
      $data = $this->data;

      $data["fecha"] = date('d-m-Y h:i:s A');

      if ($data["type"] == "template") {
         $route = $this->getUrlTemplate($data["body"]);
      } elseif ($data["type"] == "html") {
         $route = 'emails.notification_stock';
      }

      return $this->subject($data["subject"])->markdown($route, $data);
   }
}
