<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/membership', 'pages.membership')->name('membership');
Route::view('/programmes', 'pages.programmes')->name('programmes');
Route::view('/events', 'pages.events')->name('events');
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/blood-support', 'pages.blood-support')->name('blood-support');
