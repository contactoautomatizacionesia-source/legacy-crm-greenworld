<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use App\Models\Tag;
use App\Models\Categories;
use App\Models\Product;
use Illuminate\Http\Request;
use Automattic\WooCommerce\Client;

class TagsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tag_name = $request->name;
        $tag_slug = $request->slug;
        $tags = Tag::where('name', 'LIKE', "%$tag_name%")->where('slug', 'LIKE', "%$tag_slug%")->orderBy('name')->latest()->paginate(8);
        return view('tags.index', [
            'tags' => $tags,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $tag = new Tag;
        $tag->name = $request->name;
        if ($request->slug == null) {
            $tag->slug = Str::slug($request->name);
        } else {
            $tag->slug = $request->slug;
        }
        $tag->publish = $request->publish_tag;
        $tag->woo_id = 0;
        $tag->save();

        return redirect()->route('tags.edit', $tag);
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
    public function edit(Tag $tag)
    {
        return view('tags.edit', [
            'tag' => $tag,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tag $tag)
    {
        $tag->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'publish' => $request->publish_tag,
        ]);
        return redirect()->route('tags.edit', $tag);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tag $tag)
    {
        $tag->delete();
        return back();
    }

    public function syncTagsCRM()
    {
        $all_tags = Tag::whereNull('woo_id')->get();

        $woocommerce = new Client(
            env('WEB_DOMAIN'), // Reemplaza con la URL de tu tienda WooCommerce
            env('CONSUMER_KEY'), // Reemplaza con tu Consumer Key (CK)
            env('CONSUMER_SECRET'), // Reemplaza con tu Consumer Secret (CS)
            [
                'timeout' => 240,
                'version' => 'wc/v3',
                //    'verify_ssl' => false
            ],
        );
        // Obtener todos los atributos
        $page = 1;
        $tags = [];
        do {
            try {
                $results = $woocommerce->get('products/tags', ['per_page' => 100, 'page' => $page]);
                $tags = array_merge($tags, $results);
                $page++;
            } catch (HttpClientException $e) {
                // Manejo de errores de la API de WooCommerce
            }
        } while (!empty($results));

        foreach ($all_tags as $key => $crm_tag) {
            $resultado = array_filter($tags, function ($tag) use ($crm_tag) {
                return preg_replace('/\s/u', '', $tag->name) === preg_replace('/\s/u', '', $crm_tag->name);
            });
            if (!empty($resultado)) {
                print_r(reset($resultado)->id);
                $crm_tag->woo_id = reset($resultado)->id;
                $crm_tag->save();
            } else {
                print_r(count($resultado));
                echo $crm_tag->name;
                $createTags = [
                    'name' => $crm_tag->name,
                ];
                $woo_tag = $woocommerce->post('products/tags', $createTags);
                $crm_tag->woo_id = $woo_tag->id;
                $crm_tag->save();
                print_r($woo_tag->id);
            }
        }
        return redirect()->route('products.index');
    }

    public function obtenerPorEtiqueta($id)
    {

        $tagIds = $id;
        $products = Product::all();

        $productos = $products->filter(function ($product) use ($tagIds) {
            $categoryIds = json_decode($product->tags_id, true);
            if ($categoryIds !== null) {
                return in_array($tagIds, $categoryIds);
            }
            return false;
        })->values();

        return response()->json($productos);
    }

    /**
     * Display a listing exportacion the tags.
     *
     * @return \Illuminate\Http\Response
     */
    public function getExportacionTags(Request $request)
    {
        return response()->json(Tag::latest()->get());
    }

}
