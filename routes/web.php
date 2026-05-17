<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AttributesController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AttributeValueController;
use App\Http\Controllers\ManifiestoController;
use App\Http\Controllers\OrderNotesController;
use App\Http\Controllers\OrderProductsController;
use App\Http\Controllers\CostumersController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\FormColumnController;
use App\Http\Controllers\CountriesController;
use App\Http\Controllers\DeliveryDateController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LogisticsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogSliderController;
use App\Http\Controllers\TranslationsController;
use App\Http\Controllers\InventoriesController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\ShippingPromotionController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SuppliersBrandsController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ShippingClassController;
use App\Http\Controllers\ShippingSedeController;
use App\Http\Controllers\ShippingZonesController;
use App\Http\Controllers\ShippingZoneMethodController;
use App\Http\Controllers\ShippingZoneLocationController;
use App\Http\Controllers\ShippingRuleController;
use App\Http\Controllers\DropzoneController;
use App\Http\Controllers\TransactionalController;
use App\Http\Controllers\ProductImportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\SelectionsController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\BlogConfigController;
use App\Http\Controllers\BillsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryNoteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ShippingAgencyMethodController;
use App\Http\Controllers\LogisticsGroupController;
use App\Http\Controllers\FullCalenderController;
//use App\Http\Controllers\FeedController;
use App\Http\Controllers\DownloadsController;
use App\Http\Controllers\HistoricalController;

use Illuminate\Support\Facades\Route;

// Route::get('/feed.xml', [FeedController::class, 'generateGoogleFeed'])->name('google.feed');

Route::get('/imports/products', function () {
    return view('importsProduct');
});

Route::get('/exports/config', [ExportController::class, 'config'])->name('exports.config');
Route::post('/exports/save', [ExportController::class, 'save'])->name('exports.save');

Route::get('/exports/products/example-simple/', [ProductController::class, 'export'])->name('example-simple');
Route::get('/exports/products/{type}', [ExportController::class, 'index']);
Route::post('/exports/products', [ExportController::class, 'json']);
Route::get('/exports/orders/{type}', [ExportController::class, 'index']);
Route::post('/exports/orders', [ExportController::class, 'json']);
Route::get('/export-products', [ExportController::class, 'exportProducts'])->name('export-products');

Route::get('/get_product_no_inventory', [ProductController::class, 'obtenerProductosSinInventario'])->name('export-get_product_no_inventory');

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar-calendar');
Route::get('/json', [CalendarController::class, 'json'])->name('calendar-json');
Route::post('/destroy', [CalendarController::class, 'destroy'])->name('calendar.destroy');
Route::post('/store', [CalendarController::class, 'store'])->name('calendar.store');

Route::post('/new-item-order-ecommerce', [OrdersController::class, 'newItemOrderEcommerce'])->name('new-item-order-ecommerce');
Route::get('get_cities_html/{code}', [OrdersController::class, 'getCitiesHtml']);
Route::get('/delivery_forecast', [OrdersController::class, 'getDeliveryForecast'])->name('orders-deliveryforecast');
Route::get('/export-orders', [OrdersController::class, 'exportOrders'])->name('export-orders');
Route::post('/orders/status_id', [OrdersController::class, 'updateStatusID'])->name('orders.status_id');

Route::get('/export-brand', [BrandController::class, 'exportBrand'])->name('export-brand');
Route::get('/import-brand', function () {
    return view('importsBrands');
});
Route::get('/import-suppliers-brands', function () {
    return view('importsBrandsBySuppliers');
});
Route::post('/import-brand/file', [BrandController::class, 'importBrand'])->name('/import-brand/file');
Route::post('/import/supplier/brand', [SuppliersBrandsController::class, 'importSupplierBrands'])->name('import.supplierbrands');
Route::post('/get', [SuppliersBrandsController::class, 'get'])->name('getSupplierBrands');

Route::post('/categories/{id}/status', [CategoriesController::class, 'updateStatus']);
Route::post('/brands/{id}/status', [BrandController::class, 'updateStatus']);
Route::post('/blog_categories/{id}/status', [BlogCategoryController::class, 'updateStatus']);

