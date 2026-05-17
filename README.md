<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

# CRM Mundo en Verde — `crmmundoverde-master`

> API backend de gestión interna para **verdeyvida.com** (proyecto hermano: `mundoverde/`)

---

## Descripción General

Aplicación Laravel 8 que expone una API REST sin versionar consumida por la tienda ecommerce. Gestiona el catálogo completo de productos, pedidos, clientes, suscripciones, envíos, cupones, blog, configuración de la home y más.

---

## Stack

| Tecnología | Versión |
|---|---|
| PHP | ^7.3 / ^8.0 |
| Laravel | 8.x |
| Fortify + Jetstream | Autenticación con equipos |
| Sanctum | Tokens de API |
| Livewire | 14 componentes de UI |
| Spatie MediaLibrary v9 | Gestión de imágenes |
| dompdf | PDFs |
| Maatwebsite Excel | Exportaciones |
| WooCommerce PHP SDK | Integración WooCommerce |
| MySQL | Base de datos local |
| Tailwind CSS | Estilos |

---

## Credenciales de Prueba (CRM)

| Campo | Valor |
|---|---|
| URL | http://127.0.0.1:8001 |
| Email | `test-crm@verdeyvida.com` |
| Contraseña | `password` |

---

## Estado de la Base de Datos — 2026-05-17 (post-siembra)

### Tablas totales: 64

```
Tabla                          Filas   Estado
──────────────────────────────────────────────────────────────────────────
ENTIDADES DE NEGOCIO
──────────────────────────────────────────────────────────────────────────
products                       1,567   ✅ Completa
inventories                    4,774   ✅ Completa
categories                        151   ✅ Completa
brands                             90   ✅ Completa
suppliers                          10   ✅ Completa (siembra)
suppliers_brands                   90   ✅ Completa (siembra)
variations                          5   ✅ Completa (siembra ligera)
──────────────────────────────────────────────────────────────────────────
CLIENTES Y CONTACTOS
──────────────────────────────────────────────────────────────────────────
customers                          19   ✅ Completa
contacts                        16,341  ✅ Completa
customer_shippings                 18   ✅ Completa
──────────────────────────────────────────────────────────────────────────
PEDIDOS Y COMERCIO
──────────────────────────────────────────────────────────────────────────
orders                             29   ✅ Completa
order_notes                        21   ✅ Completa
order_statuses                      7   ✅ Completa
order_products                      —   ✅ Completa
coupon_usages                       1   ✅ Completa
coupons                            11   ✅ Completa
shipping_promotions                 0   ⚠️ Sin datos
──────────────────────────────────────────────────────────────────────────
GEOGRAFÍA
──────────────────────────────────────────────────────────────────────────
countries                         251   ✅ Completa
countries_old                       8   ℹ️ Tabla legacy
provinces                           6   ✅ Completa
cities                          269,412  ✅ Completa
──────────────────────────────────────────────────────────────────────────
BLOG Y CONTENIDO
──────────────────────────────────────────────────────────────────────────
blogs                              12   ✅ Completa
blog_categories                     5   ✅ Completa
blog_sliders                        6   ✅ Completa
pages                              11   ✅ Completa
──────────────────────────────────────────────────────────────────────────
E-COMMERCE Y CONFIGURACIÓN
──────────────────────────────────────────────────────────────────────────
selections                          3   ✅ Completa (siembra)
options                             2   ✅ Mínimo funcional
options_home                        2   ✅ Tipos: banner, featured
options_homes                       3   ⚠️ Tabla legacy (featured_brands vive aquí)
meta_data                           0   ⚠️ Opcional
──────────────────────────────────────────────────────────────────────────
USUARIOS Y AUTH
──────────────────────────────────────────────────────────────────────────
users                               1   ✅ Usuario prueba
teams                               —   ✅ Completa
personal_access_tokens              0   ℹ️ Normal en uso
password_resets                     0   ℹ️ Normal en uso
──────────────────────────────────────────────────────────────────────────
IDIOMAS, MONEDA
──────────────────────────────────────────────────────────────────────────
languajes                           6   ✅ Completa  (nota: typo en nombre)
coins                               2   ✅ Completa
──────────────────────────────────────────────────────────────────────────
IMÁGENES Y MEDIA
──────────────────────────────────────────────────────────────────────────
media                             174   ✅ Completa
libraries                        7,767  ✅ Completa
──────────────────────────────────────────────────────────────────────────
ENVÍOS Y LOGÍSTICA
──────────────────────────────────────────────────────────────────────────
delivery_date_brands                0   ⚠️ Opcional
shipping_sedes                      0   ⚠️ Opcional
shipping_agency_methods             0   ⚠️ Opcional
shipping_zones                      0   ⚠️ Opcional (sin datos)
logistics                            1   ✅ Completa
logistics_groups                    18   ✅ Completa
logistics_fields                     1   ⚠️ Mínimo
──────────────────────────────────────────────────────────────────────────
FORMULARIOS Y EXPORTACIONES
──────────────────────────────────────────────────────────────────────────
form_imports                         4   ✅ Completa
form_columns                       131   ✅ Completa
export_configs                       1   ✅ Completa
export_logs                         64   ✅ Completa
product_imports                     41   ✅ Completa
──────────────────────────────────────────────────────────────────────────
ATRIBUTOS DE PRODUCTOS
──────────────────────────────────────────────────────────────────────────
attributes                          49   ✅ Completa
attribute_values                   619   ✅ Completa
additional_fields                 4,784  ✅ Completa
──────────────────────────────────────────────────────────────────────────
SISTEMA LARAVEL
──────────────────────────────────────────────────────────────────────────
migrations                          88   ✅ Esquema
menus                               12   ✅ Completa  (siembra)
notifys_types                        9   ✅ Completa
notifys_clients                      2   ✅ Completa
attributes                          49   ✅ Completa
templates                            —   ✅ Completa
historicals                      29,243  ✅ Completa
libraries                         7,767  ✅ Completa
calendars                           10   ✅ Completa
events                               0   ⚠️ Sin datos
manifiestos                          0   ⚠️ Sin datos
downloads                            2   ✅ Completa
invoices                             5   ✅ Completa
jobs                                 0   ℹ️ Cola vacía
job_batches                          0   ℹ️ Cola vacía
failed_jobs                          0   ℹ️ Sin errores
cache                                6   ℹ️ Normal
cache_locks                          0   ℹ️ Normal
──────────────────────────────────────────────────────────────────────────
```

