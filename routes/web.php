<?php

use App\Http\Controllers\ProductController;

use Illuminate\Support\Facades\Route;

//แสดงหน้าแรก
Route::get('/', [ProductController::class, 'index'])->name('products.index');

//แสดงหน้าฟอร์มเพิ่มสินค้า
Route::get('products/create',[ProductController::class, 'create'])->name('products.create');

//สั่งให้ส้รางข้อมูลสินค้าใหม่ในฐานช้อมูล
Route::post('products',[ProductController::class, 'store'])->name('products.store');