Route::get('/obtener_producto_brand/{id}', [BrandController::class, 'obtenerPorMarca'])->name('obtener_producto_brand');
Route::get('/obtener_producto_etiqueta/{id}', [TagsController::class, 'obtenerPorEtiqueta'])->name('obtener_producto_etiqueta');
Route::get('/obtener_producto_categoria/{id}', [CategoriesController::class, 'obtenerPorCategoria'])->name('obtener_producto_categoria');

Route::delete('/eliminar_meta/{id}', [FormColumnController::class, 'eliminar_meta'])->name('eliminar_meta');
Route::delete('/eliminar/{id}', [DeliveryDateController::class, 'eliminar'])->name('eliminar');
Route::delete('/eliminar_attrival/{id}', [AttributesController::class, 'deleteValue'])->name('eliminar_attrival');
Route::delete('/eliminar_catimage/{id}', [CategoriesController::class, 'deleteImageCat'])->name('eliminar_catimage');
Route::delete('/eliminar_blogimageslid/{id}', [BlogSliderController::class, 'deleteImageBlogSlider'])->name('eliminar_blogimageslid');
Route::delete('/blog_categoryimg/{id}', [BlogCategoryController::class, 'deleteImageCatBlog'])->name('blog_categoryimg');
Route::delete('/delete_language_img/{id}', [LanguagesController::class, 'deleteImageLangBlog'])->name('delete_language_img');
Route::delete('/delete_country_img/{id}', [CountriesController::class, 'deleteImageCountry'])->name('delete_country_img');

Route::post('/excluir-manifiesto', [ManifiestoController::class, 'excludeManifiesto'])->name('excluir-manifiesto');

Route::post('actualizar-imagenes-productos', [ProductController::class, 'updateProductImages'])->name('actualizar.imagenes.productos');
Route::post('actualizar-precios-productos', [ProductController::class, 'updateProductPrices'])->name('actualizar.precios.productos');
Route::post('product/update/image', [ProductController::class, 'updateProductImage'])->name('product.update.image');
Route::post('variation/update/image', [ProductController::class, 'updateVariationImage'])->name('variation.update.image');
Route::post('variation/update/position', [ProductController::class, 'updateVariationPosition'])->name('variation.update.position');
Route::get('variations/update/positions', [ProductController::class, 'updateVariationsPositions'])->name('variations.update.positions');

Route::delete('/delete_variation/{id}', [ProductController::class, 'deleteVariation'])->name('delete_variation');
Route::post('/delete-gallery-pdf', [ProductController::class, 'deleteImagePDF'])->name('delete-gallery-pdf');
Route::post('/delete-gallery-images', [ProductController::class, 'deleteImageGallery'])->name('delete-gallery-images');
Route::post('/delete-primary-images', [ProductController::class, 'deleteImagePrimary'])->name('delete-primary-images');
Route::post('/delete-gallery-images-variation', [ProductController::class, 'deleteImageGalleryVariation'])->name('delete-gallery-images-variation');
Route::get('/list-product-order-html', [ProductController::class, 'listProductOrderHtml']);
Route::get('/list-variations-product-order-html', [ProductController::class, 'listVariationsProductOrderHtml']);
Route::post('/process_seo', [ProductController::class, 'processSeo'])->name("process_seo");
Route::get('/process_all_seo', [ProductController::class, 'processAllSeo'])->name("process_all_seo");

Route::get('/generar-manifiesto/{id}', [ManifiestoController::class, 'generarManifiesto'])->name('manifiestos.one');
Route::get('/generar-manifiesto', [ManifiestoController::class, 'generarTodosManifiestos'])->name('manifiestos.all');

Route::resource('manifiestos', ManifiestoController::class)->except(['show']);

Route::resource('shipping_promotions', ShippingPromotionController::class)->except(['show']);
Route::post('/shipping_promotions/test_email', [ShippingPromotionController::class, 'test_email']);
Route::get('/email_campaigns', [ShippingPromotionController::class, 'email_campaigns']);
Route::get('/shipping_promotions/json', [ShippingPromotionController::class, 'json'])->name("shipping_promotions.json");
Route::get('/activate/{id}', [ShippingPromotionController::class, 'activate'])->name("activate");

Route::get('/programming', [FullCalenderController::class, 'index'])->name("programming");
Route::post('/programming/ajax', [FullCalenderController::class, 'ajax'])->name("programming.ajax");

Route::resource('logistics', LogisticsController::class)->except(['show']);

