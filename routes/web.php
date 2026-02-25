<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('mainpage');
Route::get('/product/list', [ProductController::class, 'productList'])->name('productlist');
Route::get('/product/newproduct', [ProductController::class, 'create'])->name('addproduct');
Route::get('/product/updateproduct', [ProductController::class, 'updateproduct'])->name('updateproduct');


Route::get('/sales', [SalesController::class, 'index'])->name('Sales');
Route::get('/settings', [SettingsController::class, 'index'])->name('Settings');
