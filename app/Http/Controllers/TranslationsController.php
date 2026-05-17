<?php

namespace App\Http\Controllers;

use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Models\languajes;
use App\Models\Translations;
use App\Models\Product;
use App\Models\Tag;
use App\Models\Categories;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;

class TranslationsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     */
    public function index(Request $request)
    {
        // xdebug_break();

        $for_theme= $request->for_theme;
        $search = $request->search_trads;
        $language = $request->language_filter;
        $for_theme = $request->for_theme;
        $translations =  Translations::where('value', 'LIKE', "%$search%")
            ->orWhere('for_id', 'LIKE', "%$search%")
            ->where('languaje_id', 'LIKE', "%$language%")
            ->where('for', 'LIKE', "%$for_theme%")
            ->orderBy('value')
            ->latest()
            ->paginate(32);

        return view('translations.index', [
            'translations' => $translations
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
     */
    public function edit(Translations $translation)
    {
        return view('translations.edit',[
            'translation' => $translation,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Translations $translation)
    {
        $translation->update([
            'value' => $request->value_trad_edit,
        ]);

        return redirect()->route('translations.edit', $translation);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function translateAutomatic()
    {
        ini_set('max_execution_time', 1200);
        // lang actual -> es
        // lang TO
        // Text
        $tr = new GoogleTranslate();
        $languajes = languajes::where('code', '!=' , 'es')->get();
        $products = Product::where('translate_status', 0)->whereNotNull('name')->get();
        $tags = Tag::where('translate_status', null)->whereNotNull('name')->get();
        $categories = Categories::where('translate_status', null)->whereNotNull('name')->get();
        $attributes = Attribute::where('translate_status', null)->whereNotNull('name')->get();
        $attribute_values = AttributeValue::where('translate_status', null)->whereNotNull('value')->get();
        foreach ($languajes as $key => $languaje) {
            foreach ($products as $product) {
                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 1)->where("for_id", $product->sku)->first();
                if (!$validate_translation) {
                    $translation =  new Translations;
                    $translation->languaje_id = $languaje->id;
                    $translation->setting_store_id = 1;
                    $translation->for = "product";
                    $translation->for_id = $product->sku;
                    $translation->value = $tr->setSource('es')->setTarget($languaje->code)->translate($product->name);
                    $translation->save();
                }

                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 2)->where("for_id", $product->sku)->first();
                if (!$validate_translation) {
                    if($product->short_description) {

                        $textToTranslate = $product->short_description;
                        $chunkSize = 1000; // Número de caracteres por fragmento
                        $textChunks = str_split($textToTranslate, $chunkSize);
                        $translatedChunks = [];
                        foreach ($textChunks as $chunk) {
                            $translatedChunk = $tr->setSource('es')->setTarget($languaje->code)->translate($chunk);
                            $translatedChunks[] = $translatedChunk;
                        }
                        $translatedText = implode('', $translatedChunks);

                        $translations_short_description =  new Translations;
                        $translations_short_description->languaje_id = $languaje->id;
                        $translations_short_description->setting_store_id = 2;
                        $translations_short_description->for = "product";
                        $translations_short_description->for_id = $product->sku;
                        $translations_short_description->value = $translatedText;
                        $translations_short_description->save();
                    }
                }

                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 3)->where("for_id", $product->sku)->first();
                if (!$validate_translation) {
                    if($product->description) {

                        $textToTranslate = $product->description;
                        $chunkSize = 1000; // Número de caracteres por fragmento
                        $textChunks = str_split($textToTranslate, $chunkSize);
                        $translatedChunks = [];
                        foreach ($textChunks as $chunk) {
                            $translatedChunk = $tr->setSource('es')->setTarget($languaje->code)->translate($chunk);
                            $translatedChunks[] = $translatedChunk;
                        }
                        $translatedText = implode('', $translatedChunks);

                        $translation_description =  new Translations;
                        $translation_description->languaje_id = $languaje->id;
                        $translation_description->setting_store_id = 3;
                        $translation_description->for = "product";
                        $translation_description->for_id = $product->sku;
                        $translation_description->value = $translatedText;
                        $translation_description->save();
                    }
                }
                $product_update = Product::findOrFail($product->id);
                $product_update->translate_status = 1;
                $product_update->save();

            }

            foreach ($tags as $tag) {
                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 4)->where("for_id", $tag->id)->first();
                if (!$validate_translation) {
                    $translation_tags =  new Translations;
                    $translation_tags->languaje_id = $languaje->id;
                    $translation_tags->setting_store_id = 4;
                    $translation_tags->for = "tags";
                    $translation_tags->for_id = $tag->id;
                    $translation_tags->value = $tr->setSource('es')->setTarget($languaje->code)->translate($tag->name);
                    $translation_tags->save();

                    $tag_update = Tag::findOrFail($tag->id);
                    $tag_update->translate_status = 1;
                    $tag_update->save();
                }
            }

            foreach ($categories as $category) {
                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 5)->where("for_id", $category->id)->first();
                if (!$validate_translation) {
                    $translation_category =  new Translations;
                    $translation_category->languaje_id = $languaje->id;
                    $translation_category->setting_store_id = 5;
                    $translation_category->for = "categories";
                    $translation_category->for_id = $category->id;
                    $translation_category->value = $tr->setSource('es')->setTarget($languaje->code)->translate($category->name);
                    $translation_category->save();

                    $category_update = Categories::findOrFail($category->id);
                    $category_update->translate_status = 1;
                    $category_update->save();
                }
            }

            foreach ($attributes as $attr) {
                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 6)->where("for_id", $attr->id)->first();
                if (!$validate_translation) {
                    $translation_attributes =  new Translations;
                    $translation_attributes->languaje_id = $languaje->id;
                    $translation_attributes->setting_store_id = 6;
                    $translation_attributes->for = "attributes";
                    $translation_attributes->for_id = $attr->id;
                    $translation_attributes->value = $tr->setSource('es')->setTarget($languaje->code)->translate($attr->name);
                    $translation_attributes->save();

                    $attribute_update = Attribute::findOrFail($attr->id);
                    $attribute_update->translate_status = 1;
                    $attribute_update->save();
                }

            }

            foreach ($attribute_values as $attr_val) {
                $validate_translation = Translations::where("languaje_id", $languaje->id)->where("setting_store_id", 7)->where("for_id", $attr_val->id)->first();
                if (!$validate_translation) {
                    $translation_attribute_value =  new Translations;
                    $translation_attribute_value->languaje_id = $languaje->id;
                    $translation_attribute_value->setting_store_id = 7;
                    $translation_attribute_value->for = "attributes_values";
                    $translation_attribute_value->for_id = $attr_val->id;
                    $translation_attribute_value->value = $tr->setSource('es')->setTarget($languaje->code)->translate($attr_val->value);
                    $translation_attribute_value->save();

                    $attribute_update_value = AttributeValue::findOrFail($attr_val->id);
                    $attribute_update_value->translate_status = 1;
                    $attribute_update_value->save();
                }
            }

        }

        return redirect("/");
    }

    public function getTranslate($id)
    {
        $product = Product::where("id", $id)->first();
        $translation = Translations::where("for_id", $product->sku)->get();
        return response()->json($translation);
    }
}
