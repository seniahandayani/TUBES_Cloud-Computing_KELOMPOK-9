<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#1e1e1e] text-white">
    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626]">
        <div class="max-w-3xl mx-auto px-4"><a href="/merchant/dashboard" class="text-[#E5B887] font-bold flex items-center"><i class="fas fa-arrow-left mr-3"></i> Kembali</a></div>
    </nav>
    <main class="max-w-3xl mx-auto px-4 py-10">
        <div class="mb-8 border-b border-gray-700/50 pb-4">
            <h1 class="text-3xl font-extrabold text-white mb-1"><i class="fas fa-utensils text-[#E5B887] mr-2"></i> Tambah Menu Baru</h1>
            <p class="text-gray-400">Untuk cabang: <span class="text-[#E5B887] font-bold">{{ $cafe->name }}</span></p>
        </div>

        <div class="bg-[#2A2626] rounded-2xl p-8 border border-gray-700 shadow-lg">
            <form action="/merchant/cafe/{{ $cafe->id }}/menu/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Foto Menu (Wajib)</label>
                    <input type="file" name="image" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2 text-sm text-gray-400">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Nama Menu</label>
                        <input type="text" name="name" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" min="0" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Tipe Menu</label>
                    <select name="type" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                        <option value="food">Makanan (Food)</option>
                        <option value="beverage">Minuman (Beverage)</option>
                    </select>
                </div>
                <div class="mb-8">
                    <label class="block text-sm text-gray-400 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white"></textarea>
                </div>
                
                <button type="submit" class="w-full bg-green-600 hover:bg-green-500 text-white font-bold py-4 rounded-xl shadow-md transition flex justify-center items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Tambahkan Menu
                </button>
            </form>
        </div>
    </main>
</body>
</html>