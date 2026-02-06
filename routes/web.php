<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome2');
});


Route::get('/shop/{category}', function ($category) {
    return view('shop', ['category' => $category]);
})->name('shop');


Route::get('/product-details', function () {
    return view('product_details');
})->name('product-details');


Route::get('/about-us', function () {
    return view('about');
})->name('about-us');



//v2
Route::get('home-v2', function () {
    return view('welcome2');
});



Route::get('/events', function () {
    return view('events');
});


Route::get('/events-details', function () {
    return view('events-details');
});

Route::get('/contact-us', function () {
    return view('contact-us');
});

Route::get('/testimonials', function () {
    return view('testimonials');
});


Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/gallery-details', function () {
    return view('gallery-details');
});


Route::get('/fit-out-contractor', function () {
    return view('fitout');
});



Route::get('/compactor', function () {
    return view('compactor');
});


Route::get('/wall-partition', function () {
    return view('wall-partition');
});


Route::get('/featured/toilet-partition-system', function () {
    return view('toilet_partition');
});

Route::get('/featured/stanchion-post', function () {
    return view('sachion');
});

Route::get('/featured/werzalit', function () {
    return view('werzalit');
});


Route::get('/inspirations', function () {
    return view('inspiration');
});


Route::get('/swatches', function () {
    return view('swatches');
});


Route::get('/shop', function () {
    return view('shop_main');
});

//categories
Route::get('/office-chair-furniture', function () {
    return view('seating');
});


Route::get('/office-partition-system', function () {
    return view('partition');
});


Route::get('/office-table-furniture', function () {
    return view('tables');
});

Route::get('/office-filing-storage-cabinet-furniture', function () {
    return view('filing');
});

Route::get('/office-essential-furniture', function () {
    return view('essentials');
});

Route::get('/office-hardwood-furniture', function () {
    return view('hardwood');
});

Route::get('/careers', function () {
    return view('career');
});

Route::get('/blogs', function () {
    return view('blogs');
});

Route::get('/blogs-details', function () {
    return view('blog-details');
});

Route::get('/featured-articles', function () {
    return view('articles');
});

//articles
Route::get('/space-sells', function () {
    return view('space-sells');
});

Route::get('/a-step-head', function () {
    return view('a-step-head');
});

Route::get('/work-from-home', function () {
    return view('work-from-home');
});

Route::get('/work-redefined', function () {
    return view('work-redefined');
});

Route::get('/resilience', function () {
    return view('resilience');
});

Route::get('/office-in-the-new-norm', function () {
    return view('norm');
});

Route::get('/fitting-in-the-budget-for-out-project', function () {
    return view('fitting');
});

Route::get('/support/terms', function () {
    return view('terms');
});


Route::get('/support/help-desk', function () {
    return view('help-desk');
});


Route::get('/support/faqs', function () {
    return view('faqs');
});




