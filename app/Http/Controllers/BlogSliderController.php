<?php

namespace App\Http\Controllers;

use App\Models\BlogSlider;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogSliderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $blog_name = $request->name;
        $blog_sliders = BlogSlider::where('name', 'LIKE', "%$blog_name%")->orderBy('id', 'desc')->latest()->paginate(8);

        return view('blog_slider.index', [
            'blog_sliders' => $blog_sliders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('blog_slider.create', [
            'blog_categories' => BlogCategory::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $blog_slider = new BlogSlider;
        $blog_slider->name = $request->name;
        $blog_slider->categories_id = json_encode($request->blog_categories);;
        $blog_slider->image = $request->publish;

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('blogs_sliders/' . $nombreImagen);
            $imagen->move(public_path('blogs_sliders'), $nombreImagen);
            $blog_slider->image = $nombreImagen;
        }
        $blog_slider->save();

        return redirect()->route('blog_slider.edit', $blog_slider);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BlogSlider  $blogSlider
     * @return \Illuminate\Http\Response
     */
    public function show(BlogSlider $blog_slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BlogSlider  $blogSlider
     * @return \Illuminate\Http\Response
     */
    public function edit(BlogSlider $blog_slider)
    {
        return view('blog_slider.edit',[
            'blog_slider' => $blog_slider,
            'blog_categories' => BlogCategory::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BlogSlider  $blogSlider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BlogSlider $blog_slider)
    {
        $blog_slider->update([
            'name' => $request->name,
            'categories_id' => $request->blog_categories,
        ]);

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('blogs_sliders/' . $nombreImagen);
            $imagen->move(public_path('blogs_sliders'), $nombreImagen);
            $blog_slider->image = $nombreImagen;
        }
        $blog_slider->save();

        return redirect()->route('blog_slider.edit', $blog_slider);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BlogSlider  $blogSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy(BlogSlider $blog_slider)
    {
        $blog_slider->delete();

        return back();
    }

    public function deleteImageBlogSlider($id)
    {
        $blog = BlogSlider::find($id);
        $blog->image = NULL;
        $blog->save();

        return response()->json(['message' => 'Valor de eliminado con éxito']);

    }

    public function getBlogsSlider()
    {
        $blogs_slider = BlogSlider::all()->map(function ($blog_slider) {
            return [
                "id"=> $blog_slider->id,
                "name"=> $blog_slider->name,
                "categories_id"=> $blog_slider->categories_id,
                "image"=> config('app.url') . "/blogs_sliders/" . $blog_slider->image,
                "created_at"=> $blog_slider->created_at,
                "updated_at"=> $blog_slider->updated_at
            ];
        });
        return response()->json($blogs_slider);
    }
}
