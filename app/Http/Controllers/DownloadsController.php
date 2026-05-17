<?php

namespace App\Http\Controllers;

use App\Models\Download;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class DownloadsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return response()->json(["data" => Download::get()]);
        }

        $data = [];
        $data["downloads"] = Download::get();

        return view("downloads.index", $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [];
        $data["operation"] = "new";
        $data["new_id"] = intval(Download::all()->max("id")) + 1;

        return view('downloads.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!File::isDirectory(storage_path("app/public/downloads"))) {
            mkdir(storage_path("app/public/downloads"), 0777, true);
        }

        $target_dir = storage_path("app/public/downloads");
        $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
        $file = basename("{$request->name}.{$ext}");
        $target_file = "{$target_dir}/{$file}";
        
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            $download = new Download();
            $download->name = $request->name;
            $download->route = $request->route;
            $download->file = $file;
            $download->save();
        }

        return redirect("downloads")->with('status', 'Descarga procesada satisfactoriamente!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = [];
        $data["operation"] = "edit";
        $data["download"] = Download::find($id);

        return view('downloads.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (!File::isDirectory(storage_path("app/public/downloads"))) {
            mkdir(storage_path("app/public/downloads"), 0777, true);
        }

        $download = Download::find($id);

        $target_dir = storage_path("app/public/downloads");
        $ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
        $name = pathinfo($_FILES["file"]["name"], PATHINFO_FILENAME);
        $file = basename("{$name}.{$ext}");
        $target_file = "{$target_dir}/{$file}";

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            if (file_exists("{$target_dir}/{$request->old}")) {
                unlink("{$target_dir}/{$request->old}");
            }

            $download->update([
                "name" => $request->name, 
                "route" => $request->route, 
                "file" => $file, 
            ]);
        }

        return redirect("downloads")->with('status', 'Descarga actualizada satisfactoriamente!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $download = Download::find($id);

        if (isset($download)) {
            $target_dir = storage_path("app/public/downloads");
            if (file_exists("{$target_dir}/{$download->file}")) {
                unlink("{$target_dir}/{$download->file}");
                $download->delete();
                $message = 'Descarga: <small class="text-muted">'.$download->name.'</small> eliminada satisfactoriamente!';
                return redirect("downloads")->with('status', $message);
            } else {
                $message = 'Descarga: <small class="text-muted">'.$download->name.'</small> archivo no existe!';
                return redirect("downloads")->with('status', $message);
            }
        }

        $message = 'Descarga: <small class="text-muted">'.$download->name.'</small> no encontrada!';
        return redirect("downloads")->with('status', $message);
    }

    /**
        * Domnload file.
        */
    public function download($id)
    {
        $download = Download::find($id);

        if (isset($download)) {
            $target_dir = storage_path("app/public/downloads");
            if (file_exists("{$target_dir}/{$download->file}")) {
                return Response::download("{$target_dir}/{$download->file}", "{$download->file}", ['Content-Type: application/pdf']);
            }
        }
        
        $message = 'Descarga: <small class="text-muted">'.$download->name.'</small> archivo no existe!';
        return redirect("downloads")->with('status', $message);
    }

}
