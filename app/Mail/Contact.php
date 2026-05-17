<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;

class Contact extends Mailable
{
   use Queueable, SerializesModels;
   public $request;

   /**
    * Create a new message instance.
    *
    * @return void
    */
   public function __construct(Request $request)
   {
      $this->request = $request;
   }

   /**
    * Build the message.
    *
    * @return $this
    */
    public function build()
    {
        $data = [];
        $subject = "Formulario de contacto";
        $route = "emails.contact";

        $data["fecha"] = date('d-m-Y h:i:s A');

        $request = $this->request;
        $data["first_name"] = $request->first_name ?? "";
        $data["last_name"] = $request->last_name ?? "";
        $data["email"] = $request->email ?? "";
        $data["phone"] = $request->phone ?? "";
        $data["message"] = $request->message ?? "";

        $data["delivery_problem"] = isset($request->delivery_problem)
            ? "Problemas con el envio: SI" : "Problemas con el envio: NO";

        $data["customer_service"] = isset($request->customer_service)
            ? "Problemas con el servicio al cliente: SI" : "Problemas con el servicio al cliente: NO";

        $data["others_service"] = isset($request->others_service)
            ? "Otros problemas: SI" : "Otros problemas: NO";

        return $this->from('info@mundoenverde.com', 'Mundo en Verde')
            ->subject($subject)
            ->markdown($route, $data);
    }
}
