<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\Categories;

use App\Http\Controllers\API\V1\SuppliersBrandsController;
use App\Http\Controllers\AttributesController;
use App\Http\Controllers\OrderProductsController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductOrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\CostumersController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogSliderController;
use App\Http\Controllers\TranslationsController;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\CoinsController;
use App\Http\Controllers\TransactionalController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ShippingPromotionController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SelectionsController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\BlogConfigController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\TPVirtualBBVAController;
use App\Http\Controllers\PagesController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/generateToken', [TokenController::class, 'generateToken']);

Route::get('/get_coins', [CoinsController::class, 'getCoins']);

Route::post('create/attribute', [AttributesController::class, 'createAtribute']);
Route::get('attributes', [AttributesController::class, 'getAttributes']);
Route::get('attributes/{id}', [AttributesController::class, 'getAttributeEdit']);
Route::get('get_attributes_search', [AttributesController::class, 'getAttributesSearch']);

Route::post('/update', [OrdersController::class, 'updateStatusRecibelo']);

Route::delete('orders/product/{id}', [OrderProductsController::class, 'deleteAPI']);

Route::delete('library/delete/{id}', [LibraryController::class, 'deleteVariationImage']);
Route::get('process/rename/images/url', [LibraryController::class, "process_rename_images_url"])->name('process.rename.images.url');

Route::get('/categories', function () {
    return Categories::with('children')->whereNull('parent_id')->get();
});
Route::get('/get_categories_json', [CategoriesController::class, 'getCategoriesJson']);
Route::get('/get_categories', [CategoriesController::class, 'getCategories']);
Route::get('/get_categories/{id}', [CategoriesController::class, 'getCategory']);
Route::get('/categories/parent/{parent_id}', [CategoriesController::class, 'getCategoryByParentId']);
Route::post('/categories/save_menu/{id}', [CategoriesController::class, 'saveMenuHTML']);
Route::get('/categories/{childCategoryId}/parents', [CategoriesController::class, 'getParentCategories']);
Route::get('/get_categories_all', [CategoriesController::class, 'getCategoriesAll'])->name("exportacion.categories");
Route::get('/get_categories_build_tree/{cat_id}', [CategoriesController::class, 'getCategoriesBuildTree']);
Route::get('/get_total_categories/{level}/{cat_id}', [CategoriesController::class, 'getTotalCategories']);
Route::get('/get_categories_tree/{category_id}/{level}', [CategoriesController::class, 'getCategoriesTree']);
Route::get('/get_categories_group/{level}/{cat_id}', [CategoriesController::class, 'getCategoriesGroup']);
Route::get('/get_category_slug/{slug}', [CategoriesController::class, 'getCategorySlug']);

Route::get('/get_max', [ProductController::class, 'getMax']);
Route::get('/get_banner/{offset}', [ProductController::class, 'getBanner']);
Route::get('/get_featured_products', [ProductController::class, 'getFeaturedProducts']);

Route::get('/get_top_trending_products', [ProductController::class, 'topTrendingProducts']);
Route::post('/get_top_trending_products_html', [ProductController::class, 'topTrendingProductsHtml']);
Route::post('/get_top_trending_products_html_new', [ProductController::class, 'topTrendingProductsHtmlNew']);

Route::get('/get_product_data/{product_id}', [ProductController::class, 'getProductData']);
Route::post('/get_product_data_html/{product_id}', [ProductController::class, 'getProductDataHtml']);
Route::get('/get_weekly_best_deals', [ProductController::class, 'getWeeklyBestDeals']);
Route::get('/get_browser_recent_post', [ProductController::class, 'getBrowserRecentPost']);
Route::get('/get_new_products', [ProductController::class, 'getNewProducts']);
Route::get('/get_data_product/{product_id}', [ProductController::class, 'getDataProduct']);
Route::get('/get_data_product_sku/{sku}', [ProductController::class, 'getDataProductSku']);
Route::get('/get_data_product_despublic/{product_id}', [ProductController::class, 'getDataProductDespublic']);
Route::get('/get_data_product_crm/{product_id}/{variation_id}', [ProductController::class, 'getDataProductCrm']);
Route::get('/process_all_seo', [ProductController::class, 'processAllSeo']);
Route::post('/data_to_validate_product', [ProductController::class, 'data_to_validate_product']);

Route::get('/get_related_blog_sku/{sku}', [ProductController::class, 'getRelatedBlogSku']);
Route::get('/get_related_product_sku/{sku}', [ProductController::class, 'getRelatedProductSku']);

/*Exportacion rapida*/
Route::get('/get_exportacion_basic_products', [ProductController::class, 'getExportacionBasicProducts'])->name("exportacion.products");

