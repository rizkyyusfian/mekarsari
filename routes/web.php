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

// Route::get('/', function () {
//     return view('welcome');
// });

//AUTH
Auth::routes();
// Route::get('/home', 'HomeController@index')->name('home');

//ROUTE LAYOUT TEMPLATE
Route::get('/layoutsadmin', function() {
    return view('layouts.sbadmin2');
});

Route::middleware(['auth'])->group(function(){
    //ROUTE DASHBOARD
    Route::get('/', 'DashboardController@index')->name('dashboard');

    //ROUTE PRODUCT
    Route::resource('products', 'ProductController');
    Route::post('/product/EditForm','ProductController@EditForm')->name('product.EditForm');
    Route::post('/produk/delete-selected', 'ProductController@deleteSelected')->name('product.delete_selected');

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
    Route::resource('buy', 'BuyController')->except('create');
    Route::get('/buy/data', 'BuyController@data')->name('buy.data');
    Route::get('/buy/{id}/create', 'BuyController@create')->name('buy.create');
    Route::post('/buy/showProducts','BuyController@showProducts')->name('buy.showProducts');

    //ROUTE BUY DETAIL
    Route::resource('/buydetail', 'BuyDetailController')->except('create', 'show', 'edit');
    Route::get('/buydetail/{id}/data', 'BuyDetailController@data')->name('buydetail.data');
    Route::get('/buydetail/loadform/{diskon}/{total}', 'BuyDetailController@loadForm')->name('buydetail.load_form');

    // ROUTE SELL (INDEX)
    Route::resource('/sell', 'SellController');
    Route::get('/sell/data', 'SellController@data')->name('sell.data');
    Route::post('/sell/showProducts','SellController@showProducts')->name('sell.showProducts');

    //ROUTE SELL DETAIL (KASIR)
    Route::get('/transaksi/baru', 'SellController@create')->name('transaksi.baru');
    Route::post('/transaksi/simpan', 'SellController@store')->name('transaksi.simpan');
    Route::get('/transaksi/selesai', 'SellController@selesai')->name('transaksi.selesai');
    Route::get('/transaksi/nota-kecil','SellController@notaKecil')->name('transaksi.nota_kecil');
    Route::get('/transaksi/nota-besar', 'SellController@notaBesar')->name('transaksi.nota_besar');

    Route::resource('/transaksi', 'SellDetailController')->except('create', 'show', 'edit');
    Route::get('/transaksi/{id}/data', 'SellDetailController@data')->name('transaksi.data');
    Route::get('/transaksi/loadform/{diskon}/{total}/{diterima}', 'SellDetailController@loadForm')->name('transaksi.load_form');

    //ROUTE LAPORAN
    Route::get('/report', 'ReportController@index')->name('report.index');
    Route::post('/report/product', 'ReportController@product')->name('report.product');
    Route::get('/report/data/{awal}/{akhir}', 'ReportController@data')->name('report.data');
    Route::get('/report/pdf/{awal}/{akhir}', 'ReportController@exportPDF')->name('report.export_pdf');

    //ROUTE USER
    Route::resource('/user', 'UserController');
    Route::get('/user/data', 'UserController@data')->name('user.data');
    Route::post('/user/EditForm','UserController@EditForm')->name('user.EditForm');

    //ROUTE PROFIL
    Route::get('/profil', 'UserController@profil')->name('user.profil');
    Route::post('/profil', 'UserController@updateProfil')->name('user.update_profil');

    //ROUTE SETTING
    Route::resource('/setting', 'SettingController')->except('show', 'update');
    Route::get('/setting/first', 'SettingController@show')->name('setting.show');
    Route::post('/setting', 'SettingController@update')->name('setting.update');
    
});