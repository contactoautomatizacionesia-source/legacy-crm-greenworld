<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Country;
use App\Models\Countries;

class CountriesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $countries = Country::orderBy('id')->latest()->paginate(8);
        return view('countries.index', [
            'countries' => $countries,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $country = new Country;
        $country->name = $request->create_country;

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('countries/' . $nombreImagen);
            $imagen->move(public_path('countries'), $nombreImagen);
            $country->icon = $nombreImagen;

            // Aquí puedes guardar el nombre de la imagen en tu base de datos si lo deseas
            // Ejemplo: $tuModelo->imagen = $nombreImagen;
        }

        $country->save();

        return back();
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Country $country)
    {
        $country = Country::find($request->country_id);
        $country->update([
            'name' => $request->edit_country,
        ]);

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('countries/' . $nombreImagen);
            $imagen->move(public_path('countries'), $nombreImagen);
            $country->icon = $nombreImagen;

            // Aquí puedes guardar el nombre de la imagen en tu base de datos si lo deseas
            // Ejemplo: $tuModelo->imagen = $nombreImagen;
        }

        $country->save();

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Country $country)
    {
        $country = Country::find($request->country_id);
        $country->delete();

        return back();
    }

   public function getCountries()
   {
      $countries = Countries::where("view_menu", 1)
         ->orderBy("name", "asc")
         ->get()
         ->map(function ($country) {
         return [
            "id"=> $country->id,
            "code"=> $country->code,
            "name"=> $country->name,
            "icon"=> config('app.url') . "/countries/" . $country->icon
         ];
      });
      
      return response()->json($countries);
   }

    public function deleteImageCountry($id)
    {
        $country = Country::find($id);
        $country->icon = NULL;
        $country->save();

        return response()->json(['message' => 'Valor de eliminado con éxito']);
    }
}