Route::get('/get_shop_grid_products/{category_id}/{size_page}/{criteria}/{precios}/{level}/{brand}/{attribute}', [ProductController::class, 'shopGridProducts']);
Route::get('/get_shop_grid_products_html/{category_id}', [ProductController::class, 'shopGridProductsHtml']);
Route::get('/get_best_selling/{limit}', [ProductController::class, 'getBestSelling']);
Route::get('/get_products/{category_id}', [ProductController::class, 'getProducts']);
Route::post('/management_cost', [ProductController::class, 'getManagementCost']);

Route::get('/get_product_sku/{sku}', [ProductController::class, 'getProductSKU']);
Route::get('/products', [ProductController::class, 'show']);
Route::get('/products/{id}', [ProductController::class, 'getProduct']);
Route::post('products/create', [ProductOrderController::class, 'store']);

Route::post('customer/create', [CostumersController::class, 'store']);

Route::get('get_orders', [OrdersController::class, 'getOrders']);
Route::get('get_orders_clients/{client_id}', [OrdersController::class, 'getOrdersClients']);
Route::get('get_order/{id}', [OrdersController::class, 'getOrder']);
Route::post('neworder', [OrdersController::class, 'newOrder']);
Route::post('neworderecommerce', [OrdersController::class, 'newOrderEcommerce']);
Route::delete('order/{id}', [OrdersController::class, 'delete']);
Route::delete('order/{id}', [OrdersController::class, 'delete']);
Route::get('get_shipping_address/{id}', [OrdersController::class, 'getShippingAddress']);
Route::post('get_shipping_costs', [OrdersController::class, 'getShippingCosts']);
Route::get('get_shipping_zone_location/{shipping_state}', [OrdersController::class, 'getShippingZoneLocation']);
Route::post('get_shipping_customer', [OrdersController::class, 'getShippingCustomer']);

Route::post('get_delivery_forecast', [OrdersController::class, 'getDeliveryForecast']);

Route::get('get_countries_all', [OrdersController::class, 'getCountriesAll']);
Route::get('get_countries_all_html', [OrdersController::class, 'getCountriesAllHtml']);
Route::get('get_cities/{code}', [OrdersController::class, 'getCities']);
Route::get('get_cities_html/{code}', [OrdersController::class, 'getCitiesHtml']);
Route::get('get_provinces_all', [OrdersController::class, 'getProvincesAll']);
Route::get('get_provinces/{code}', [OrdersController::class, 'getProvinces']);
Route::get('get_provinces_zone/{code}', [OrdersController::class, 'getProvincesZone']);
Route::get('get_provinces_html/{code}', [OrdersController::class, 'getProvincesHtml']);
Route::get('get_types_payment', [OrdersController::class, 'getTypesPayment']);

Route::get('get_languages', [LanguagesController::class, 'getLanguages']);

Route::get('get_countries', [CountriesController::class, 'getCountries']);

// Blogs
Route::get('get_blogs/{category_id?}/{criteria?}', [BlogController::class, 'getBlogs']);
Route::get('get_blog/{id}', [BlogController::class, 'getBlog']);
Route::get('get_blogs_recent', [BlogController::class, 'getBlogsRecent']);

Route::get('blogs_categories', [BlogCategoryController::class, 'getBlogsCategories']);
Route::get('blogs_slider', [BlogSliderController::class, 'getBlogsSlider']);

//API Interna
Route::get('V1/getMarcaPorSulplidores/{idSuplidor}', [SuppliersBrandsController::class, 'marcaSulplidores']);
Route::post('V1/addMarcaPorSulplidores/{idSuplidor}/{idMarca}', [SuppliersBrandsController::class, 'addMarcaSulplidores']);
Route::delete('V1/deleteMarcaSulplidores/{idSuplidorMarca}', [SuppliersBrandsController::class, 'deleteMarcaSulplidores']);
Route::get('V1/getDetalleMarca/{id}', [SuppliersBrandsController::class, 'getDetalleMarca']);
Route::post('V1/updateMarcaSulplidores', [SuppliersBrandsController::class, 'updateMarcaSulplidores']);
Route::post('V1/updateAllMarcaSuplidores', [SuppliersBrandsController::class, 'updateAllMarcaSuplidores']);

Route::get('get_supplier_brand/{id}', [SuppliersBrandsController::class, 'getSupplierBrand']);

