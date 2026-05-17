<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\AttributeValue;
use App\Models\Attribute;

class AttributeValueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        $attribute_value = new AttributeValue;
        $attribute_value->value = $request->public_name_color;
        $attribute_value->attribute_id = DB::table('attributes')->latest('id')->first()->id;
        $attribute_value->hex_code = $request->color;
        $attribute_value->save();

        $attributeID = $request->attribute_id_edit;
        return redirect("attributes/$attributeID/edit");;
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
    public function update(Request $request, AttributeValue $attribute_value)
    {
        
        $attribute_value = AttributeValue::where('id', $request->attribute_value_id)->first();

        $attribute_value->update([
            'value' => $request->public_name_color_edit,
            'hex_code' => $request->color_edit,
        ]);

        $attributeID = $request->attribute_id_edit;
        return redirect("attributes/$attributeID/edit");;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(AttributeValue $attribute_value)
    {
        $attribute_value->delete();

        return back();
    }
}
