<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/product');
});
Route::get('/product', 'App\Http\Controllers\ImportProductController@index');
Route::post('/upload-csv', 'App\Http\Controllers\ImportProductController@uploadCsv');
Route::get('/product-list-ajax', 'App\Http\Controllers\ImportProductController@ajaxList');
