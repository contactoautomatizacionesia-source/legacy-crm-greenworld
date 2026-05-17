<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ config('app.url') }}/favicon.png" sizes="16x16">

    <title>CRM Mundoenverde</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        clifford: '#da373d',
                        bodyBG: '#f4f8fb',
                        borderPrimary: '#6375ff',
                        cardIconBG: '#fbfbfb',
                        searchBG: '#f5f5f7',
                        dashboardHover: '#efefef',
                        greenPrimary: '#43c68e',
                        yellowPrimary: '#e7993a',
                        skyBlue: '#7ac4e8',
                        darkGreen: '#1f9764',
                        mundoVerdeGreen: '#3d9266',
                        mundoVerdeDarkGreen: '#2c6e4c',
                        grayTopBar: '#a7b1b3',
                        bodyTableBG: '#f7f7f7',
                        labelFilterBorder: '#ebedf2',
                        labelFilterBG: '#f4f5f8',
                        reloadButtonBG: '#9d9dbd',
                        reloadButtonHoverBG: '#70709e',
                        stockBGTransparent: '#3d92662a',
                        stockBorderGreen: '#3d926652',
                        redPriceColor: '#d64b4b',
                        agotadoBG: '#ec9f9a',
                        agotadoColor: '#df3131',
                        agotadoBorderColor: '#ce736d',
                    },
                    spacing: {
                        '10px': '10px',
                        '14px': '14px',
                        '15px': '15px',
                        '16px': '16px',
                        '20px': '20px',
                        '23px': '23px',
                        '24px': '24px',
                        '25px': '25px',
                        '30px': '30px',
                        '32px': '32px',
                        '35px': '35px',
                        '42px': '42px',
                        '50px': '50px',
                        '60px': '60px',
                        '70px': '70px',
                        '80px': '80px',
                        '100px': '100px',
                        '120px': '120px',
                        '130px': '130px',
                        '140px': '140px',
                        '150px': '150px',
                        '170px': '170px',
                        '206px': '206px',
                        '220px': '220px',
                        '500px': '500px'
                    },
                    fontSize: {
                        '11px': '11px',
                    },
                }
            }
        }
    </script>

    <script src="https://apis.google.com/js/platform.js" async defer></script>
    <meta name="google-signin-client_id" content="5549083634.apps.googleusercontent.com">

    <link rel="stylesheet" href="{{ config('app.url') }}/css/app.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css">
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.7/css/dataTables.bootstrap4.css">
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap4.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
     <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
     <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.js"></script>

     <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
</head>

