<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   return view('index');
});
Route::get('/about-us',function (){
   return view('about');
})->name('about');

// Route::get('/about-us', fn () => view('about'))->name('about');

Route::get('/contact-us',function (){
   return view('contact');
})->name('contact');

