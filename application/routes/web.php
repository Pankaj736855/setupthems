<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Homepagecontroller;
use App\Http\Controllers\Aboutpagecontroller;
use App\Http\Controllers\Contactpagecontroller;
use App\Http\Controllers\Productspagecontroller;
use App\Http\Controllers\Blogspagecontroller;

Route::get('/',[Homepagecontroller::class,'homepage']);
Route::get('/about-us',[Aboutpagecontroller::class,'aboutpage']);
Route::get('/contact-us',[Contactpagecontroller::class,'contactpage']);
Route::get('/products',[Productspagecontroller::class,'productspage']);
Route::get('/blog',[Blogspagecontroller::class,'blogspage']);
Route::get('/products/{slug}', [Productspagecontroller::class, 'Categoryproducts']);
Route::get('/product/{slug}', [Productspagecontroller::class, 'productdetailpage']);
Route::get('/blog/{slug}', [Blogspagecontroller::class, 'blogdetailpage']);
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index']);
Route::post(
    '/contact-submit',
    [Homepagecontroller::class,'contactSubmit']
)->name('contact.submit');

// 404 Redirect
Route::fallback(function () {
    return redirect('/');
});