Route::resource('blog_category', BlogCategoryController::class)->except(['show']);

Route::resource('blog', BlogController::class)->except(['show']);
Route::post('/blogs/{id}/status', [BlogController::class, 'updateStatus']);
Route::delete('/eliminar_blogimage/{id}', [BlogController::class, 'deleteImageBlog'])->name('eliminar_blogimage');
Route::get('/blogs/json', [BlogController::class, 'json']);

Route::get('blog/config', [BlogConfigController::class, "blogConfig"])->name('blog.config');
Route::post('blog/config/update', [BlogConfigController::class, "configUpdate"])->name('config.update');

Route::resource('blog_slider', BlogSliderController::class)->except(['show']);
Route::resource('idiomas', LanguagesController::class)->except(['show']);
Route::resource('translations', TranslationsController::class)->except(['show']);
Route::resource('menu', MenuController::class)->except(['show']);

Route::resource('brands', BrandController::class)->except(['show']);
Route::resource('suppliers', SupplierController::class)->except(['show']);
Route::resource('attribute_value', AttributeValueController::class)->except(['show']);
Route::resource('costumers', CostumersController::class)->except(['show']);

Route::resource('orders', OrdersController::class)->except(['show']);
Route::resource('order_products', OrderProductsController::class)->except(['show']);
Route::resource('order_notes', OrderNotesController::class)->except(['show']);

Route::resource('attributes', AttributesController::class)->except(['show']);
Route::resource('categories', CategoriesController::class)->except(['show']);

Route::resource('settings', SettingsController::class)->except(['show']);
Route::get('settings/home', [SettingsController::class, "home"])->name('settings.home');
Route::post('settings/store', [SettingsController::class, "store"])->name('settings.store');

Route::resource('pages', PagesController::class)->except(['show']);
Route::get('pages/json', [PagesController::class, "json"])->name('pages/json');
Route::get('pages/add-menu', [PagesController::class, "add_menu"])->name('pages/add-menu');
Route::post('pages/store-menu', [PagesController::class, "store_menu"])->name('pages/store-menu');
Route::get('pages/edit-menu', [PagesController::class, "edit_menu"])->name('pages/edit-menu');
Route::post('pages/update-menu', [PagesController::class, "update_menu"])->name('pages/update-menu');
Route::get('pages/destroy-menu', [PagesController::class, "destroy_menu"])->name('pages/destroy-menu');
Route::get('pages/validate-url', [PagesController::class, "validate_url"])->name('pages/validate-url');

Route::resource('paises', CountriesController::class)->except(['show']);
Route::resource('brand_country', DeliveryDateController::class)->except(['show']);

Route::resource('library', LibraryController::class)->except(['show']);
Route::get('library/json', [LibraryController::class, "json"])->name('library.json');
Route::get('library/remanufacture', [LibraryController::class, "remanufacture"])->name('library.remanufacture');
Route::get('library/process', [LibraryController::class, "process"])->name('library.process');
Route::get('library/backup', [LibraryController::class, "backup"])->name('library.backup');
Route::get("library/download/{file}", [LibraryController::class, "library_download"])->name("library.download");
Route::get('library/process/download', [LibraryController::class, "process_download"])->name('library.process.download');
Route::get('process/rename/images/url', [LibraryController::class, "process_rename_images_url"])->name('process.rename.images.url');

Route::resource('contact', ContactController::class)->except(['show']);
Route::get('contacts_brevo', [ContactController::class, "contacts_brevo"])->name("contacts.brevo");
Route::get('contact/json', [ContactController::class, "json"])->name("contact.json");
Route::get('contact/product/show', [ContactController::class, "product_show"])->name("contact.product.show");

// NEWSLETTER
Route::post('restore_password', [ContactController::class, "send_restore_password"])->name("contact.restore_password");  //Send restore password.
Route::post('send_subscriber', [ContactController::class, "send_subscriber"])->name("contact.send_subscriber");  //Send subcriber newletter.
Route::post('register/verify', [ContactController::class, 'register_verify'])->name("contact.register_verify");  //Last send subcriber newletter.
Route::post('send_user_register', [ContactController::class, 'send_user_register'])->name("contact.send_user_register");  //Send email user register.
Route::post('last_send_user_register', [ContactController::class, 'last_send_user_register'])->name("contact.last_send_user_register");  //Last send email user register.
Route::post('send_notify_order', [OrdersController::class, 'send_notify_order'])->name("order.send_notify_order");  //Send notify order.
Route::post('send_notify_confirm_order', [OrdersController::class, 'send_notify_confirm_order'])->name("order.send_notify_confirm_order");  //Send notify confirm order.
Route::post('send_notification_stock', [ContactController::class, 'send_notification_stock'])->name("contact.send_notification_stock");  //Send notification stock.
Route::get('sincronizar/historicals', [ContactController::class, 'sincronizar_historicals'])->name("sincronizar.historicals");

