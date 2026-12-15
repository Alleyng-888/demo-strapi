<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Trị Thực Đơn — Lumos Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">

    <!-- Navbar Admin -->
    <nav class="bg-slate-900 text-white sticky top-0 z-20 shadow">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="bg-indigo-600 text-white text-xs font-bold px-2.5 py-1 rounded">ADMIN PANEL</span>
                <span class="font-bold text-lg">Quản Lý Thực Đơn</span>
            </div>
            <a href="/" class="bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                ← Xem Trang Khách Hàng
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        <!-- Thông báo -->
        @if(session('success'))
            <div class="bg-emerald-600 text-white px-4 py-3 rounded-xl shadow mb-6 text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-600 text-white px-4 py-3 rounded-xl shadow mb-6 text-sm font-medium">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cột trái: Form Thêm món mới (POST /api/products) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
                <h2 class="text-lg font-bold text-slate-900 mb-1">Thêm món mới</h2>

                <form method="POST" action="/admin/products" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tên món *</label>
                        <input type="text" name="titile" required placeholder="VD: Trà Sen Vàng"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Danh mục *</label>
                        <select name="categoryDocumentId" required
                                class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm bg-white focus:outline-none focus:border-indigo-600">
                            @foreach($categories as $cat)
                                <option value="{{ $cat['documentId'] ?? '' }}">{{ $cat['name'] ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Giá bán (VNĐ) *</label>
                        <input type="number" name="price" required placeholder="39000"
                               class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Mô tả ngắn</label>
                        <textarea name="description" rows="2" placeholder="Mô tả hương vị..."
                                  class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-indigo-600"></textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="isBestSeller" id="bestSeller" class="rounded text-indigo-600">
                        <label for="bestSeller" class="text-sm text-slate-700">Đánh dấu là Best Seller</label>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow transition">
                        + Lưu món lên Strapi
                    </button>
                </form>
            </div>

            <!-- Cột phải: Bảng danh sách món hiện có -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Danh sách thực đơn hiện tại ({{ count($products) }} món)</h2>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                            <tr>
                                <th class="px-6 py-3">Tên món</th>
                                <th class="px-6 py-3">Danh mục</th>
                                <th class="px-6 py-3">Giá bán</th>
                                <th class="px-6 py-3 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($products as $item)
                                @php $name = $item['titile'] ?? $item['title'] ?? 'Món'; @endphp
                                <tr class="hover:bg-slate-50/80">
                                    <td class="px-6 py-4 font-semibold text-slate-900">
                                        {{ $name }}
                                        @if(!empty($item['isBestSeller']))
                                            <span class="ml-1.5 text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full">★ Hot</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ $item['category']['name'] ?? '-' }}</td>
                                    <td class="px-6 py-4 font-medium text-amber-800">{{ number_format((float)($item['price'] ?? 0)) }} đ</td>
                                    <td class="px-6 py-4 text-right">
                                        <form method="POST" action="/admin/products/{{ $item['documentId'] ?? '' }}" onsubmit="return confirm('Xóa món này khỏi Strapi?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 font-medium text-xs bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg transition">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>