<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Page;
use Automattic\WooCommerce\HttpClient\Response;

class PagesController extends Controller
{

    // $htmlContent = view($route, $data)->render();

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $pages = Page::all();

        return view('pages.index', [
            'pages' => $pages,
        ]);
    }

    /**
     * Display a listing of the resource type json.
     *
     * @return \Illuminate\Http\Response
     */
    public function json()
    {
        $pages = Page::get();

        return response()->json([
            'data' => json_decode($pages, true),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(){
        $page = new Page();

        return view('pages.page', [
            'option' => 'create',
            'page' => $page,
            'header' => Menu::where('type', 'header')->get(),
            'footer' => Menu::where('type', 'footer')->orderBy('group', 'asc')->orderBy('order', 'asc')->get(),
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
        $published = $request->published ? 1 : 0;

        $pages = Page::create([
            "title" => $request->title,
            "url" => $request->url,
            "published" => $published,
            "position" => isset($request->position) ? $request->position : 'NA',
            "location" => $request->location,
            "body" => $request->body,
            "created_at" => now(),
            "update_at" => now(),
        ]);

        return redirect()->route('pages.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $page = Page::find($id);

        return response()->json($page);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('pages.page', [
            "option" => "edit",
            "page" => Page::find($id),
            "header" => Menu::where('type', 'header')->get(),
            "footer" => Menu::where('type', 'footer')->orderBy('group', 'asc')->orderBy('order', 'asc')->get(),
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
        $published = $request->published ? 1 : 0;
        $page = Page::find($id);

        $page = $page->update([
            "title" => $request->title,
            "url" => $request->url,
            "published" => $published,
            "position" => $request->position,
            "location" => $request->location,
            "body" => $request->body,
            "update_at" => now(),
        ]);

        return redirect()->route('pages.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $page = Page::find($id);
        $page->delete();

        return redirect()->route('pages.index');
    }

    /**
     * The add options menu.
     */
    public function get_menu($type)
    {
        if ($type === "header"){
            $menu = Menu::where('type', 'header')->get();
        }
        if ($type === "footer"){
            $menu = Menu::where('type', 'footer')
                ->orderBy('group', 'asc')
                ->orderBy('order', 'asc')
                ->get();
        }

        return view('pages.item-menu', [ 
            "menu" => $menu 
        ])->render();
    }

    /**
     * Validate url.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function validate_url(Request $request)
    {
        $response_ = null;

        if ($request->type==='PP'){
            $response_ = Page::where('url', trim($request->url))->first();
        }elseif ($request->type==='MM'){
            $response_ = Menu::where('url', trim($request->url))->first();
        }

        return response()->json([
            'type' => $request->type,
            'url' => $request->url,
            'response' => isset($response_) ? true : false,
        ]);
    }

    /**
     * The add options menu.
     *
     * @return \Illuminate\Http\Response
     */
    public function add_menu(Request $request)
    {
        $html = view('pages.add-menu', [ 
            "url" => $request->url,
            "type" => $request->type,
        ])->render();
        
        return $html;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_menu(Request $request)
    {
        $menu = [];
        $publish = $request->publish ? 1 : 0;

        $menu = Menu::create([
            'type' => $request->type, 
            'url' => $request->url, 
            'name' => $request->name, 
            'group' => trim($request->type)==='footer' ? $request->group : 'NA', 
            'order' => $request->order, 
            'publish' => $publish, 
            'readonly' => 0, 
            'created_at' => now(), 
            'updated_at' => now(),
        ]);

        return response()->json([
            "type" => $request->type,
            "html" => $this->get_menu($request->type),
        ]);
    }

    /**
     * The edit options menu.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit_menu(Request $request)
    {
        $menu = Menu::find($request->id);
        $html = view('pages.edit-menu', [ "row" => $menu ])->render();

        return $html;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update_menu(Request $request)
    {
        $menu = [];
        $publish = $request->publish ? 1 : 0;
        $menu = Menu::find($request->id);

        $menu->update([
            'type' => $request->type, 
            'url' => $request->url, 
            'name' => $request->name, 
            'group' => trim($request->type)==='footer' ? $request->group : 'NA',
            'order' => $request->order, 
            'publish' => $publish, 
            'readonly' => $request->readonly, 
            'updated_at' => now(),
        ]);

        return response()->json([
            "type" => $request->type,
            "html" => $this->get_menu($request->type),
        ]);
    }

    /**
     * Remove the menu specified.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy_menu(Request $request)
    {
        $menu = Menu::find($request->id);
        $menu->delete();

        return response()->json([
            "type" => $menu->type,
            "html" => $this->get_menu($menu->type),
        ]);

    }

    /**
     * get pages.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_pages(){
        $pages = Page::where('published', 1)->get();
        return response()->json($pages);
    }

    /**
     * get page.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_page($url){
        $pages = Page::where('published', 1)
            ->where('url', "/pages/{$url}")
            ->first();

        return response()->json($pages);
    }

    /**
     * get header menu.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_header_menu(){
        $header = Menu::where('type', 'header')
            ->where('publish', 1)
            ->get();

        return response()->json($header);
    }

    /**
     * get footer menu.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_footer_menu(){
        $footer = Menu::where('type', 'footer')
            ->where('publish', 1)
            ->orderBy('group', 'asc')
            ->orderBy('order', 'asc')
            ->get();

        return response()->json($footer);
    }

}
