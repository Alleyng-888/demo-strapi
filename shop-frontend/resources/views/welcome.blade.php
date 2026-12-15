<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumos Tea & Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-50 text-stone-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-stone-200 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-amber-800 text-white flex items-center justify-center font-bold text-lg">L</div>
                <span class="font-bold text-lg tracking-tight text-stone-900">LUMOS TEA & COFFEE</span>
            </a>
            <a href="/admin" class="bg-stone-900 hover:bg-amber-800 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                Quản lý cửa hàng →
            </a>
        </div>
    </nav>

    <!-- Hero Banner gọn đẹp như web thật -->
    <section class="bg-gradient-to-r from-amber-950 via-amber-900 to-stone-900 text-white py-12">
        <div class="max-w-6xl mx-auto px-4">
            <span class="text-amber-300 text-xs font-semibold uppercase tracking-widest">Handcrafted Drinks & Bakery</span>
            <h1 class="text-3xl sm:text-4xl font-bold mt-2">Thực đơn Lumos Tea & Coffee</h1>
            <p class="text-amber-100/80 text-sm sm:text-base mt-2 max-w-xl">
                Thưởng thức hương vị trà đậm đà, cà phê rang mộc và các loại bánh tươi mới mỗi ngày.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        <!-- Bộ lọc -->
        <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm mb-8 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                <a href="/" class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ empty($selectedCategory) ? 'bg-amber-800 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    Tất cả ({{ count($products) }})
                </a>
                @foreach($categories as $cat)
                    @php $catId = $cat['documentId'] ?? ''; @endphp
                    <a href="/?category={{ $catId }}&search={{ $search }}&sort={{ $sort }}"
                       class="px-4 py-1.5 rounded-full text-sm font-medium transition {{ $selectedCategory === $catId ? 'bg-amber-800 text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                        {{ $cat['name'] ?? 'Danh mục' }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="/" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                @if(!empty($selectedCategory))
                    <input type="hidden" name="category" value="{{ $selectedCategory }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm tên món..."
                       class="border border-stone-300 rounded-xl px-3.5 py-1.5 text-sm focus:outline-none focus:border-amber-700 w-full sm:w-48">
                <select name="sort" onchange="this.form.submit()"
                        class="border border-stone-300 rounded-xl px-3 py-1.5 text-sm bg-white">
                    <option value="">Mặc định</option>
                    <option value="price:asc" {{ $sort === 'price:asc' ? 'selected' : '' }}>Giá: Thấp → Cao</option>
                    <option value="price:desc" {{ $sort === 'price:desc' ? 'selected' : '' }}>Giá: Cao → Thấp</option>
                </select>
                <button type="submit" class="bg-stone-900 hover:bg-amber-800 text-white text-sm px-4 py-1.5 rounded-xl">Tìm</button>
            </form>
        </div>

        <!-- Lưới sản phẩm -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($products as $item)
                @php
                    $productName = $item['titile'] ?? $item['title'] ?? $item['name'] ?? 'Sản phẩm';
                    $productPrice = $item['price'] ?? 0;
                @endphp
                <div class="group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                    <div class="relative overflow-hidden bg-stone-100 h-56">
                        @if(!empty($item['image']['url']))
                            <img src="http://localhost:1337{{ $item['image']['url'] }}" alt="{{ $productName }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-stone-400 text-sm">Món mới</div>
                        @endif
                        <span class="absolute top-3 left-3 bg-white/95 text-amber-900 text-xs font-semibold px-3 py-1 rounded-full shadow-sm">
                            {{ $item['category']['name'] ?? 'Đồ uống' }}
                        </span>
                        @if(!empty($item['isBestSeller']))
                            <span class="absolute top-3 right-3 bg-rose-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow">★ BEST SELLER</span>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-stone-900">{{ $productName }}</h3>
                            <p class="text-sm text-stone-500 mt-1.5 line-clamp-2">{{ $item['description'] ?? 'Hương vị pha chế tươi mới mỗi ngày.' }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
                            <span class="text-amber-800 font-bold text-lg">{{ number_format((float)$productPrice) }} đ</span>
                            <span class="text-xs text-stone-400">Sẵn sàng phục vụ</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>