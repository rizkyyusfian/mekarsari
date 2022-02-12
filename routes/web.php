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

//ROUTE CUSTOMER
Route::resource('customers', 'CustomerController');
Route::post('/customer/EditForm','CustomerController@EditForm')->name('customer.EditForm');

//ROUTE BUY
Route::resource('/buy', 'BuyController')->except('create');
Route::get('/buy/data', 'BuyController@data')->name('buy.data');
Route::get('/buy/{id}/create', 'BuyController@create')->name('buy.create');
Route::post('/buy/showProducts','BuyController@showProducts')->name('buy.showProducts');

Route::resource('/buydetail', 'BuyDetailController')->except('create', 'show', 'edit');
Route::get('/buydetail/{id}/data', 'BuyDetailController@data')->name('buydetail.data');
Route::get('/buydetail/loadform/{diskon}/{total}', 'BuyDetailController@loadForm')->name('buydetail.load_form');





Route::get('/home', 'HomeController@index')->name('home');