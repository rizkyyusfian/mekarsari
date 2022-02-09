<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//AUTH
Auth::routes();
Route::get('/home', 'HomeController@index')->name('home');




//ROUTE LAYOUT BACKEND TEMPLATE
Route::get('/layoutsbackend', function() {
    return view('layoutsbackend.sbadmin2');
});

//ROUTE FRONTEND BACKEND TEMPLATE
Route::get('/layoutsfrontend', function() {
    return view('layoutsfrontend.tmart');
});




//ROUTE PRODUCT
Route::resource('products', 'ProductController');
Route::post('/product/EditForm','ProductController@EditForm')->name('product.EditForm');

//ROUTE SUPPLIER
Route::resource('suppliers', 'SupplierController');
Route::post('/supplier/EditForm','SupplierController@EditForm')->name('supplier.EditForm');

//ROUTE CATEGORY
Route::resource('categories', 'CategoryController');
Route::post('/category/EditForm','CategoryController@EditForm')->name('category.EditForm');
// Auth::routes();

//ROUTE TRANSACTION
Route::resource('transactions', 'TransactionController');
Route::get('/transaksi/{id}/data', [TransactionController::class, 'data'])->name('transaksi.data');
Route::get('/transaksi/loadform/{diskon}/{total}/{diterima}', [TransactionController::class, 'loadForm'])->name('transaksi.load_form');
Route::resource('/transaksi', TransactionController::class)
            ->except('create', 'show', 'edit');

Route::get('/home', 'HomeController@index')->name('home');