Route::resource('tags', TagsController::class)->except(['show']);
Route::resource('imports/meta', FormColumnController::class)->except(['show']);

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');

Route::middleware('mverde')->group(function () {
    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/', function () {
        return redirect('/dashboard');
    });

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('logistics', LogisticsController::class)->except(['show']);
    Route::resource('languages', LanguagesController::class)->except(['show']);
    Route::resource('translations', TranslationsController::class)->except(['show']);
    Route::resource('menu', MenuController::class)->except(['show']);

    Route::resource('brands', BrandController::class)->except(['show']);
    Route::resource('suppliers', SupplierController::class)->except(['show']);
    Route::resource('attribute_value', AttributeValueController::class)->except(['show']);
    Route::resource('costumers', CostumersController::class)->except(['show']);

    Route::resource('coupons', CouponController::class)->except(['show']);
    Route::get('coupons/json', [CouponController::class, "json"])->name('coupons/json');

    Route::resource('orders', OrdersController::class)->except(['show']);
    Route::get('orders/{order}/print', [OrdersController::class, 'printOrder'])->name('orders.print');
    Route::resource('order_products', OrderProductsController::class)->except(['show']);
    Route::resource('order_notes', OrderNotesController::class)->except(['show']);

    // Delivery Notes (Albaranes)
    Route::resource('delivery-notes', DeliveryNoteController::class)->except(['edit']);
    Route::get('delivery-notes/create/{order}', [DeliveryNoteController::class, 'create'])->name('delivery-notes.create.order');
    Route::get('orders/{order}/pending-products', [OrdersController::class, 'getPendingProducts'])->name('orders.pending-products');
    Route::patch('delivery-notes/{deliveryNote}/status', [DeliveryNoteController::class, 'updateStatus'])->name('delivery-notes.update-status');

    Route::resource('attributes', AttributesController::class)->except(['show']);

    Route::resource('categorias', CategoriesController::class)->except(['show']);

    Route::resource('paises', CountriesController::class)->except(['show']);
    Route::resource('brand_country', DeliveryDateController::class)->except(['show']);

    Route::resource('tags', TagsController::class)->except(['show']);
    Route::resource('imports/meta', FormColumnController::class)->except(['show']);

    Route::get('/imports', function () {
        return view('imports');
    });

    Route::resource('templates', TemplateController::class)->except(['show']);
    Route::get('emails_templates/{folder}/{template}', [TemplateController::class, "emails_templates"]);
    Route::get("template_download/{file}", [TemplateController::class, "template_download"])->name("template_download");
    Route::get("templates/json/{type}", [TemplateController::class, "json"])->name("template.json");

    Route::get('/import-form', [InventoriesController::class, 'importForm']);
    Route::post('import', [InventoriesController::class, 'import'])->name('inventories.import');

    Route::get('products/json', [ProductController::class, 'json'])->name('products.json');
    Route::post('variations/images', [ProductController::class, 'addVariationImages'])->name('variation.images');
    Route::post('products/images', [ProductController::class, 'addProductsImages'])->name('products.images');
    Route::post('products/pdfs', [ProductController::class, 'addProductsPDFS'])->name('products.pdfs');
    Route::get('/clear_view', [ProductController::class, 'clearView']);
    Route::post('/update_status', [ProductController::class, 'updateStatus']);
    Route::post('/update_status_variation', [ProductController::class, 'updateStatusVariation']);
    Route::post('/exist_product', [ProductController::class, 'exist_product'])->name("exist_product");

    Route::get('/imports/products', [ProductImportController::class, 'index']);
    Route::post('import/products', [ProductImportController::class, 'import'])->name('products.import');
    Route::post('/import', [ProductImportController::class, 'import'])->name('import');
    Route::post('/form_import', [ProductImportController::class, 'formImport'])->name('form_import');
    Route::post('/import/report', [ProductImportController::class, 'report']);
    Route::get('/import/json', [ProductImportController::class, 'json']);

    Route::get('/translations-automatic', [TranslationsController::class, 'translateAutomatic']);

    Route::resource('shippingzonelocations', ShippingZoneLocationController::class);
    Route::resource('shippingzones', ShippingZonesController::class);
    Route::resource('shippingzonemethods', ShippingZoneMethodController::class);
    Route::resource('shippingclass', ShippingClassController::class);
    Route::resource('shippingsede', ShippingSedeController::class);
    Route::resource('shippingagencymethods', ShippingAgencyMethodController::class);

    Route::resource('shippingmethodsrules', ShippingRuleController::class);
    Route::post('shippingmethodsrules/import', [ShippingRuleController::class, 'import'])->name('shippingmethodsrules.import');
    Route::controller(DropzoneController::class)->group(function () {
        Route::get('dropzone', 'index');
        Route::post('dropzone/store', 'store')->name('dropzone.store');
    });

    Route::resource('selections', SelectionsController::class);
    Route::get('selections_json', [SelectionsController::class, 'json'])->name("selections.json");
    Route::get('selections_products/{id}', [SelectionsController::class, 'products'])->name("selections.products");

    Route::resource('logistics_group', LogisticsGroupController::class);
    Route::get('logistics_group_json', [LogisticsGroupController::class, 'json'])->name("logistics_group.json");

    Route::resource('downloads', DownloadsController::class)->except(['show']);
    Route::get("download/download/{file}", [DownloadsController::class, "download"])->name("download");

    Route::resource('historicals', HistoricalController::class)->except(['show']);
});