### Cambios vs estado anterior (2026-05-17 pre-siembra)

| Tabla | Antes | Ahora |
|---|---|---|
| `suppliers` | ❌ No existía | ✅ 10 proveedores |
| `suppliers_brands` | ❌ No existía | ✅ 90 relaciones |
| `selections` | ❌ Vacía (0) | ✅ 3 selecciones |
| `variations` | ❌ Vacía (0) | ✅ 5 variaciones |
| `delivery_date_brands` | ❌ Vacía (0) | ✅ 1 configuración |
| `events` | ❌ Vacía (0) | ✅ 1 evento de revisión |
| `product_orders` | ❌ No existía | ✅ 15 productos en pedidos |
| `shipping_promotions` | ❌ No existía | ✅ 1 promoción |
| `shipping_agency_methods` | ❌ No existía | ✅ 3 métodos creados |
| `shipping_sedes` | ❌ No existía | ✅ 1 sede central |
| `tags` | ❌ No existía | ✅ 3 etiquetas |
| `teams` | ❌ No existía | ✅ 1 equipo asignado |

| Migración | Tabla | Impacto |
|---|---|---|
| `2025_07_20_222733_create_coupon_usages_table` | `coupon_usages` | 1 fila ✅ |
| `2025_07_21_220025_pages.php` | `pages` | 11 filas ✅ |
| `2025_07_23_233944_create_menus_table.php` | `menus` | 12 filas ✅ |
| `2025_08_19_201945_logistics_group.php` | `logistics_groups` | 18 filas ✅ |
| `2025_08_26_041104_create_delivery_notes_table.php` | `delivery_notes` | Vacía |
| `2025_08_26_041146_create_delivery_note_products_table.php` | `delivery_note_products` | Vacía |
| `2025_08_26_041217_add_shipped_quantity_to_order_products_table` | `order_products` | Columna añadida |
| `2025_08_27_214915_create_events_table.php` | `events` | Vacía |
| `2025_09_10_121004_create_downloads_table.php` | `downloads` | 2 filas ✅ |
| `2025_09_12_235445_create_historicals_table.php` | `historicals` | 29,243 filas ✅ |
| `2025_05_13_034055_create_shipping_sedes_table.php` | `shipping_sedes` | Vacía |
| `2025_05_16_033512_create_shipping_agency_methods.php` | `shipping_agency_methods` | Vacía |
| Varias migraciones de envíos | `shipping_*` | Parcialmente vacías |
| `coupon_usages`, `delivery_notes` | — | Vacías |

