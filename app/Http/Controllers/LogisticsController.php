<?php

namespace App\Http\Controllers;

use App\Models\logistics;
use App\Models\logistics_fields;
use Illuminate\Http\Request;

class LogisticsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $logistics_name = $request->name; 
        $logistics = logistics::where('conection_name', 'LIKE', "%$logistics_name%")->orderBy('id', 'desc')->latest()->paginate(8);

        return view('logistics.index', [
            'logistics' => $logistics,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('logistics.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data_fields = [];
        $custom_logistic_fields = [];
        $fieldKeys = $request->field_key;
        $fieldValues = $request->field_value;

        foreach ($fieldKeys as $index => $key) {
            $value = $fieldValues[$index];
            $custom_logistic_fields[$key] = $value;
        }

        $data_fields[] = [
            'endpoint' => $request->field_endpoint,
            'custom_logistic_fields' => $custom_logistic_fields
        ];

        $logistic = new logistics;
        $logistic->conection_name = $request->conection_name;
        $logistic->save();

        $logistic_field = new logistics_fields;
        $logistic_field->logistics_id = $logistic->id;
        $logistic_field->data = json_encode($data_fields);
        $logistic_field->save();

        return redirect()->route('logistics.edit', $logistic);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\logistics  $logistics
     * @return \Illuminate\Http\Response
     */
    public function show(logistics $logistics)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\logistics  $logistics
     * @return \Illuminate\Http\Response
     */
    public function edit(logistics $logistic)
    {
        $logistic_field = logistics_fields::where('logistics_id', $logistic->id)->first();
        return view('logistics.edit',[
            'logistic' => $logistic,
            'logistic_field' => $logistic_field ?? null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\logistics  $logistics
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, logistics $logistic)
    {
        $logistic->update([
            'conection_name' => $request->conection_name,
        ]);

        $logistic_field = logistics_fields::where('logistics_id', $logistic->id)->first();

        $data_fields = [];

        $custom_logistic_fields = [];
        $fieldKeys = $request->field_key;
        $fieldValues = $request->field_value;

        foreach ($fieldKeys as $index => $key) {
            $value = $fieldValues[$index];
            $custom_logistic_fields[$key] = $value;
        }

        $data_fields[] = [
            'endpoint' => $request->field_endpoint,
            'custom_logistic_fields' => $custom_logistic_fields
        ];
    
        if ($logistic_field) {
            $logistic_field->update([
                'data' => json_encode($data_fields),
            ]);
        }else {
            $logistic_field_create = new logistics_fields();
            $logistic_field_create->data = json_encode($data_fields);
            $logistic_field_create->logistics_id = $logistic->id;
            $logistic_field_create->save();
        }

        return redirect()->route('logistics.edit', $logistic->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\logistics  $logistics
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $logistic = logistics::find($id);
        $logistic_field = logistics_fields::where('logistics_id', $id)->firstOrFail();
        $logistic->delete();
        $logistic_field->delete();

        return back();
    }
}