<body class="bg-bodyBG" style="overflow-x: hidden!important;">
    <?php
    $product_simple = App\Models\Product::where('product_type', 'simple')->get()->count();
    $product_variable = App\Models\Product::where('product_type', 'variable')->get()->count();
    ?>
    <div class="min-h-full text-sm">
        <div class="relative z-40 lg:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>

            <div class="fixed inset-0 flex z-40">
                <div class="relative flex-1 flex flex-col max-w-xs w-full pt-5 pb-4 bg-cyan-700">
                    <div class="absolute top-0 right-0 -mr-12 pt-2">
                        <button type="button"
                            class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex-shrink-0 flex items-center px-4">
                        <img class="h-8 w-auto" src="{{ config('app.url') }}/images/logo.png" alt="logo">
                    </div>

                    <nav class="mt-5 flex-shrink-0 h-full divide-y divide-cyan-800 overflow-y-auto"
                        aria-label="Sidebar">
                        <div class="px-2 space-y-1">
                            <a href="#"
                                class="bg-cyan-800 text-white group flex items-center px-2 py-2 text-base font-medium rounded-md"
                                aria-current="page">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-greenPrimary"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                Home
                            </a>

                            <a href="#"
                                class="text-cyan-100 hover:text-white hover:bg-cyan-600 group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                History
                            </a>

                            <a href="#"
                                class="text-cyan-100 hover:text-white hover:bg-cyan-600 group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                </svg>
                                Balances
                            </a>

                            <a href="#"
                                class="text-cyan-100 hover:text-white hover:bg-cyan-600 group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Cards
                            </a>

                            <a href="#"
                                class="text-cyan-100 hover:text-white hover:bg-cyan-600 group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-cyan-200"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Recipients
                            </a>

                            <a href="#"
                                class="text-cyan-100 hover:text-white hover:bg-cyan-600 group flex items-center px-2 py-2 text-base font-medium rounded-md">
                                <svg class="mr-4 flex-shrink-0 h-6 w-6 text-cyan-200"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Reports
                            </a>
                        </div>
                        <div class="mt-6 pt-6">
                            <div class="px-2 space-y-1">
                                <a href="#"
                                    class="group flex items-center px-2 py-2 text-base font-medium rounded-md text-cyan-100 hover:text-white hover:bg-cyan-600">
                                    <svg class="mr-4 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Settings
                                </a>

                                <a href="#"
                                    class="group flex items-center px-2 py-2 text-base font-medium rounded-md text-cyan-100 hover:text-white hover:bg-cyan-600">
                                    <svg class="mr-4 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Help
                                </a>

                                <a href="#"
                                    class="group flex items-center px-2 py-2 text-base font-medium rounded-md text-cyan-100 hover:text-white hover:bg-cyan-600">
                                    <svg class="mr-4 h-6 w-6 text-cyan-200" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    Privacy
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Static sidebar for desktop -->
        <div class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0" data-spy="scroll" data-offset="0">
            <div class="flex flex-col flex-grow bg-secondary pt-3 pb-3">
                <div class="flex items-center flex-shrink-0 px-4">
                    <img class="w-32" src="{{ config('app.url') }}/images/logo.png" alt="logo">
                </div>
                <nav class="navbarContainer mt-3 flex-1 flex flex-col text-white" style="overflow-y: auto"
                    aria-label="Sidebar">
                    <div class="space-y-1 grid grid-rows-3 items-between h-full">

                        <div class="row-span-2 linksCatContainer text-sm text-white-a"
                            style="max-height: 700px; overflow-x: hidden; overflow-y: auto;">
                            <a href="{{ route('dashboard') }}"
                                class="dashboard text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <img class="h-23px mr-4" src="{{ config('app.url') }}/images/white-categories.png"
                                    alt="">
                                Dashboard
                            </a>

                            <a href="{{ route('library.index') }}"
                                class="menu text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <img class="h-23px mr-4" src="{{ config('app.url') }}/images/pictures.png"
                                    alt="">
                                Medios
                            </a>

                            <a href="{{ route('calendar-calendar') }}"
                                class="calendars text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <img class="h-23px mr-4" src="{{ config('app.url') }}/images/calendar.png"
                                    alt="">
                                Calendario
                            </a>

                            <a href=""
                                class="catalogue text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4"
                                        src="{{ config('app.url') }}/images/white-new-product.png" alt="">
                                    Catalogo
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="flex flex-col submenu">
                                <li class="products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('products.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Productos
                                    </a>
                                </li>
                                <li class="logistics_group pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('logistics_group.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Grupos Logísticos
                                    </a>
                                </li>
                                <li class="attributes pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('attributes.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Atributos
                                    </a>
                                </li>
                                <li class="categories pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('categorias.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Categorias
                                    </a>
                                </li>
                                <li class="labels pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('tags.index') }}"
                                        class="products -mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Etiquetas
                                    </a>
                                </li>
                                <li class="suppliers pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('suppliers.index') }}"
                                        class="products -mr-2 text-white rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Proveedores
                                    </a>
                                </li>
                                <li class="brands pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('brands.index') }}"
                                        class="products -mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Marcas
                                    </a>
                                </li>
                            </ul>

                            <a href="javascript:void(0)"
                                class="sales text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4 text-white"
                                        src="{{ config('app.url') }}/images/white-online-order.png" alt="">
                                    Ventas
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="flex flex-col subMenuSales submenu">
                                <li class="orders text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('orders.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Pedidos
                                    </a>
                                </li>
                                <li class="bills text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('bills.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Facturas
                                    </a>
                                </li>
                                <li class="historical text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('historicals.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Histórico/JardineriaValles
                                    </a>
                                </li>
                            </ul>

                            <a href="javascript:void(0)"
                                class="shippingCosts text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4 text-white"
                                        src="{{ config('app.url') }}/images/shopping-cart.png" alt="">
                                    Gastos de Envios
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="flex flex-col subMenuShippingCosts submenu">
                                <li
                                    class="locations text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingzonelocations"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Zonas
                                    </a>
                                </li>
                                <li
                                    class="methods text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingzonemethods"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Metodos
                                    </a>
                                </li>
                                <li class="zones text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingzones"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Regiones
                                    </a>
                                </li>
                                <li class="class text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingclass"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Clases
                                    </a>
                                </li>
                                <li class="class text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingsede"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Sedes de recogida
                                    </a>
                                </li>
                                <li
                                    class="agencies text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/shippingagencymethods"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Agencias de Envío
                                    </a>
                                </li>
                            </ul>

                            <a href="#"
                                class="blogs text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center text-white">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/blog.png"
                                        alt="">
                                    Blog
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>

                            <ul class="flex flex-col subMenuBlogs submenu">
                                <li
                                    class="blog_config pl-10 text-white hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('blog.config') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Configuración
                                    </a>
                                </li>
                                <li
                                    class="imports_updates pl-10 text-white hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('blog.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Entradas
                                    </a>
                                </li>
                                <li class="imports_updates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('blog_category.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Categorias
                                    </a>
                                </li>
                                <li class="imports_products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('blog_slider.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Sliders
                                    </a>
                                </li>
                            </ul>

                            <a href="#" class="marketing navLink -mr-2 text-white rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center text-white">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/marketing.png" alt="">
                                    Marketing
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="flex flex-col subMenuShippingPromotions submenu">
                                <li class="programming text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('programming') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Calendario
                                    </a>
                                </li>
                                <li class="shipping_promotions text-white pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('shipping_promotions.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Promociones
                                    </a>
                                </li>
                                <li class="transactional pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/transactional"
                                        class="notifysTypes -mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        AutoMarketing
                                    </a>
                                </li>
                                <li class="coupons pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('coupons.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Cupones
                                    </a>
                                </li>
                                <li class="selections_ pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('selections.index') }}"
                                        class="-mr-2 text-white rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Selecciones
                                    </a>
                                </li>
                                <li class="contacts pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('contact.index') }}"
                                        class="contact text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Contactos
                                    </a>
                                </li>
                                <li class="templates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('templates.index') }}"
                                        class="template text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Plantillas
                                    </a>
                                </li>
                                <li class="downloads pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('downloads.index') }}"
                                        class="downloads text-white navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Descargas
                                    </a>
                                </li>
                            </ul>

                            <a href="#"
                                class="imports navLink -mr-2 text-white rounded-r-none hover:bg-gradient-to-r from-green-800 group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/white-import.png"
                                        alt="">
                                    Importaciones
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>

                            <ul class="flex flex-col subMenuImports submenu">
                                <li class="imports_products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/imports/products"
                                        class="-mr-2 rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Productos
                                    </a>
                                </li>
                                <li class="imports_updates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/imports"
                                        class="-mr-2 rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Actualizaciones
                                    </a>
                                </li>
                                <li class="imports_updates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/imports/meta"
                                        class="-mr-2 rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Configuracion
                                    </a>
                                </li>
                                {{-- <li class="brands pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                           <a href="/import-brand" class="-mr-2 rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal" aria-current="page">
                              Marcas
                           </a>
                        </li> --}}
                                <li class="suppliers_brands pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/import-suppliers-brands"
                                        class="-mr-2 rounded-r-none group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Marcas/Proovedores
                                    </a>
                                </li>
                            </ul>

                            <a href="#"
                                class="exports navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/file-download.png"
                                        alt="">
                                    Exportaciones
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>

                            <ul class="flex flex-col subMenuExports submenu">
                                <li
                                    class="config_exports_products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/exports/config"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Configuración
                                    </a>
                                </li>
                                <li class="exports_products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/exports/products/Productos"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Productos
                                    </a>
                                </li>
                                <li class="exports_orders pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/exports/orders/Pedidos"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Pedidos
                                    </a>
                                </li>
                            </ul>

                            <a href="{{ route('manifiestos.index') }}"
                                class="manifiestos navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <img class="h-23px mr-4" src="{{ config('app.url') }}/images/white-online-order.png"
                                    alt="">
                                Manifiestos
                            </a>

                            <a href="#"
                                class="translates navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/translation.png"
                                        alt="">
                                    Traducciones
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>

                            <ul class="flex flex-col subMenuTranslates submenu">
                                <li class="imports_updates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('idiomas.index') }}"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Crear Idioma
                                    </a>
                                </li>
                                <li class="imports_products pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/translations-automatic"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Automaticas
                                    </a>
                                </li>
                                <li class="imports_updates pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="/translations"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Manuales
                                    </a>
                                </li>
                            </ul>

                            <a href="{{ route('logistics.index') }}"
                                class="logistics navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center pl-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <img class="h-23px mr-4" src="{{ config('app.url') }}/images/logistic.png"
                                    alt="">
                                Logistica
                            </a>

                            <a href=""
                                class="webSync navLink -mr-2 rounded-r-none hover:bg-gradient-to-r from-green-800 text-white group flex items-center justify-between px-6 py-2 !mb-[4px] box-border w-full leading-6 font-normal"
                                aria-current="page">
                                <div class="flex items-center">
                                    <img class="h-23px mr-4" src="{{ config('app.url') }}/images/sync.png"
                                        alt="">
                                    Configuración
                                </div>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="flex flex-col subMenuWebSync">
                                <li class="pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('settings.index') }}"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Generales
                                    </a>
                                </li>
                                <li class="pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('settings.home') }}"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Home
                                    </a>
                                </li>
                                <li class="pl-10 hover:bg-gradient-to-r from-green-800 navLink mb-2">
                                    <a href="{{ route('pages.index') }}"
                                        class="-mr-2 rounded-r-none text-white group flex items-center pl-6 py-1 box-border w-full leading-6 font-normal"
                                        aria-current="page">
                                        Páginas
                                    </a>
                                </li>
                            </ul>

                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <div class="lg:pl-64 flex flex-col flex-1">
            <div
                class="ml-auto w-full relative z-10 flex-shrink-0 flex h-16 border-b border-gray-200 lg:border-none h-100px flex justify-end">
                <button type="button"
                    class="px-4 border-r border-gray-200 text-gray-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-cyan-500 lg:hidden">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </button>

                <!-- Search bar -->
                <div class="max-w-screen-2xl w-full mx-auto px-4 sm:px-6 lg:px-8 px-4 sm:px-6 lg:px-8">
                    <div class="flex-1 items-center flex justify-between my-6 rounded-2xl">
                        <div class="h-60px bg-white flex-1 items-center flex justify-between p-4 py-3 rounded-2xl">

                            <div class="ml-3 relative">
                                <div>
                                    <button type="button"
                                        class="max-w-xs bg-white rounded-full flex items-center text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 lg:p-2 lg:rounded-md lg:hover:bg-gray-50"
                                        id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                        <img class="h-30px w-30px rounded-full"
                                            src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                            alt="">
                                        <div class="flex flex-col">
                                            @auth
                                                <span
                                                    class="text-left hidden ml-3 text-gray-700 text-sm font-medium lg:block">
                                                    <span class="sr-only">Open user menu for
                                                    </span>{{ Auth::user()->name }}
                                                </span>
                                            @endauth
                                        </div>
                                    </button>
                                </div>

                                <div class="hidden origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none"
                                    role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button"
                                    tabindex="-1">
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem"
                                        tabindex="-1" id="user-menu-item-0">Perfil</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem"
                                        tabindex="-1" id="user-menu-item-1">Configuración</a>
                                    <a href="#" class="block px-4 py-2 text-sm text-gray-700" role="menuitem"
                                        tabindex="-1" id="user-menu-item-2">Cerrar</a>
                                </div>
                            </div>

                            {{-- Notificaciones --}}
                            <div class="ml-4 flex items-center md:ml-6">
                                <button type="button"
                                    class="relative bg-white p-1 rounded-full text-borderPrimary hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">
                                    <span class="sr-only">View notifications</span>
                                    <span
                                        class="absolute h-20px w-20px flex items-center justify-center !text-11px top-0 -right-1 bg-red-500 text-mundoVerdeGreen !text-white border-4 border-red-500/20 rounded-full">4</span>
                                    <img class="h-6 w-6" src="{{ config('app.url') }}/images/bell.png"
                                        alt="">
                                </button>

                                <button type="button"
                                    class="mx-6 relative bg-white p-1 rounded-full text-borderPrimary hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500"
                                    onclick="window.location.href='javascript:void()'">
                                    <span class="sr-only">View notifications</span>
                                    @if ($product_simple > 0)
                                        <style>
                                            i.fa.fa-cube {
                                                color: #d71b0d;
                                                font-size: 22px;
                                            }
                                        </style>
                                        <i class="fa fa-cube"></i>
                                        <span style="color: #580707; font-size: 20px;">{{ $product_simple }}</span>
                                    @else
                                        <style>
                                            i.fa.fa-cube {
                                                color: #3d9266;
                                                font-size: 22px;
                                            }
                                        </style>
                                        <i class="fa fa-cube"></i>
                                    @endif
                                </button>

                                <button type="submit"
                                    class="relative bg-white p-1 rounded-full text-borderPrimary hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500"
                                    onclick="window.location.href='javascript:void()'">
                                    <span class="sr-only">View notifications</span>
                                    @if ($product_variable > 0)
                                        <style>
                                            i.fa.fa-cubes {
                                                color: #d71b0d;
                                                font-size: 22px;
                                            }
                                        </style>
                                        <i class="fa fa-cubes"></i>
                                        <span style="color: #580707;font-size: 20px;">{{ $product_variable }}</span>
                                    @else
                                        <style>
                                            i.fa.fa-cubes {
                                                color: #3d9266;
                                                font-size: 22px;
                                            }
                                        </style>
                                        <i class="fa fa-cubes"></i>
                                    @endif
                                </button>
                            </div>

                        </div>
                        <a href="{{ route('clear-cache') }}" id="clear-cache-link"
                            class="w-80px flex items-center justify-center h-60px p-4 bg-white ml-4 rounded-2xl relative">
                            <img id="clear-cache-icon" class="h-10 w-10" src="/images/clean.png"
                                alt="Limpiar cache">
                            <svg id="clear-cache-loader" class="hidden absolute h-8 w-8 text-green-600 animate-spin"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                        </a>
                        <div class="w-80px flex items-center justify-center h-60px p-4 bg-white ml-4 rounded-2xl">
                            <img class="h-6 w-6" src="{{ config('app.url') }}/images/share.png" alt="">
                        </div>
                        <div class="w-80px flex items-center justify-center h-60px p-4 bg-white ml-4 rounded-2xl">
                            <a href="{{ route('logout') }}">
                                <img class="h-6 w-6" src="{{ config('app.url') }}/images/power-off.png"
                                    alt="">
                            </a>
                        </div>
                        <div class="w-120px flex items-center justify-center h-60px p-4 bg-white ml-4 rounded-2xl">
                            <div>
                                <img class="h-6 w-6" src="{{ config('app.url') }}/images/pin.png" alt="">
                            </div>
                            <div>
                                <img class="h-6 w-6 ml-4" src="{{ config('app.url') }}/images/settings.png"
                                    alt="">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <main class="flex-1 pb-8">
                <div class="hidden bg-white shadow hidden">
                    <div class="px-4 sm:px-6 lg:max-w-6xl lg:mx-auto lg:px-8">
                        <div class="py-6 md:flex md:items-center md:justify-between lg:border-t lg:border-gray-200">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center">
                                    <img class="hidden h-16 w-16 rounded-full sm:block"
                                        src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.6&w=256&h=256&q=80"
                                        alt="">
                                    <div>
                                        <div class="flex items-center">
                                            <img class="h-16 w-16 rounded-full sm:hidden"
                                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2.6&w=256&h=256&q=80"
                                                alt="">
                                            <h1
                                                class="ml-3 text-2xl font-bold leading-7 text-gray-900 sm:leading-9 sm:truncate">
                                                Good morning, Emilia Birch</h1>
                                        </div>
                                        <dl class="mt-6 flex flex-col sm:ml-3 sm:mt-1 sm:flex-row sm:flex-wrap">
                                            <dt class="sr-only">Company</dt>
                                            <dd
                                                class="flex items-center text-sm text-gray-500 font-medium capitalize sm:mr-6">
                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Duke street studio
                                            </dd>
                                            <dt class="sr-only">Account status</dt>
                                            <dd
                                                class="mt-3 flex items-center text-sm text-gray-500 font-medium sm:mr-6 sm:mt-0 capitalize">
                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-green-400"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Verified account
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex space-x-3 md:mt-0 md:ml-4">
                                <button type="button"
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">Add
                                    money</button>
                                <button type="button"
                                    class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-cyan-600 hover:bg-cyan-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500">Send
                                    money</button>
                            </div>
                        </div>
                    </div>
                </div>
                @if (session('status'))
                    <div id="status" class="mt-3 ml-6 px-6 pt-3 pb-2 position-absolute">
                        <div class="alert alert-success shadow-md" role="alert">
                            <strong>CRM Mundoenverde</strong>: {!! session('status') !!}!
                        </div>
                        <script type="text/javascript">
                            setTimeout(function() {
                                $("#status").remove();
                            }, 4000);
                        </script>
                    </div>
                @endif
                @yield('content')
        </div>
        </main>
    </div>
    </div>
    <style>
        .linksCatContainer {
            overflow-y: auto;
            padding-right: 10px;
            box-sizing: border-box;
        }

        .linksCatContainer::-webkit-scrollbar {
            width: 6px;
            border-radius: 10px;
        }

        .linksCatContainer::-webkit-scrollbar-thumb {
            background-color: #0e4126;
            border-radius: 10px;
        }

        .linksCatContainer::-webkit-scrollbar-track {
            background-color: #85c5a3;
            border-radius: 10px;
        }

        .attributesModal {
            opacity: 0;
            visibility: hidden;
            transition: .3s ease-in-out;
        }

        .attributesModalActive {
            opacity: 1 !important;
            visibility: initial !important;
            transition: .3s ease-in-out;
        }

        #tableBody tr:nth-of-type(1) {
            border-top: 1px solid #d1d1d1;
        }

        #tableBody tr {
            border-bottom: 1px solid #d1d1d1;
        }

        #tableBody tr:nth-child(2n) {
            background-color: #ebedf2;
        }

        .submenu,
        .subMenuImports,
        .subMenuTranslates,
        .subMenuWebSync,
        .subMenuExports,
        .subMenuSales,
        .subMenuShippingCosts,
        .subMenuBlogs,
        .subMenuShippingPromotions {
            visibility: hidden;
            max-height: 0;
            opacity: 0;
            transition: .3s ease-in-out;
        }

        .subMenuShippingCosts {
            visibility: hidden;
            max-height: 0;
            opacity: 0;
            transition: .3s ease-in-out;
        }

        .submenuProductsActive {
            visibility: initial !important;
            max-height: 600px !important;
            opacity: 1 !important;
            transition: .3s ease-in-out;
        }

        .catalogue i,
        .imports i,
        .translates i,
        .webSync i,
        .exports i,
        .sales i,
        .shippingCosts i,
        .blogs i,
        .marketing i {
            transition: .3s ease-in-out;
        }

        .shippingCosts i {
            transition: .3s ease-in-out;
        }

        .sales i {
            transition: .3s ease-in-out;
        }

        .iconRotate {
            transform: rotate(180deg) !important;
            transition: .3s ease-in-out;
        }

        .importationTable tbody tr:nth-of-type(2n) {
            background: #eeeeee;
        }

        .bodyContainer__productData--table-inputs {
            display: none;
            opacity: 0;
            visibility: hidden;
            transition: .3s ease-in-out;
        }

        .bodyDisplay {
            display: grid;
            opacity: 1 !important;
            visibility: initial !important;
            transition: .3s ease-in-out !important;
        }

        .editOrderContainer {
            min-height: calc(100vh - 132px);
        }

        .importsContainer {
            min-height: calc(100vh - 132px);
        }

        .stockDate::-webkit-calendar-picker-indicator {
            appearance: none !important;
            opacity: 0 !important;
        }

        span.select2-selection.select2-selection--single {
            border-left: none !important;
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            height: 30px !important;
            border-color: #ebedf2 !important;
        }

        .select2-dropdown {
            border-color: #ebedf2 !important;
        }

        .select2-container--default .select2-search--dropdown .select2-search__field {
            border-color: #dadada !important;
        }

        .select2-container--default .select2-results__option--selected {
            background-color: #3d9266 !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 14px !important;
            color: #4b5563 !important;
        }

        .ml-auto.w-full.relative.z-10.flex-shrink-0.flex.h-16.border-b.border-gray-200.lg\:border-none.h-100px.flex.justify-end {
            z-index: 0;
        }

        .relative.rounded-lg.shadow-xs.overflow-hidden {
            z-index: 2;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }

        .lg\:w-64 {
            width: 18rem !important;
        }

        .lg\:pl-64 {
            padding-left: 17rem;
        }

        .grid-rows-3 {
            grid-template-rows: 1fr;
        }

        .linksCatContainer {
            overflow-y: hidden;
        }
    </style>
    <script src="https://kit.fontawesome.com/8f6afb7cb3.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.1/chart.min.js"></script>
    <script src="{{ config('app.url') }}/js/graphics.js"></script>
    <script src="{{ config('app.url') }}/js/analytics.js"></script>
    <script>
        var menuItems = document.querySelectorAll('.submenu a');

        menuItems.forEach(function(item) {
            if (item.href === window.location.href) {
                item.parentNode.parentNode.classList.add('submenuProductsActive');
                item.parentNode.classList.add("bg-gradient-to-r");
                item.parentElement.parentElement.previousElementSibling.children[1].classList.add("iconRotate")
            }
        });
    </script>
    <script>
        document.getElementById('clear-cache-link').addEventListener('click', function() {
            document.getElementById('clear-cache-icon').classList.add('hidden');
            document.getElementById('clear-cache-loader').classList.remove('hidden');
        });

        document.querySelector(".catalogue").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".submenu").classList.toggle("submenuProductsActive");
            document.querySelector(".catalogue i").classList.toggle("iconRotate");

            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".imports").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuImports").classList.toggle("submenuProductsActive");
            document.querySelector(".imports i").classList.toggle("iconRotate");

            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".translates").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuTranslates").classList.toggle("submenuProductsActive");
            document.querySelector(".translates i").classList.toggle("iconRotate");

            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".webSync").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuWebSync").classList.toggle("submenuProductsActive");
            document.querySelector(".webSync i").classList.toggle("iconRotate");

            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".sales").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuSales").classList.toggle("submenuProductsActive");
            document.querySelector(".sales i").classList.toggle("iconRotate");

            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
        })

        document.querySelector(".shippingCosts").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuShippingCosts").classList.toggle("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.toggle("iconRotate");

            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".blogs").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuBlogs").classList.toggle("submenuProductsActive");
            document.querySelector(".blogs i").classList.toggle("iconRotate");

            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingPromotions").classList.remove("submenuProductsActive");
            document.querySelector(".marketing i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        document.querySelector(".marketing").addEventListener("click", (e) => {
            e.preventDefault();
            document.querySelector(".subMenuShippingPromotions").classList.toggle("submenuProductsActive");
            document.querySelector(".marketing i").classList.toggle("iconRotate");

            document.querySelector(".subMenuTranslates").classList.remove("submenuProductsActive");
            document.querySelector(".translates i").classList.remove("iconRotate");
            document.querySelector(".subMenuImports").classList.remove("submenuProductsActive");
            document.querySelector(".imports i").classList.remove("iconRotate");
            document.querySelector(".submenu").classList.remove("submenuProductsActive");
            document.querySelector(".catalogue i").classList.remove("iconRotate");
            document.querySelector(".subMenuWebSync").classList.remove("submenuProductsActive");
            document.querySelector(".webSync i").classList.remove("iconRotate");
            document.querySelector(".subMenuExports").classList.remove("submenuProductsActive");
            document.querySelector(".exports i").classList.remove("iconRotate");
            document.querySelector(".subMenuShippingCosts").classList.remove("submenuProductsActive");
            document.querySelector(".shippingCosts i").classList.remove("iconRotate");
            document.querySelector(".subMenuBlogs").classList.remove("submenuProductsActive");
            document.querySelector(".blogs i").classList.remove("iconRotate");
            document.querySelector(".subMenuSales").classList.remove("submenuProductsActive");
            document.querySelector(".sales i").classList.remove("iconRotate");
        })

        let butttonsNavs = document.querySelectorAll(".bodyContainer__productData--table-Filters-filter button");

        function hideBody() {
            let getCurrentBody = document.querySelectorAll(".bodyDisplay");

            getCurrentBody.forEach((hideCurrentBody) => {
                hideCurrentBody.classList.remove("bodyDisplay")
            })
        }

        butttonsNavs.forEach((buttonNav) => {
            buttonNav.addEventListener("click", () => {
                hideBody()
                let currentBodyActive = buttonNav.getAttribute("navFor");
                document.querySelector(`.${currentBodyActive}`).classList.add("bodyDisplay");
            })
        })

        let navLinks = document.querySelectorAll(".navLink");

        navLinks.forEach((navLink) => {
            if (navLink.classList.contains(location.pathname.replace("/", ""))) {
                navLink.classList.add("bg-gradient-to-r", "from-green-800")
            }
        })
    </script>
    <style>
        span.select2-selection.select2-selection--single {
            height: 35px !important;
        }
    </style>
    <script>
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        bsCustomFileInput.init()
    </script>

    @include('loading-modal')
    @include('dialog-modal')

    @livewireStyles
    <!-- ... -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>

    <livewire:notification-manager />
    @livewireScripts

</body>

</html>
