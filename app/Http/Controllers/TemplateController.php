<?php

namespace App\Http\Controllers;

use App\Models\Template;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use ZipArchive;

class TemplateController extends Controller
{
   public $routeFiles = "../resources/views/emails_templates";

   /**
    * 
    * View templates
    */
   public function index(Request $request)
   {
      $data = [];
      $files = [];

      if (file_exists($this->routeFiles)) {
         $arrFiles = array();
         $handle = opendir($this->routeFiles);
         if ($handle) {
            while (($entry = readdir($handle)) !== FALSE) {
               if ($entry != "." && $entry != "..") {
                  $ext = pathinfo($entry, PATHINFO_EXTENSION);
                  if ($ext==="zip") $arrFiles[] = $entry;
               }
            }
         }

         closedir($handle);
         
         foreach($arrFiles as $key => $file) {
            array_push($files, [
               "number" => $key,
               "name" => $file,
               "view" => ""
            ]);
         }
      }
      
      $data["files"] = $files;
      $data["templates"] = Template::get();

      return view("templates.index", $data);
   }

   /**
    * 
    * View templates
    */
   public function json(Request $request, $type)
   {
      $data = [];

      if ($type==="files") {
         $arrFiles = array();
         $handle = opendir($this->routeFiles);
         if ($handle) 
         {
            while (($entry = readdir($handle)) !== FALSE)
            {
               if ($entry != "." && $entry != "..") 
               {
                  $ext = pathinfo($entry, PATHINFO_EXTENSION);
                  if ($ext==="zip") $arrFiles[] = $entry;
               }
            }
         }

         closedir($handle);

         $files = [];
         foreach($arrFiles as $key => $file)
         {
            array_push($files, [
               "number" => $key,
               "name" => $file,
               "view" => ""
            ]);
         }

         $data = $files;
      } else {
         $data = json_decode(Template::get(), true);
      }

      return response()->json([
         "data" => $data
      ]);
   }

   /**
   * Create template.
   *
   * @return \Illuminate\Http\Response
   */
   public function create(Request $request)
   {
      $data = [];
      $data["operation"] = "new";
      $data["new_id"] = intval(Template::all()->max("id")) + 1;

      return view('templates.create', $data);
   }

   /**
    * Store a newly created template.
    *
    * @param  \Illuminate\Http\Request  $request
    * @return \Illuminate\Http\Response
    */
   public function store(Request $request)
   {
      $target_dir = base_path()."/resources/views/".$request->route."/";
      $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
      $target_file = $target_dir . basename($request->name.".".$ext);
      
      if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file))
      {
         $zip = new ZipArchive;
         if ($zip->open($target_file)===TRUE)
         {
            if (!file_exists($target_dir.$request->name)) mkdir($target_dir.$request->name, 0700);
            $zip->extractTo($target_dir.$request->name);
            $zip->close();

            if (file_exists($target_dir.$request->name."/".$request->name.".html"))
            {
               $oldname = $target_dir.$request->name."/".$request->name.".html";
               $newname = $target_dir.$request->name."/".$request->name.".blade.php";
               rename($oldname, $newname);

               $source_dir = $target_dir.$request->name."/images";
               if (file_exists($source_dir))
               {
                  if (!file_exists(public_path("emails_templates"))) mkdir(public_path("emails_templates"), 0700);
                  if (!file_exists(public_path("emails_templates/".$request->name))) mkdir(public_path("emails_templates/".$request->name), 0700);
                  if (!file_exists(public_path("emails_templates/".$request->name))) 
                  {
                     if (!file_exists(public_path("emails_templates"))) mkdir(public_path("emails_templates"), 0700);
                     if (!file_exists(public_path("emails_templates/".$request->name))) mkdir(public_path("emails_templates/".$request->name), 0700);
                  }
                  $target_public = public_path("emails_templates/".$request->name."/images");
                  rename($source_dir, $target_public);
               }
            }
         }
      }

      $template = new Template();
      $template->type = $request->type;
      $template->name = $request->name;
      $template->route = $request->route;
      $template->file = basename($request->name.".".$ext);
      $template->save();

      return redirect("templates")->with('status', 'Notificación procesada satisfactoriamente!');
   }

   /**
    * Remove the specified notify.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */
   public function destroy($id)
   {
      $template = Template::find($id);
      if ($template) 
      {
         $target_dir = base_path()."/resources/views/".$template->route;
         if (file_exists($target_dir."/".$template->name)) 
            $this->rmDir_rf($target_dir."/".$template->name);
         if (file_exists($target_dir."/".$template->file)) 
            unlink($target_dir."/".$template->file);

         $source_public = public_path($template->route);
         if (file_exists($source_public."/".$template->name))
            $this->rmDir_rf($template->route."/".$template->name);

         $template->delete();
      }

      return redirect("templates")->with('status', 'Notificación: <small class="text-muted">'.$template->name.'</small> eliminada satisfactoriamente!');
   }

   /**
    * Erase dir
    */
   public function rmDir_rf($carpeta)
   {
      foreach(glob($carpeta . "/*") as $archivos_carpeta) {
         if (is_dir($archivos_carpeta)) {
            $this->rmDir_rf($archivos_carpeta);
         } else {
            unlink($archivos_carpeta);
         }
      }
      rmdir($carpeta);
   }

   /**
    * Carga template en web.
    */
   public function emails_templates($folder, $template)
   {
      $data["welcome"] = "Welcome";

      return view("emails_templates.{$folder}.{$template}", $data);
   }

   /**
    * Domnload file zip templates.
    */
   public function template_download($file)
   {
      $path = resource_path("views/emails_templates/".$file);
      
      return Response::download($path, $file, ['Content-Type: application/zip']);
   }

}