// Create Product
Route::get('/sincronizar-attributos', [AttributesController::class, 'syncAttributesCRM']);

Route::get('/sincronizar-etiquetas', [TagsController::class, 'syncTagsCRM']);

Route::get('/update/sincronizar-categorias', [CategoriesController::class, 'updateCategoriesWithParent']);

Route::get('/generate-token', [TokenController::class, 'generateToken']);

Route::resource('/transactional', TransactionalController::class);
Route::get('/notifys_types', [TransactionalController::class, 'notifys_types'])->name('notifys_types');
Route::get('/get_notifys_types/{id}', [TransactionalController::class, 'get_notifys_types'])->name('get_notifys_types');
Route::get('/notifys_clients', [TransactionalController::class, 'notifys_clients'])->name('notifys_clients');
Route::post('/send_notify_client', [TransactionalController::class, 'send_notify_client'])->name('send_notify_client');
Route::get('/transactional/test', [TransactionalController::class, 'test'])->name('notifys_test');
Route::get('/transactional_json', [TransactionalController::class, 'json'])->name('transactional.json');

Route::get('/jodit', [MenuController::class, 'jodit'])->name('livewire.jodit');

/************** Test */
Route::get('/editor', [TestController::class, 'editor'])->name('test.editor');
Route::get('/slider', [TestController::class, 'slider'])->name('test.slider');
Route::get('/tiny', [TestController::class, 'tiny'])->name('test.tiny');
Route::get('/quill', [TestController::class, 'quill'])->name('test.quill');

Route::get('/main', [TestController::class, 'main'])->name('test.main');
Route::get('/jodit_test', [TestController::class, 'jodit'])->name('test.jodit');
Route::post('/jodit_store', [TestController::class, 'jodit_store'])->name('test.jodit_store');

Route::get('/phpinfo', [TestController::class, 'phpinfo'])->name('test.phpinfo');

Route::resource('bills', BillsController::class)->except(['show']);
Route::get("bills/json", [BillsController::class, "json"])->name("bills.json");
Route::post("bills/number", [BillsController::class, "number"])->name("bills.number");
Route::get("bills/{order_id}", [BillsController::class, "show"])->name("bills.show");
Route::get("bills/download/{file}", [BillsController::class, "download"])->name("bills.download");
Route::post("bills/invoices", [BillsController::class, "invoices_list"])->name("bills.invoices");
Route::post("bills/destroy", [BillsController::class, "destroy"])->name("bills.destroy");

Route::get('/clear-cache', [AdminController::class, "clearStoreCache"])->name('clear-cache');
