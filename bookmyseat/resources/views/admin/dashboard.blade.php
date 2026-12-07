<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Super Dashboard - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1F1C1C; rounded: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5B887; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen">
    
    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626] sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <a href="/admin/dashboard" class="text-2xl font-black tracking-tight text-red-500 flex items-center">
                <i class="fas fa-shield-alt mr-2"></i> ADMIN PORTAL
            </a>
            <div class="flex items-center space-x-6">
                <span class="font-medium bg-red-900/30 text-red-400 px-3 py-1 rounded-lg border border-red-500/50">{{ Auth::user()->name }}</span>
                <form method="POST" action="/logout" class="inline m-0 p-0 border-l border-gray-600 pl-6">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-white transition font-bold flex items-center"><i class="fas fa-sign-out-alt mr-2"></i> Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6 flex items-center"><i class="fas fa-check-circle mr-3"></i> {{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-[#2A2626] p-6 rounded-2xl border border-gray-700/50 shadow-lg border-l-4 border-l-green-500">
                <p class="text-gray-400 text-sm font-bold mb-1">Total Perputaran Uang Platform</p>
                <h3 class="text-3xl font-black text-white">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-[#2A2626] p-6 rounded-2xl border border-gray-700/50 shadow-lg border-l-4 border-l-blue-500">
                <p class="text-gray-400 text-sm font-bold mb-1">Total Reservasi Masuk</p>
                <h3 class="text-3xl font-black text-white">{{ $totalTransactions }} <span class="text-base text-gray-500 font-normal">Transaksi</span></h3>
            </div>
            <div class="bg-[#2A2626] p-6 rounded-2xl border border-gray-700/50 shadow-lg border-l-4 border-l-[#E5B887]">
                <p class="text-gray-400 text-sm font-bold mb-1">Merchant Aktif</p>
                <h3 class="text-3xl font-black text-white">{{ $activeMerchants }} <span class="text-base text-gray-500 font-normal">Mitra</span></h3>
            </div>
        </div>

        <h2 class="text-xl font-bold mb-4 text-[#E5B887] border-b border-gray-700 pb-2"><i class="fas fa-clipboard-check mr-2"></i> Antrean Verifikasi cafe Baru</h2>
        <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 overflow-hidden shadow-lg mb-10">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#1F1C1C] text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-4 border-b border-gray-700">Info Cafe</th>
                        <th class="p-4 border-b border-gray-700">Pemilik (Merchant)</th>
                        <th class="p-4 border-b border-gray-700">Kapasitas</th>
                        <th class="p-4 border-b border-gray-700 text-right">Aksi Persetujuan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-300 divide-y divide-gray-700/50">
                    @forelse($pendingCafes as $cafe)
                        <tr class="hover:bg-[#3D3535]/50 transition">
                            <td class="p-4">
                                <div class="font-bold text-white text-base">{{ $cafe->name }}</div>
                                <div class="text-xs text-gray-400">{{ $cafe->location }}</div>
                            </td>
                            <td class="p-4 font-medium">{{ $cafe->user->name }}</td>
                            <td class="p-4"><span class="bg-gray-800 px-2 py-1 rounded text-xs">{{ $cafe->total_capacity }} Pax</span></td>
                            <td class="p-4 text-right flex justify-end space-x-2">
                                <form action="/admin/cafe/{{ $cafe->id }}/status" method="POST">
                                    @csrf <input type="hidden" name="action" value="approved">
                                    <button type="submit" class="bg-green-600 hover:bg-green-500 text-white text-xs font-bold px-3 py-2 rounded-md"><i class="fas fa-check mr-1"></i> Terima</button>
                                </form>
                                <form action="/admin/cafe/{{ $cafe->id }}/status" method="POST">
                                    @csrf <input type="hidden" name="action" value="rejected">
                                    <button type="submit" class="bg-red-600 hover:bg-red-500 text-white text-xs font-bold px-3 py-2 rounded-md"><i class="fas fa-times mr-1"></i> Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-gray-500 italic">Tidak ada cafe baru yang menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-bold mb-4 text-gray-300 border-b border-gray-700 pb-2"><i class="fas fa-users-cog mr-2"></i> Manajemen Merchant</h2>
                <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 overflow-hidden shadow-lg h-96 overflow-y-auto custom-scrollbar">
                    <table class="w-full text-left">
                        <thead class="bg-[#1F1C1C] text-gray-400 text-xs uppercase sticky top-0">
                            <tr>
                                <th class="p-4">Merchant</th>
                                <th class="p-4">Cabang</th>
                                <th class="p-4 text-right">Status / Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300 divide-y divide-gray-700/50">
                            @foreach($merchants as $merchant)
                                <tr class="hover:bg-[#3D3535]/50 transition">
                                    <td class="p-4">
                                        <div class="font-bold text-white">{{ $merchant->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $merchant->email }}</div>
                                    </td>
                                    <td class="p-4 text-center">{{ $merchant->seats_count }}</td>
                                    <td class="p-4 text-right">
                                        <form action="/admin/merchant/{{ $merchant->id }}/status" method="POST">
                                            @csrf
                                            @if($merchant->status == 'active')
                                                <input type="hidden" name="action" value="blocked">
                                                <button type="submit" onclick="return confirm('Yakin ingin memblokir merchant ini? Semua cafenya akan hilang dari aplikasi!')" class="text-xs font-bold text-red-400 border border-red-500/50 hover:bg-red-900/50 px-3 py-1.5 rounded transition">Blokir</button>
                                            @else
                                                <input type="hidden" name="action" value="active">
                                                <button type="submit" class="text-xs font-bold text-green-400 border border-green-500/50 hover:bg-green-900/50 px-3 py-1.5 rounded transition">Buka Blokir</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold mb-4 text-gray-300 border-b border-gray-700 pb-2"><i class="fas fa-stream mr-2"></i> Live Monitoring Transaksi</h2>
                <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 overflow-hidden shadow-lg h-96 overflow-y-auto custom-scrollbar">
                    <div class="p-4 space-y-3">
                        @forelse($recentBookings as $booking)
                            <div class="bg-[#1F1C1C] p-3 rounded-lg border border-gray-700/50 flex justify-between items-center">
                                <div>
                                    <p class="text-xs text-[#E5B887] font-mono mb-1">{{ $booking->booking_code }}</p>
                                    <p class="text-sm font-bold text-white">{{ $booking->user->name }} <i class="fas fa-arrow-right text-gray-600 mx-1 text-[10px]"></i> {{ $booking->seat->name }}</p>
                                    <p class="text-xs text-gray-400 mt-1">Rp {{ number_format($booking->total_price, 0, ',', '.') }} • {{ $booking->guests }} Tamu</p>
                                </div>
                                <div class="text-right">
                                    @if($booking->payment_status == 'paid') <span class="bg-green-900/30 text-green-400 text-[10px] font-bold px-2 py-1 rounded uppercase">Lunas</span>
                                    @else <span class="bg-red-900/30 text-red-400 text-[10px] font-bold px-2 py-1 rounded uppercase">Belum Bayar</span> @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 text-sm mt-10">Belum ada transaksi di platform.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </main>
</body>
</html>