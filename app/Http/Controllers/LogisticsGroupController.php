<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\LogisticsGroup;

class LogisticsGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('logistics_group.index', [
            'app_name' => config('app.name'),
            'logistics_groups' => LogisticsGroup::all()
        ]);
    }

    /**
     * Json a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function json()
    {
        $logistics_group = LogisticsGroup::all();

        return response()->json([
            'data' => json_decode($logistics_group, true),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('logistics_group.create', [
            'app_name' => config('app.name'),
        ])->render();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $logisticsGroup = new LogisticsGroup();
        $logisticsGroup->name = $request->input('name');
        $logisticsGroup->created_at = now();
        $logisticsGroup->save();

        return response()->json(['message' => 'Grupo Logístico creado exitosamente.']);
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
        $row = LogisticsGroup::findOrFail($id);

        return view('logistics_group.edit', [
            'app_name' => config('app.name'),
            'row' => $row
        ])->render();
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
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $logisticsGroup = LogisticsGroup::findOrFail($id);
        $logisticsGroup->name = $request->input('name');
        $logisticsGroup->updated_at = now();
        $logisticsGroup->save();

        return response()->json(['message' => 'Grupo Logístico actualizado exitosamente.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        LogisticsGroup::destroy($id);
        return response()->json(['message' => 'Grupo Logístico eliminado exitosamente.']);
    }
}
