<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. TRANG KHÁCH HÀNG (Không cần đăng nhập)
// ==========================================
Route::get('/', function (Request $request) {
    $selectedCategory = $request->query('category');
    $search = $request->query('search');
    $sort = $request->query('sort');

    $categories = Http::get('http://localhost:1337/api/categories')->json()['data'] ?? [];

    $queryParams = ['populate' => '*'];
    if (!empty($selectedCategory)) {
        $queryParams['filters[category][documentId][$eq]'] = $selectedCategory;
    }
    if (!empty($search)) {
        $queryParams['filters[titile][$containsi]'] = $search;
    }
    if (!empty($sort)) {
        $queryParams['sort'] = $sort;
    }

    $productUrl = 'http://localhost:1337/api/products?' . http_build_query($queryParams);
    $products = Http::get($productUrl)->json()['data'] ?? [];

    return view('welcome', compact('products', 'categories', 'selectedCategory', 'search', 'sort', 'productUrl'));
});

// ==========================================
// 2. TRANG ADMIN QUẢN LÝ THỰC ĐƠN (/admin)
// ==========================================
Route::get('/admin', function () {
    $categories = Http::get('http://localhost:1337/api/categories')->json()['data'] ?? [];
    $products = Http::get('http://localhost:1337/api/products?populate=*&sort=createdAt:desc')->json()['data'] ?? [];

    return view('admin', compact('products', 'categories'));
});

// Xử lý Thêm món mới từ Admin Laravel -> Gửi POST sang Strapi
Route::post('/admin/products', function (Request $request) {
    $response = Http::post('http://localhost:1337/api/products', [
        'data' => [
            'titile' => $request->input('titile'),
            'price' => (int) $request->input('price'),
            'description' => $request->input('description'),
            'isBestSeller' => $request->has('isBestSeller'),
            'category' => $request->input('categoryDocumentId'),
        ]
    ]);

    if ($response->successful()) {
        return redirect('/admin')->with('success', 'Đã thêm món mới lên Strapi 5 thành công!');
    }

    return redirect('/admin')->with('error', 'Thêm thất bại. Kiểm tra lại quyền create của Product!');
});

// Xử lý Xóa món từ Admin Laravel -> Gửi DELETE sang Strapi
Route::delete('/admin/products/{documentId}', function ($documentId) {
    $response = Http::delete("http://localhost:1337/api/products/{$documentId}");

    if ($response->successful()) {
        return redirect('/admin')->with('success', 'Đã xóa món khỏi hệ thống Strapi!');
    }

    return redirect('/admin')->with('error', 'Xóa thất bại. Kiểm tra lại quyền delete của Product!');
});