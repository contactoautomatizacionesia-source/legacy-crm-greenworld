<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UnsubscribeNewletter extends Mailable
{
    use Queueable, SerializesModels;
    public $request;
    public $route;
    public $url;
    public $subject;

    /**
     * Create a new message instance.
     *
     * @return void
     */
   public function __construct($request, $subject, $route, $url=null)
   {
      $this->request = $request;
      $this->route = $route;
      $this->url = $url;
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

      if ($route["type"] != "template") {
         $data["body"] = $route["body"];
      }

      return $this->subject($this->subject)->markdown($route["url"], $data);
   }
}
