<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Gọi API sang Strapi 5 để lấy danh sách sản phẩm kèm hình ảnh và danh mục
    $response = Http::get('http://localhost:1337/api/products?populate=*');
    $products = $response->json()['data'] ?? [];

    return view('welcome', compact('products'));
});