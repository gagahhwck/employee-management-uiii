<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventOrganizerController;
use App\Http\Controllers\InstagramController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\RajaOngkirController;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\SalesOrderDetailController;
use App\Http\Controllers\SubEventController;
use App\Http\Controllers\TravelMateController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/raja-ongkir/provinsi',[RajaOngkirController::class, 'provinsi'])->name('raja-ongkir.provinsi');
Route::get('/raja-ongkir/kota',[RajaOngkirController::class, 'kota'])->name('raja-ongkir.kota');
Route::get('/raja-ongkir/kecamatan',[RajaOngkirController::class, 'kecamatan'])->name('raja-ongkir.kecamatan');
Route::post('/raja-ongkir',[RajaOngkirController::class, 'kalkulasiOngkir']);

Route::get('saldo-invoice', [SalesOrderDetailController::class, 'saldo_invoice'])->name('saldo-invoice');

// Route::get('/instagram', [InstagramController::class,'index']);
// Route::get('/get-instagram', [InstagramController::class,'api_show']);
Route::get('/get-customer', [CustomerController::class,'get_customer']);
Route::get('/customer-select', [CustomerController::class,'index_select']);
Route::get('/event-organizer', [EventOrganizerController::class,'api_index']);
Route::get('/get-event-organizer', [EventOrganizerController::class,'api_show']);
Route::get('/event', [EventController::class,'api_index']);
Route::get('/sub-event', [SubEventController::class,'api_index']);
Route::get('/get-event', [EventController::class,'api_show']);
Route::get('/items-select/{eo_id}', [ItemController::class,'index_select']);
Route::get('/event-select/{eo_id}', [EventController::class,'index_select']);
Route::get('/travel-mate-select', [TravelMateController::class,'index_select']);

Route::post('/send-message-register', [CustomerController::class,'send_message_register']);
Route::post('/send-message-topup', [CustomerController::class,'send_message_topup']);
Route::get('/sales-order-detail/search', [SalesOrderDetailController::class,'show']);
Route::get('/sales-order-detail/guest', [SalesOrderDetailController::class,'guest']);
Route::get('/sales-order', [SalesOrderController::class,'show']);
Route::post('/sales-order/live', [SalesOrderController::class,'store_live']);