// NEWSLETTER
Route::post('send_restore_password', [ContactController::class, 'send_restore_password']);  //Send restore password.
Route::post('send_subscriber', [ContactController::class, 'send_subscriber']);  //Send subcriber newletter.
Route::post('register/verify', [ContactController::class, 'register_verify']);  //Last send subcriber newletter.
Route::post('send_user_register', [ContactController::class, 'send_user_register']);  //Send email user register.
Route::post('send_notify_order', [ContactController::class, 'send_notify_order']);  //Send notify order.
Route::post('send_notify_confirm_order', [ContactController::class, 'send_notify_confirm_order']);  //Send notify confirm order.
Route::post('last_send_user_register', [ContactController::class, 'last_send_user_register']);  //Last send email user register.
Route::get('get_options/{id}', [ContactController::class, 'getOptions']);
//
Route::get('unsubscribe_newletter/{code}', [ContactController::class, 'unsubscribe_newletter']);  //Send unsubscribe newletter.
//
Route::post('send_contact', [ContactController::class, 'send_contact']);
Route::post('send_notification_stock', [ContactController::class, 'send_notification_stock']);
Route::post('add_notification_stock', [ContactController::class, 'add_notification_stock']);
// Exportacion rapida
Route::get('/get_exportacion_basic_contacts', [ContactController::class, 'getExportacionBasicContacts'])->name("exportacion.contacts");

// TRADUCCIONES
Route::get('get_translate/{id}', [TranslationsController::class, 'getTranslate']);

// NOTIFYS TYPES
Route::get('/get_notifys_types', [TransactionalController::class, 'get_notifys_types'])->name('get_notifys_types');
Route::get('/get_notifys_clients', [TransactionalController::class, 'get_notifys_clients'])->name('get_notifys_clients');

// Peticiones multiples
Route::get("/get_controller", [StoreController::class, "get_controller"]);
Route::get("/get_home", [StoreController::class, "get_home"]);

Route::post("/get_shipping_promotion", [ShippingPromotionController::class, "getShippingPromotion"]);
Route::post("/get_selections", [ShippingPromotionController::class, "getSelections"]);
Route::post("/get_products", [ShippingPromotionController::class, "getProducts"]);
Route::post("/get_coupones", [ShippingPromotionController::class, "getCoup  ones"]);
Route::post("/get_articles_blog", [ShippingPromotionController::class, "getArticlesBlog"]);

Route::get("/get_config_banner", [SettingsController::class, "getConfigBanner"]);
Route::get("/get_config_featured", [SettingsController::class, "getConfigFeatured"]);
Route::get("/get_config_featured_brands", [SettingsController::class, "getConfigFeaturedBrands"]);

Route::get("/get_selection/{url}", [SelectionsController::class, "getSelection"]);
Route::get("/get_selections", [SelectionsController::class, "getSelections"]);
Route::get("/get_selection_products/{id}", [SelectionsController::class, "getProducts"]);

Route::get("/get_brands", [BrandController::class, "getBrands"]);
Route::get("/get_brand/{ids}", [BrandController::class, "getBrand"]);
Route::get('/get_brands_all', [BrandController::class, 'getBrandsAll'])->name("exportacion.brands");

Route::get("/get_blog_config", [BlogConfigController::class, "getBlogConfig"]);

Route::get('get_coupon/{id}', [CouponController::class, 'getCoupon']);
Route::post("/apply_voucher", [CouponController::class, "apply_voucher"])->name("coupon.apply_voucher");
Route::get('/coupons/applyCoupon', [CouponController::class, 'applyCoupon']);
Route::get('/coupons/active-percent', [CouponController::class, 'apiActivePercentDiscounts']);

Route::get('/get_exportacion_tags', [TagsController::class, 'getExportacionTags'])->name("exportacion.tags");

Route::post("/paypal/init", [PaypalController::class, "init"])->name("paypal.init");
Route::post("/paypal/orders", [PaypalController::class, "orders"])->name("paypal.orders");
Route::post("/paypal/capture", [PaypalController::class, "capture"])->name("paypal.capture");

Route::post("/tpvirtual_bbva/coins", [TPVirtualBBVAController::class, "get_coins"])->name("tpvirtual_bbva.coins");
Route::post("/tpvirtual_bbva/coin", [TPVirtualBBVAController::class, "get_coin"])->name("tpvirtual_bbva.coin");
Route::post("/tpvirtual_bbva/languages", [TPVirtualBBVAController::class, "get_languages"])->name("tpvirtual_bbva.languages");
Route::post("/tpvirtual_bbva/language", [TPVirtualBBVAController::class, "get_language"])->name("tpvirtual_bbva.language");
Route::post("/tpvirtual_bbva/create", [TPVirtualBBVAController::class, "create"])->name("tpvirtual_bbva.create");
Route::post("/tpvirtual_bbva/receive", [TPVirtualBBVAController::class, "receive"])->name("tpvirtual_bbva.receive");

Route::get("/get_pages", [PagesController::class, "get_pages"]);
Route::get("/get_page/{url}", [PagesController::class, "get_page"]);
Route::get("/get_header_menu", [PagesController::class, "get_header_menu"]);
Route::get("/get_footer_menu", [PagesController::class, "get_footer_menu"]);
