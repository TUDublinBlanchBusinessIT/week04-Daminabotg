<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Step 1 & 2
Route::get('/customers/new',
'App\Http\Controllers\CustomerController@new');

Route::post('/customers/create',
'App\Http\Controllers\CustomerController@create')
->name('customers.create');

// ✅ Step 3 - Edit
Route::get('/customers/edit/{id}',
'App\Http\Controllers\CustomerController@edit');

// ✅ Step 3 - Update
Route::post('/customers/update',
'App\Http\Controllers\CustomerController@update');