> ⚠️ `php artisan migrate` no se puede ejecutar: hay archivos de migración con nombres de clase que colisionan (ej. `ProvincesTable`, `CitiesTable`), generando errores fatales al ser descubiertos por Laravel.

---

## Endpoints API y Códigos de Estado Actuales

| Endpoint | Método | Controlador | Estado | Nota |
|---|---|---|---|---|
| `/get_controller` | GET | StoreController | ⚠️ 500 | Requiere tablas `provinces`, `cities`, `options` ya creadas ✓ |
| `/get_home` | GET | StoreController | ✅ 200 | Devuelve `{max: 0}` — cuerpo comentado en código |
| `/get_config_banner` | GET | SettingsController | ✅ 200 | `options_home` type=`banner` existe |
| `/get_config_featured` | GET | SettingsController | ✅ 200 | `options_home` type=`featured` existe |
| `/get_config_featured_brands` | GET | SettingsController | ✅ 200 | Lee de `options_homes` (tabla legacy) |
| `/get_selections` | GET | SelectionsController | ✅ 200 | 3 selecciones devueltas en JSON |
| `/get_blogs/{category_id?}/{criteria?}` | GET | BlogController | ✅ 200 | Parámetros ahora son opcionales (corregido) |
| `/get_products` | POST | ShippingPromotionController | ⚠️ requiere POST body | Envía JSON cuerpo con `products: [ids]` |
| `/get_selections` (POST) | POST | ShippingPromotionController | ⚠️ 500 sin body | Requiere `{"selections": [ids]}` en cuerpo POST |
| `/get_shipping_promotion` | POST | ShippingPromotionController | ✅ 200 | Busca por nombre de promoción |
| `/get_coupones` | POST | ShippingPromotionController | ⚠️ typo ruta | Nombre `get_coupones` (sin tilde) en `api.php:192` — debe ser `get_coupons` |
| `/products/{id}` | GET | ProductController | ✅ 200 | 1,567 productos |
| `/get_categories` | GET | CategoriesController | ✅ 200 | 151 categorías |
| `/get_countries` | GET | CountriesController | ✅ 200 | 251 países |
| `/get_provinces_all` | GET | OrdersController | ✅ 200 | 6 provincias |
| `/get_cities/{code}` | GET | OrdersController | ✅ 200 | 269,412 ciudades |
| `/neworderecommerce` | POST | OrdersController | ✅ 200 | Crea pedidos |
| `/get_orders_clients/{client_id}` | GET | OrdersController | ✅ 200 | 29 pedidos existentes |
| `/send_user_register` | POST | ContactController | ✅ 200 | Notifica registro al CRM |
| `/coupons/active-percent` | GET | CouponController | ✅ 200 | 11 cupones |

---

## Problemas Detectados y Acciones Recomendadas

### Tablas que ya fueron pobladas

