<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buka Cabang Baru - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-[#1e1e1e] text-white">
    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626]">
        <div class="max-w-4xl mx-auto px-4"><a href="/merchant/dashboard" class="text-[#E5B887] font-bold flex items-center"><i class="fas fa-arrow-left mr-3"></i> Kembali</a></div>
    </nav>
    <main class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-extrabold mb-8"><i class="fas fa-store text-[#E5B887] mr-2"></i> Buka Cabang Baru</h1>
        <div class="bg-[#2A2626] rounded-2xl p-8 border border-gray-700 shadow-lg">
            <form action="/merchant/cafe/store" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Foto Cabang (Wajib)</label>
                    <input type="file" name="image" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2 text-sm text-gray-400">
                </div>
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Dokumen Izin Usaha / KTP (Wajib, PDF/DOC)</label>
                    <input type="file" name="document" accept=".pdf,.doc,.docx" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2 text-sm text-gray-400">
                    <p class="text-[10px] text-gray-500 mt-1">Maksimal ukuran file: 5MB.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Nama Cabang</label>
                        <input type="text" name="name" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Lokasi / Alamat</label>
                        <input type="text" name="location" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-sm text-gray-400 mb-2">Deskripsi Tempat</label>
                    <textarea name="description" rows="4" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Kapasitas Maksimal (Tamu)</label>
                        <input type="number" name="total_capacity" min="1" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Jam Buka</label>
                        <input type="time" name="open_time" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white" style="color-scheme: dark;">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Jam Tutup</label>
                        <input type="time" name="close_time" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white" style="color-scheme: dark;">
                    </div>
                </div>
                <button type="submit" class="w-full bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] font-bold py-4 rounded-xl shadow-md transition">Buka Cabang Sekarang</button>
            </form>
        </div>
    </main>
</body>
</html>