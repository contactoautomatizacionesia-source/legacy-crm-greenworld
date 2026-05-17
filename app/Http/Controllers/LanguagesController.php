<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\languajes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

// use DB;

class LanguagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('idiomas.index', [
            'languages' => languajes::latest()->paginate(8),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('idiomas.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $lang = new languajes;
        $lang->name = $request->name;
        $lang->code = $request->code;

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('languages/' . $nombreImagen);
            $imagen->move(public_path('languages'), $nombreImagen);
            $lang->icon = $nombreImagen;

            // Aquí puedes guardar el nombre de la imagen en tu base de datos si lo deseas
            // Ejemplo: $tuModelo->imagen = $nombreImagen;
        }

        $lang->save();

        DB::table('products')->update(['translate_status' => 0]);
        DB::table('attributes')->update(['translate_status' => 0]);
        DB::table('attribute_values')->update(['translate_status' => 0]);
        DB::table('categories')->update(['translate_status' => 0]);
        DB::table('tags')->update(['translate_status' => 0]);

        return redirect()->route('idiomas.edit', $lang);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(languajes $idioma)
    {
        return view('idiomas.edit', [
            'languaje' => $idioma,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, languajes $idioma)
    {
        $idioma->update([
            'name' => $request->name_edit,
            'code' => $request->code_edit,
        ]);

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('languages/' . $nombreImagen);
            $imagen->move(public_path('languages'), $nombreImagen);
            $idioma->icon = $nombreImagen;

            // Aquí puedes guardar el nombre de la imagen en tu base de datos si lo deseas
            // Ejemplo: $tuModelo->imagen = $nombreImagen;
        }

        $idioma->save();

        return redirect()->route('idiomas.edit', $idioma);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $lang = languajes::find($id);
        $lang->delete();

        return back();
    }

   public function getLanguages()
   {
      $languages = languajes::cursor()
         ->map(function ($language) {
            return [
               "id" => $language->id,
               "code" => $language->code,
               "name" => $language->name,
               "icon" => config('app.url') . "/languages/" . $language->icon
            ];
         })->remember(6000);

      return json_encode($languages);
   }

    public function deleteImageLangBlog($id)
    {
        $lang = languajes::find($id);
        $lang->icon = NULL;
        $lang->save();

        return response()->json(['message' => 'Valor de eliminado con éxito']);
    }
}
