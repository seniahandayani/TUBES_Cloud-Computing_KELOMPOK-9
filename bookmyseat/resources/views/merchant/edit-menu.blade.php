<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#1e1e1e] text-white">
    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626]">
        <div class="max-w-3xl mx-auto px-4"><a href="/merchant/dashboard" class="text-[#E5B887] font-bold flex items-center"><i class="fas fa-arrow-left mr-3"></i> Kembali</a></div>
    </nav>
    
    <main class="max-w-3xl mx-auto px-4 py-10">
        <div class="mb-8 border-b border-gray-700/50 pb-4">
            <h1 class="text-3xl font-extrabold text-white mb-1"><i class="fas fa-edit text-[#E5B887] mr-2"></i> Edit Menu</h1>
            <p class="text-gray-400">Cabang: <span class="text-[#E5B887] font-bold">{{ $cafe->name }}</span></p>
        </div>

        <div class="bg-[#2A2626] rounded-2xl p-8 border border-gray-700 shadow-lg">
            <form action="/merchant/cafe/{{ $cafe->id }}/menu/{{ $menu->id }}/update" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-32 h-32 object-cover rounded-xl border border-gray-700 mb-4">
                    <label class="block text-sm text-gray-400 mb-2">Ganti Foto Menu (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2 text-sm text-gray-400">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Nama Menu</label>
                        <input type="text" name="name" value="{{ $menu->name }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ $menu->price }}" min="0" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Tipe Menu</label>
                    <select name="type" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                        <option value="food" {{ $menu->type == 'food' ? 'selected' : '' }}>Makanan (Food)</option>
                        <option value="beverage" {{ $menu->type == 'beverage' ? 'selected' : '' }}>Minuman (Beverage)</option>
                    </select>
                </div>
                
                <div class="mb-8">
                    <label class="block text-sm text-gray-400 mb-2">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">{{ $menu->description }}</textarea>
                </div>
                
                <button type="submit" class="w-full bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] font-bold py-4 rounded-xl shadow-md transition flex justify-center items-center">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </main>
</body>
</html>