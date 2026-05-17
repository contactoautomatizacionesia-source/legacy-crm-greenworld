<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogCategory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BlogController extends Controller
{
   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function index(Request $request)
   {
      $blog_name = $request->name;
      $blogs = Blog::where('name', 'LIKE', "%$blog_name%")->orderBy('id', 'desc')->latest()->paginate(8);

      return view('blog.index', [
         'blogs' => $blogs,
      ]);
   }

   /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
   public function json(Request $request)
   {
      $blog_name = $request->name;
      $blogs = Blog::latest()
         ->select('id', 'name', 'slug', 'description', 'publish', 'id')
         ->where('name', 'LIKE', "%$blog_name%")->orderBy('id', 'desc')->get();
      $data = [ 
         'data' => json_decode($blogs, true)
      ];
 
      return response()->json($data);
   }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function create()
   {
      return view('blog.create', [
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
      $blog = new Blog;
      $blog->name = $request->name;
      $blog->slug = $request->slug ?? Str::slug($request->name);
      $blog->categories_id = json_encode($request->blog_categories);
      $blog->short_description = $request->short_description;
      $blog->description = $request->description;
      $blog->publish = $request->publish;

      if ($request->hasFile('image')) {
         $imagen = $request->file('image');
         $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
         $rutaImagen = public_path('blogs/' . $nombreImagen);
         $imagen->move(public_path('blogs'), $nombreImagen);
         $blog->image = $nombreImagen;
      }

      if ($request->publish == 1) {
         $blog_cats = [];
         foreach ($request->blog_categories as $key => $catblog) {
               $category_item = BlogCategory::where("id", $catblog)->first();
               $blog_cats[] = $category_item->wp_id;
         }

      }

      $blog->save();

      return redirect()->route('blog.edit', $blog);
   }

   /**
    * Show the form for editing the specified resource.
    *
    * @param  \App\Models\Blog  $blog
    * @return \Illuminate\Http\Response
    */
   public function edit(Blog $blog)
   {
      return view('blog.edit',[
         'blog' => $blog,
         'blog_categories' => BlogCategory::all(),
      ]);
   }

   /**
    * Update the specified resource in storage.
    *
    * @param  \Illuminate\Http\Request  $request
    * @param  \App\Models\Blog  $blog
    * @return \Illuminate\Http\Response
    */
   public function update(Request $request, Blog $blog)
   {
      $blog->update([
         'name' => $request->name,
         'slug' => $request->slug ?? Str::slug($request->name),
         'categories_id' => $request->blog_categories,
         'short_description' => $request->short_description,
         'description' => $request->description,
         'publish' => $request->publish,
      ]);

      if ($request->hasFile('image')) {
         $imagen = $request->file('image');
         $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
         $rutaImagen = public_path('blogs/' . $nombreImagen);
         $imagen->move(public_path('blogs'), $nombreImagen);
         $blog->image = $nombreImagen;
      }

      if ($request->publish == 1) {
         $blog_cats = [];

         if ($request->blog_categories) {
            foreach ($request->blog_categories as $key => $catblog) {
               $category_item = BlogCategory::where("id", $catblog)->first();
               $blog_cats[] = $category_item->wp_id;
            }
         }

         if ($blog->wp_id != null) {
            $blogId = $blog->wp_id;
         } else {
            $blogId = 0;
         }

         $blog->wp_id = null;
      }

      $blog->save();

      return redirect()->route('blog.edit', $blog);
   }

   /**
    * Remove the specified resource from storage.
    *
    * @param  \App\Models\Blog  $blog
    * @return \Illuminate\Http\Response
    */
   public function destroy(Blog $blog)
   {
      $blog->delete();

      return back();
   }

   public function updateStatus(Request $request, $id)
   {
      // Obtener el producto con el ID proporcionado
      $blog = Blog::find($id);

      if (!$blog) {
         return response()->json(['error' => 'Blog no encontrado'], 404);
      }

      $blog->publish = $request->input('published');
      $blog->save();

      return response()->json(['message' => 'Estado del blog actualizado correctamente']);
   }

   public function deleteImageBlog($id)
   {
      $blog = Blog::find($id);
      $blog->image = NULL;
      $blog->save();

      return response()->json(['message' => 'Valor de eliminado con éxito']);
   }

   public function getBlog($id)
   {
      $blog = Blog::latest()
         ->select(
            'blogs.*',
            DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '') as cat_id"),
            'blog_categories.name as categories_name')
         ->join('blog_categories', DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '')"), '=', 'blog_categories.id')
         ->where("blogs.slug", "like", "%".$id."%")
         ->first();

      return response()->json($blog);
   }
 
   public function getBlogs(Request $request)
   {
      $category_id = $request->category_id;

      if (isset($request->criteria)) {
         $criteria = $request->criteria;
      } else {
         $criteria = " ";
      }

      $query = Blog::join('blog_categories', DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '')"), '=', 'blog_categories.id');

      if (!empty(trim($category_id))) {
         $query->where(DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '')"), trim($category_id));
      }
      $query->where("blogs.name", "like", "%" . trim($criteria) . "%");
      $query->where("blogs.description", "like", "%" . trim($criteria) . "%");

      $blogs = $query->select(
         DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '') as cat_id"), 
         'blog_categories.name as categories_name', 
         'blogs.*'
      );

      return response()->json($blogs->paginate(8));
   }

   public function getBlogsRecent()
   {
      $blogs = Blog::latest()
         ->select(
            'blogs.*',
            DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '') as cat_id"),
            'blog_categories.name as categories_name'
         )
         ->join('blog_categories', DB::raw("replace(json_extract(blogs.categories_id, '$[0]'), '\"', '')"), '=', 'blog_categories.id')
         ->orderBy("blogs.created_at", "desc")
         ->limit(10)
         ->get();

      return response()->json($blogs);
   }

}
