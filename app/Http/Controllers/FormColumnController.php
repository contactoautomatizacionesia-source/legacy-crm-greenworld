<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\FormColumn;
use App\Models\Categories;


class FormColumnController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $import_name = $request->name; 
        $import_slug = $request->slug;
        $imports = FormColumn::where('name', 'LIKE', "%$import_name%")->where('slug', 'LIKE', "%$import_slug%")->orderBy('sort', 'asc')->latest()->paginate(16);

        return view('imports.meta.index', [
            'data' => $imports,
        ]);
    } 

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('imports.meta.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $form_column = new FormColumn;
        $form_column->name = $request->name;
        if ($request->slug == null) {
            $form_column->slug = Str::slug($request->name);
        }else {
            $form_column->slug = $request->slug;
        }
        $form_column->meta = $request->meta_values ? json_encode($request->meta_values) : null;
        $form_column->is_attribute = $request->is_attribute;
        $form_column->save();

        return redirect()->route('meta.edit', $form_column);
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
        return view('imports.meta.edit',[
            'data' => FormColumn::findOrFail($id),
        ]);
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
        $meta_datas = $request->meta_values;
        
        $form_column = FormColumn::findOrFail($id);
        $form_column->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'meta' => $meta_datas ?? [],
            'is_attribute' => $request->is_attribute,
        ]);

        return redirect()->route('meta.edit', $id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $form_column = FormColumn::findOrFail($id);
        $form_column->delete();

        return back();
    }
}