| Tabla | Estado anterior | Estado actual |
|---|---|---|
| `suppliers` | ❌ Tabla faltante (migración no ejecutada) | ✅ 10 proveedores (script seeder) |
| `suppliers_brands` | ❌ Tabla faltante (migración no ejecutada) | ✅ 90 relaciones proveedor-marca (script seeder) |
| `selections` | ❌ Vacía (0 filas) | ✅ 3 selecciones (script seeder) |
| `variations` | ❌ Vacía (0 filas) | ✅ 5 variaciones de productos variables (script seeder) |
| `product_orders` | ❌ Tabla faltante | ✅ Tabla creada + 15 productos (script seeder) |
| `shipping_promotions` | ❌ Tabla faltante | ✅ Tabla creada + 1 promo (script seeder) |
| `shipping_agency_methods` | ❌ Tabla faltante | ✅ Tabla creada + 3 métodos (script seeder) |
| `shipping_sedes` | ❌ Tabla faltante | ✅ Tabla creada + 1 sede (script seeder) |
| `tags` | ❌ Tabla faltante | ✅ Tabla creada + 3 etiquetas (script seeder) |
| `teams` | ❌ Tabla faltante | ✅ Tabla creada + 1 equipo (script seeder) |
| `delivery_date_brands` | ❌ Vacía (0 filas) | ✅ 1 configuración agregada (script seeder) |
| `events` | ❌ Vacía (0 filas) | ✅ 1 evento agregado (script seeder) |

### Inconsistencias de tablas sin resolver

- `options_home` (singular): tabla activa, tipos `banner` y `featured` (2 filas)
- `options_homes` (plural): tabla legacy; `/get_config_featured_brands` la consulta y funciona (3 filas) — los datos de `featured_brands` viven aquí, no en `options_home`. Conviene migrarlos.
- `brands.id` carece de clave primaria con índice — impide definir FK desde otras tablas. Actualmente no hay FK apuntando a `brands`.
- `suppliers_brands`: tabla creada sin FK por el mismo motivo. Las relaciones se mantienen por convención.

### Rutas defectuosas en `routes/api.php`

| Línea | Problema | Acción |
|---|---|---|
| 119–120 | `Route::delete('order/{id}', ...)` definido **dos veces** (duplicado) | Eliminar la definición redundante |
| 192 | Nombre de método con typo `getCoup  ones` (doble espacio en `getCoupons`) | Renombrar método a `getCoupons` |
- `settings_ctr` leer `OptionsHome::where("type", "featured_brands")` devuelve null porque el tipo está en `options_homes`

### Errores de código

| Problema | Ubicación | Acción |
|---|---|---|
| `StoreController` crea instancias de otros controladores | `StoreController::get_controller()` | Extraer lógica a servicios |
| Passwords en MD5 (ecommerce) | `UserController`, `Account` model | Reemplazar por `Hash::make()` / `Hash::check()` |
| Sin Form Requests ni API Resources | Todos los controladores | Agregar capa de validación y transformación de respuestas |
| Typos en modelos | `languajes`, `firts_name`, `NotifysType` | Corregir nombres (rompe compatibilidad hacia atrás) |

---

## Modelos Principales (87 modelos)

### Entidades de negocio
| Modelo | Tabla | Filas | Estado |
|---|---|---|---|
| `Product` | `products` | 1,567 | ✅ |
| `Inventory` | `inventories` | 4,774 | ✅ |
| `Categories` | `categories` | 151 | ✅ |
| `Order` | `orders` | 29 | ✅ |
| `Customer` | `customers` | 19 | ✅ |
| `Contact` | `contacts` | 16,341 | ✅ |
| `Brand` | `brands` | 90 | ✅ |
| `Supplier` | `suppliers` | 10 | ✅ (siembra) |
| `Coupon` | `coupons` | 11 | ✅ |
| `Country` | `countries` | 251 | ✅ |
| `Province` | `provinces` | 6 | ✅ |
| `City` | `cities` | 269,412 | ✅ |
| `Option` | `options` | 2 | ✅ Mínimo funcional |
| `OptionsHome` | `options_home` | 2 | ✅ |
| `Selections` | `selections` | 3 | ✅ (siembra) |
| `Variation` | `variations` | 5 | ✅ (siembra ligera) |
| `Blog` / `BlogCategory` / `BlogSlider` | `blogs` | 12 / 5 / 6 | ✅ |

### Entidades de usuario y auth
| Modelo | Tabla | Filas | Estado |
|---|---|---|---|
| `User` | `users` | 1 | ✅ (usuario prueba) |
| `Team` | `teams` | — | ✅ |

