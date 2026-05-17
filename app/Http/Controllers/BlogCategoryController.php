<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $blog_name = $request->name;
        $blog_categories = BlogCategory::where('name', 'LIKE', "%$blog_name%")->orderBy('id', 'desc')->latest()->paginate(8);

        return view('blog_categories.index', [
            'blog_categories' => $blog_categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('blog_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $blog_category = new BlogCategory;
        $blog_category->name = $request->name;
        $blog_category->slug = $request->slug ?? Str::slug($request->name);
        $blog_category->description = $request->description;
        $blog_category->publish = $request->publish;

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('blogs_categories/' . $nombreImagen);
            $imagen->move(public_path('blogs_categories'), $nombreImagen);
            $blog_category->image = $nombreImagen;
        }

        $blog_category->save();

        return redirect()->route('blog_category.edit', $blog_category);
    }
    

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\BlogCategory  $blogCategory
     * @return \Illuminate\Http\Response
     */
    public function show(BlogCategory $blog_category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BlogCategory  $blogCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(BlogCategory $blog_category)
    {
        return view('blog_categories.edit',[
            'blog_category' => $blog_category,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\BlogCategory  $blogCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BlogCategory $blog_category)
    {
        $blog_category->update([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'publish' => $request->publish,
        ]);

        if ($request->hasFile('image')) {
            $imagen = $request->file('image');
            $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
            $rutaImagen = public_path('blogs_categories/' . $nombreImagen);
            $imagen->move(public_path('blogs_categories'), $nombreImagen);
            $blog_category->image = $nombreImagen;
        }

        $blog_category->save();

        return redirect()->route('blog_category.edit', $blog_category);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\BlogCategory  $blogCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(BlogCategory $blog_category)
    {
        $blog_category->delete();

        return back();
    }

    public function updateStatus(Request $request, $id)
    {
        // Obtener el producto con el ID proporcionado
        $blog = BlogCategory::find($id);

        if (!$blog) {
            return response()->json(['error' => 'Categoría no encontrada'], 404);
        }

        $blog->publish = $request->input('published');
        $blog->save();

        return response()->json(['message' => 'Estado de la categoría actualizado correctamente']);
    }

    public function deleteImageCatBlog($id)
    {
        $blog = BlogCategory::find($id);
        $blog->image = NULL;
        $blog->save();

        return response()->json(['message' => 'Valor de eliminado con éxito']);
    }

    public function getBlogsCategories()
    {
        $blogs_cats = BlogCategory::all()->map(function ($blog_cat) {
            return [
                "id"=> $blog_cat->id,
                "name"=> $blog_cat->name,
                "slug"=> $blog_cat->slug,
                "description"=> $blog_cat->description,
                "image"=> config('app.url') . "/blogs_categories/" . $blog_cat->image,
                "publish"=> $blog_cat->publish,
                "created_at"=> $blog_cat->created_at,
                "updated_at"=> $blog_cat->updated_at
            ];
        });
        return response()->json($blogs_cats);
    }

    
}
