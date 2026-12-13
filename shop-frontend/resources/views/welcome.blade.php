<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cửa Hàng Đồ Uống - Demo Strapi & Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">
    <!-- Thanh tiêu đề -->
    <header class="bg-indigo-600 text-white py-6 shadow-md">
        <div class="max-w-5xl mx-auto px-4 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">TIỆM TRÀ & CÀ PHÊ DEMO</h1>
                <p class="text-indigo-200 text-sm mt-1">Giao diện Frontend (Laravel) — Dữ liệu từ Headless CMS (Strapi 5)</p>
            </div>
            <span class="bg-indigo-800 text-xs px-3 py-1.5 rounded-full font-medium">
                API Connected
            </span>
        </div>
    </header>

    <!-- Danh sách sản phẩm -->
    <main class="max-w-5xl mx-auto px-4 py-10">
        <h2 class="text-xl font-bold mb-6 border-l-4 border-indigo-600 pl-3">Menu Hôm Nay</h2>

        @if(count($products) === 0)
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-lg">
                Chưa có sản phẩm nào được hiển thị. Hãy kiểm tra xem Strapi đã bật và bấm Publish sản phẩm chưa!
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($products as $item)
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden border border-slate-100 flex flex-col">
                        <!-- Hình ảnh sản phẩm -->
                        @if(!empty($item['image']['url']))
                            <img src="http://localhost:1337{{ $item['image']['url'] }}" 
                                 alt="{{ $item['title'] }}" 
                                 class="w-full h-52 object-cover">
                        @else
                            <div class="w-full h-52 bg-slate-200 flex items-center justify-center text-slate-400 text-sm">
                                Không có hình ảnh
                            </div>
                        @endif

                        <!-- Nội dung chi tiết -->
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="inline-block text-xs font-semibold bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md mb-2">
                                    {{ $item['category']['name'] ?? 'Chưa phân loại' }}
                                </span>
                                <h3 class="text-lg font-bold text-slate-900">{{ $item['title'] }}</h3>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-rose-600 font-bold text-lg">
                                    {{ number_format($item['price']) }} đ
                                </span>
                                <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-3.5 py-1.5 rounded-lg transition">
                                    Đặt món
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>