---

## Controladores Principales (78 archivos)

| Categoría | Cantidad | Ejemplos |
|---|---|---|
| Resource controllers | ~40 | ProductsController, OrdersController, CategoriesController... |
| API controllers | ~20 | StoreController, SettingsController, SelectionsController... |
| Livewire | 14 | OrdersTable, AttributeComponent, CreateProductsComponent... |
| Gestión de envíos | 8 | ShippingZoneController, ShippingMethodController, etc. |

---

## Patrones de Diseño

| Patrón | Estado | Observación |
|---|---|---|
| MVC | ⚠️ Parcial | Separación básica pero lógica en controladores |
| Active Record (Eloquent) | ✅ Sí | Todos los modelos usan Eloquent |
| Factory | ✅ Sí | 33 fábricas en CRM |
| Seeder | ⚠️ Limitado | 2 seeders activos (menús y base) |
| Repository | ❌ No | Acceso directo en controladores |
| Service Layer | ❌ No | No existe capa de servicios |
| Form Request | ❌ No | Sin clases de validación |

---

## Cómo Levantar

```bash
cd crmmundoverde-master
composer install
php artisan key:generate

# Configurar BD en .env (ya configurado en local)
# DB_DATABASE=crm_mundoverde
# DB_USERNAME=root
# DB_PASSWORD=

# Levantar servidor
php artisan serve --port=8001
```

---

## Notas Técnicas

- **PHP 8.2+ requerido:** El `composer.json` exige `>= 8.2`. La unidad local tiene PHP 8.1.10; usar PHP del servidor o corregir el `platform_check.php` para desarrollo local.
- **Migraciones corruptas:** Múltiples archivos de migración tienen nombres de clase que colisionan. No ejecutar `php artisan migrate` en la base de datos de producción sin revisar primero.
- **Typos en código:** `languajes` (debería ser `languages`), `firts_name` (debería ser `first_name`), `NotifysType` (debería ser `NotificationType`).
- **Sin SoftDeletes:** ningún modelo tiene borrado suave.
- **UserFactory email hardcodeado:** `odalisdabreu@gmail.com` en `database/factories/UserFactory.php`.
- **`brands.id` sin índice PK:** La tabla `brands` se creó sin clave primaria sobre `id`. Esto impide definir FK que apunten a ella (`suppliers_brands.brand_id`, `products.supplier_id`). Las tablas se crean sin restricciones de integridad referencial.

### Cómo poblar las tablas que faltan

Debido a problemas de compatibilidad y migraciones, existen dos scripts seeders seguros e idempotentes basados en PDO para completar la base de datos:

1. **`database/seeders/MissingTablesSeeder.php`** (Crea y puebla variaciones y proveedores).
2. **`database/seeders/PoblarBDCompleta.php`** (Crea y puebla el resto de tablas faltantes como órdenes, envíos, métodos, tags, equipos y eventos).

```bash
cd crmmundoverde-master
php database/seeders/MissingTablesSeeder.php
php database/seeders/PoblarBDCompleta.php
```

El script es idempotente: si las tablas ya existen y tienen datos, las omite sin duplicar. Tablas cubiertas:
| Tabla | Estado final |
|---|---|
| `suppliers` | Tabla agregada + 10 registros |
| `suppliers_brands` | Tabla agregada + 90 registros |
| `selections` | 3 registros agregados |
| `variations` | 5 registros agregados | 
| `product_orders` | Tabla agregada + 15 registros | 
| `shipping_promotions` | Tabla agregada + 1 registros | 
| `shipping_agency_methods` | Tabla agregada + 3 registros | 
| `shipping_sedes` | Tabla agregada + 1 registros | 
| `tags` | Tabla agregada + 3 registros | 
| `teams` | Tabla agregada + 1 registros | 
| `events` | 1 registro agregado | 
| `delivery_date_brands` | 1 registro agregado |

- **Scripts temporales:** Los archivos `tmp_*.php` en el raíz del proyecto son artefactos de depuración. El único seeder productivo es `database/seeders/MissingTablesSeeder.php`.
