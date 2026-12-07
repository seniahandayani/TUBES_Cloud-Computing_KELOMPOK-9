<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Dashboard - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1F1C1C; rounded: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5B887; border-radius: 10px; }
        
        /* Kanvas Modal Kasir */
        .seat-kasir-item {
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; border-radius: 8px; cursor: pointer; user-select: none;
            transition: all 0.2s;
        }
        .seat-kasir-item:active { transform: scale(0.9); }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626] sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4">
            <a href="/merchant/dashboard" class="text-2xl font-bold tracking-tight text-[#E5B887] flex items-center">
                <i class="fas fa-store mr-2"></i> Merchant Portal
            </a>
            <div class="flex items-center space-x-6">
                <div class="flex items-center text-gray-300">
                    <i class="fas fa-user-tie text-xl mr-2 text-gray-400"></i>
                    <span class="font-medium text-sm md:text-base">{{ Auth::user()->name }}</span>
                    <span class="ml-2 bg-[#3D3535] text-xs px-2 py-1 rounded border border-gray-600">{{ Auth::user()->role == 'merchant' ? 'Pemilik' : 'Manajer Cabang' }}</span>
                </div>
                <form method="POST" action="/logout" class="inline m-0 p-0 border-l border-gray-600 pl-6">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition text-sm font-medium flex items-center">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 w-full flex-grow">
        
        <div class="mb-4">
            <h1 class="text-3xl font-extrabold mb-2">Dashboard Overview</h1>
            <p class="text-gray-400">Pantau performa bisnis dan kelola reservasi cafe Anda.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mt-4 mb-6 flex items-center">
                <i class="fas fa-check-circle text-xl mr-3"></i> {{ session('success') }}
            </div>
        @endif
        @error('capacity')
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mt-4 mb-6 flex items-center">
                <i class="fas fa-exclamation-triangle text-xl mr-3"></i> {{ $message }}
            </div>
        @enderror

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 mt-6">
            <div class="bg-gradient-to-br from-[#2A2626] to-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 opacity-10">
                    <i class="fas fa-wallet text-9xl text-[#E5B887]"></i>
                </div>
                <div>
                    <p class="text-gray-400 text-sm font-medium mb-1 relative z-10">Saldo Bisa Ditarik</p>
                    <h3 class="text-3xl font-bold text-[#E5B887] relative z-10">Rp {{ number_format($availableBalance, 0, ',', '.') }}</h3>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-700/50 relative z-10 flex justify-between items-center text-xs">
                    <span class="text-gray-500">Total Kotor: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    <a href="#withdraw-section" class="bg-[#E5B887] text-[#1e1e1e] px-3 py-1.5 rounded-lg font-bold hover:bg-[#d4a06d] transition">Tarik Dana</a>
                </div>
            </div>

            <div class="bg-gradient-to-br from-[#2A2626] to-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 opacity-10">
                    <i class="fas fa-calendar-check text-9xl text-[#E5B887]"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium mb-1 relative z-10">Total Transaksi Reservasi</p>
                <h3 class="text-3xl font-bold text-white relative z-10">{{ $totalBookings }} <span class="text-lg text-gray-500 font-normal">Pesanan</span></h3>
            </div>

            <div class="bg-gradient-to-br from-[#2A2626] to-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50 shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 opacity-10">
                    <i class="fas fa-store-alt text-9xl text-[#E5B887]"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium mb-1 relative z-10">Cabang Dikelola</p>
                <h3 class="text-3xl font-bold text-white relative z-10">{{ $activeCafes }} <span class="text-lg text-gray-500 font-normal">Tempat</span></h3>
            </div>
        </div>

        <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 p-6 shadow-lg mb-10 flex flex-col md:flex-row items-center justify-between">
            <div class="mb-4 md:mb-0 w-full md:w-1/2">
                <h2 class="text-xl font-bold text-white mb-2 flex items-center"><i class="fas fa-qrcode mr-2 text-[#E5B887]"></i> Fast Check-in</h2>
                <p class="text-gray-400 text-sm">Masukkan kode BMS pelanggan. Kode otomatis hangus jika terlambat lebih dari 1 jam dari jadwal.</p>
            </div>
            
            <div class="w-full md:w-1/2 flex flex-col items-end">
                <form action="/merchant/checkin" method="POST" class="w-full max-w-md flex relative">
                    @csrf
                    <input type="text" name="booking_code" placeholder="Cth: BMS-12345" required autocomplete="off" class="w-full bg-[#1F1C1C] border border-gray-600 rounded-l-xl px-5 py-3.5 text-white font-mono tracking-widest focus:outline-none focus:border-[#E5B887] uppercase placeholder-gray-600">
                    <button type="submit" class="bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] font-bold px-6 py-3.5 rounded-r-xl transition flex items-center shadow-md whitespace-nowrap shrink-0">
                        Check-in <i class="fas fa-sign-in-alt ml-2"></i>
                    </button>
                </form>
                
                @error('checkin')
                    <div class="text-red-400 text-sm mt-2 font-medium w-full max-w-md bg-red-900/20 p-2 rounded border border-red-500/30 flex items-start">
                        <i class="fas fa-exclamation-triangle mt-0.5 mr-2"></i> {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="mb-12">
            <div class="flex justify-between items-end mb-6">
                <h2 class="text-2xl font-bold text-white border-b border-gray-700 pb-2 w-full">Reservasi Masuk Terbaru</h2>
            </div>
            <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 overflow-hidden shadow-lg">
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#1F1C1C] text-gray-400 text-sm uppercase tracking-wider">
                                <th class="p-4 font-semibold border-b border-gray-700">Kode & Cafe</th>
                                <th class="p-4 font-semibold border-b border-gray-700">Pelanggan</th>
                                <th class="p-4 font-semibold border-b border-gray-700">Jadwal</th>
                                <th class="p-4 font-semibold border-b border-gray-700">Kursi Dipilih</th>
                                <th class="p-4 font-semibold border-b border-gray-700">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-300 divide-y divide-gray-700/50">
                            @php $hasBookings = false; @endphp
                            @foreach($myCafes as $cafe)
                                @foreach($cafe->bookings as $booking)
                                    @php $hasBookings = true; @endphp
                                    <tr class="hover:bg-[#3D3535]/50 transition">
                                        <td class="p-4">
                                            <div class="font-mono text-xs text-[#E5B887] mb-1">{{ $booking->booking_code }}</div>
                                            <div class="font-bold text-white text-sm">{{ $cafe->name }}</div>
                                        </td>
                                        <td class="p-4"><div class="font-medium text-white">{{ $booking->user->name ?? 'User Dihapus' }}</div></td>
                                        <td class="p-4">
                                            <div class="text-sm">{{ \Carbon\Carbon::parse($booking->reservation_date)->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-400 mt-1"><i class="far fa-clock mr-1"></i> {{ date('H:i', strtotime($booking->reservation_time)) }}</div>
                                        </td>
                                        <td class="p-4">
                                            <span class="bg-[#1F1C1C] text-[#E5B887] px-3 py-1.5 rounded border border-gray-600 font-bold font-mono text-xs">
                                                {{ $booking->selected_seats ?? 'Tidak Memilih' }}
                                            </span>
                                        </td>
                                        <td class="p-4">
                                            @if($booking->status == 'completed') 
                                                <span class="text-gray-400 text-xs font-bold bg-gray-800 px-3 py-1.5 rounded-full border border-gray-600"><i class="fas fa-check-double mr-1"></i> Selesai</span>
                                            @elseif($booking->status == 'cancelled') 
                                                <span class="text-red-400 text-xs font-bold bg-red-900/20 px-3 py-1.5 rounded-full border border-red-500/30">Dibatalkan</span>
                                            @elseif($booking->status == 'seated')
                                                <div class="flex flex-col items-start space-y-2">
                                                    <span class="text-blue-400 text-xs font-bold bg-blue-900/20 px-3 py-1.5 rounded-full border border-blue-500/30"><i class="fas fa-chair mr-1"></i> Sedang Duduk</span>
                                                    <form action="/merchant/booking/complete/{{ $booking->id }}" method="POST" class="m-0 p-0">
                                                        @csrf
                                                        <button type="submit" onclick="return confirm('Pelanggan sudah pulang? Kursi akan dikembalikan ke sistem secara otomatis.')" class="bg-blue-600 hover:bg-blue-500 text-white text-[10px] font-bold px-2 py-1 rounded transition shadow"><i class="fas fa-sign-out-alt mr-1"></i> Check-Out</button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-[#E5B887] text-xs font-bold bg-[#E5B887]/10 px-3 py-1.5 rounded-full border border-[#E5B887]/30"><i class="fas fa-clock mr-1"></i> Mendatang / Tunggu Check-in</span>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                            @if(!$hasBookings)
                                <tr><td colspan="5" class="p-8 text-center text-gray-500"><i class="fas fa-inbox text-4xl mb-3 opacity-30"></i><p>Belum ada reservasi masuk.</p></td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mb-12">
            <div class="flex justify-between items-end mb-6 border-b border-gray-700 pb-2">
                <h2 class="text-2xl font-bold text-gray-400">Manajemen Cabang</h2>
                @if(Auth::user()->role === 'merchant')
                <a href="/merchant/cafe/create" class="bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] px-4 py-2 rounded-lg font-bold transition flex items-center text-sm shadow-md">
                    <i class="fas fa-plus mr-2"></i> Tambah Cabang
                </a>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($myCafes as $cafe)
                    <div class="flex flex-col bg-[#2A2626] border border-gray-700/50 rounded-2xl overflow-hidden shadow-md {{ $cafe->status == 'rejected' ? 'opacity-70' : '' }}">
                        <div class="flex relative">
                            <img src="{{ asset('storage/' . $cafe->image) }}" class="w-32 object-cover opacity-80 shrink-0">
                            <div class="p-5 flex flex-col justify-between flex-grow">
                                <div>
                                    <div class="flex items-center flex-wrap gap-2 mb-1">
                                        <h3 class="font-bold text-lg text-white">{{ $cafe->name }}</h3>
                                    </div>
                                    <p class="text-sm text-gray-400 mb-3"><i class="far fa-clock mr-1 text-[#E5B887]"></i> {{ date('H:i', strtotime($cafe->open_time)) }} - {{ date('H:i', strtotime($cafe->close_time)) }}</p>
                                </div>
                                <div class="flex justify-between items-end mt-4 border-t border-gray-700/50 pt-4">
                                    
                                    <div>
                                        <p class="text-[11px] text-gray-500 mb-2 font-bold tracking-wider uppercase">Tersedia: {{ $cafe->available_slots }} Kursi</p>
                                        <button type="button" onclick="openKasirModal({{ $cafe->id }}, '{{ addslashes($cafe->name) }}', '{{ $cafe->layout_map }}', '{{ $cafe->locked_seats ?? '' }}', {{ $cafe->total_capacity }}, {{ $cafe->available_slots }})" class="bg-[#3D3535] hover:bg-[#E5B887] text-[#E5B887] hover:text-[#1e1e1e] px-4 py-2 rounded-lg transition border border-[#E5B887]/50 text-xs font-bold flex items-center shadow-sm">
                                            <i class="fas fa-desktop mr-2"></i> Atur Kasir Walk-in
                                        </button>
                                    </div>

                                    <div class="flex space-x-2">
                                        <a href="/merchant/cafe/{{ $cafe->id }}/menu/create" class="text-xs bg-green-900/30 hover:bg-green-600 text-green-400 hover:text-white px-3 py-2.5 rounded-lg border border-green-700/50 transition flex items-center shadow-sm shrink-0">
                                            <i class="fas fa-utensils mr-1"></i> + Menu
                                        </a>
                                        <a href="/merchant/cafe/{{ $cafe->id }}/edit" class="text-xs bg-[#3D3535] hover:bg-gray-600 text-white px-3 py-2.5 rounded-lg border border-gray-600 transition flex items-center shadow-sm shrink-0">
                                            <i class="fas fa-cog mr-1"></i> Kelola
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div id="withdraw-section" class="mb-12">
            <h2 class="text-2xl font-bold mb-6 text-gray-400 border-b border-gray-700 pb-2">Keuangan & Penarikan Dana</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1 bg-[#2A2626] rounded-2xl border border-gray-700/50 p-6 shadow-lg h-fit">
                    <h3 class="font-bold text-white mb-4 flex items-center"><i class="fas fa-money-bill-wave mr-2 text-[#E5B887]"></i> Form Penarikan</h3>
                    <form action="/merchant/withdraw" method="POST">
                        @csrf
                        <div class="mb-4"><label class="block text-xs text-gray-400 mb-1">Jumlah Tarik (Rp)</label><input type="number" name="amount" min="10000" max="{{ $availableBalance }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-[#E5B887]"></div>
                        <div class="mb-4"><label class="block text-xs text-gray-400 mb-1">Bank Tujuan</label><select name="bank_name" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2.5 text-white"><option value="BCA">BCA</option><option value="Mandiri">Mandiri</option></select></div>
                        <div class="mb-4"><label class="block text-xs text-gray-400 mb-1">Nomor Rekening</label><input type="text" name="account_number" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2.5 text-white"></div>
                        <div class="mb-6"><label class="block text-xs text-gray-400 mb-1">Nama Pemilik</label><input type="text" name="account_name" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-2.5 text-white"></div>
                        <button type="submit" {{ $availableBalance < 10000 ? 'disabled' : '' }} class="w-full bg-[#E5B887] hover:bg-[#d4a06d] disabled:bg-gray-600 disabled:text-gray-400 text-[#1e1e1e] font-bold py-3 rounded-xl transition shadow-md">Ajukan Penarikan</button>
                    </form>
                </div>
                <div class="lg:col-span-2 bg-[#2A2626] rounded-2xl border border-gray-700/50 overflow-hidden shadow-lg h-fit">
                    <div class="p-5 border-b border-gray-700/50 bg-[#1F1C1C]"><h3 class="font-bold text-white flex items-center"><i class="fas fa-history mr-2 text-gray-400"></i> Riwayat Penarikan Anda</h3></div>
                    <div class="overflow-x-auto custom-scrollbar max-h-[400px]">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-[#2A2626] text-gray-400 text-xs uppercase tracking-wider sticky top-0"><tr><th class="p-4 font-semibold border-b border-gray-700">Tanggal</th><th class="p-4 font-semibold border-b border-gray-700">Jumlah</th><th class="p-4 font-semibold border-b border-gray-700">Status</th></tr></thead>
                            <tbody class="text-gray-300 divide-y divide-gray-700/50">
                                @foreach($withdrawals as $wd)
                                <tr class="text-sm hover:bg-[#3D3535]/50"><td class="p-4">{{ \Carbon\Carbon::parse($wd->created_at)->format('d M Y') }}</td><td class="p-4 font-bold text-[#E5B887]">Rp {{ number_format($wd->amount, 0, ',', '.') }}</td><td class="p-4">{{ $wd->status }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <div id="kasirModal" class="fixed inset-0 bg-black/80 z-[100] hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-[#2A2626] rounded-2xl w-full max-w-4xl border border-gray-600/50 shadow-2xl flex flex-col h-[90vh]">
            
            <div class="p-5 border-b border-gray-700 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center"><i class="fas fa-desktop text-[#E5B887] mr-2"></i> Kasir Walk-in: <span id="modalCafeName" class="ml-2"></span></h2>
                    <p class="text-xs text-gray-400 mt-1">Klik kursi untuk mengisi (merah) atau mengosongkan (abu-abu) secara manual.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-[#1F1C1C] px-3 py-1 rounded-lg border border-gray-600 flex flex-col items-center">
                        <span class="text-[10px] text-gray-400 uppercase">Tersedia</span>
                        <span id="modalAvailableSlots" class="font-bold text-[#E5B887] text-lg">0</span>
                    </div>
                    <button onclick="closeKasirModal()" class="text-gray-400 hover:text-red-400 transition w-8 h-8 flex items-center justify-center rounded-full bg-[#1F1C1C] border border-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-3 bg-[#1F1C1C] border-b border-gray-700 flex justify-center space-x-6 text-xs text-gray-300 shrink-0">
                <div class="flex items-center"><div class="w-4 h-4 bg-[#3D3535] rounded mr-2 border border-gray-500"></div> Kosong (Tersedia)</div>
                <div class="flex items-center"><div class="w-4 h-4 bg-red-900 rounded mr-2 border border-red-500/50"></div> Terisi (Dikunci Kasir)</div>
            </div>

            <div class="flex-grow relative overflow-auto custom-scrollbar p-4 bg-[#1e1e1e]">
                <div id="modalSeatMap" class="w-full h-[500px] relative bg-[#1F1C1C] rounded-xl border border-gray-700" style="background-image: radial-gradient(#3D3535 1px, transparent 1px); background-size: 20px 20px;">
                    <div class="w-full h-8 bg-[#3D3535] flex items-center justify-center border-b border-gray-700 rounded-t-xl absolute top-0 left-0">
                        <span class="text-[10px] font-bold text-gray-500 tracking-[0.3em] uppercase">Area Meja Kasir / Bar</span>
                    </div>
                    <div id="modalSeatsWrapper" class="absolute inset-0 top-8"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentCafeId = null;

        function openKasirModal(id, name, layoutStr, lockedStr, totalCap, availSlots) {
            currentCafeId = id;
            document.getElementById('modalCafeName').innerText = name;
            document.getElementById('modalAvailableSlots').innerText = availSlots;
            
            const wrapper = document.getElementById('modalSeatsWrapper');
            wrapper.innerHTML = ''; 

            let layout = []; let locked = [];
            try { if(layoutStr) layout = JSON.parse(layoutStr); } catch(e){}
            try { if(lockedStr) locked = JSON.parse(lockedStr); } catch(e){}

            if (layout && layout.length > 0) {
                layout.forEach(s => {
                    const isLocked = locked.includes(s.label);
                    createKasirSeat(s.label, s.x, s.y, isLocked);
                });
            } else {
                wrapper.classList.add('flex', 'items-center', 'justify-center');
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-5 md:grid-cols-8 gap-3 p-10';
                for(let i=1; i<=totalCap; i++){
                    let row = String.fromCharCode(65 + Math.floor((i-1)/8));
                    let col = ((i-1)%8) + 1;
                    let label = row+col;
                    const isLocked = locked.includes(label);
                    
                    const btn = document.createElement('div');
                    btn.className = `seat-kasir-item w-10 h-10 text-[10px] border-2 ${isLocked ? 'bg-red-900 border-red-500/50 text-red-300' : 'bg-[#3D3535] border-gray-500 text-gray-400 hover:border-[#E5B887] hover:text-white'}`;
                    btn.innerText = label;
                    btn.onclick = () => toggleSeatStatus(btn, label);
                    grid.appendChild(btn);
                }
                wrapper.appendChild(grid);
            }
            document.getElementById('kasirModal').classList.remove('hidden');
        }

        function createKasirSeat(label, x, y, isLocked) {
            const wrapper = document.getElementById('modalSeatsWrapper');
            wrapper.classList.remove('flex', 'items-center', 'justify-center');
            
            const btn = document.createElement('div');
            btn.className = `seat-kasir-item absolute w-[42px] h-[42px] text-[11px] border-2 ${isLocked ? 'bg-red-900 border-red-500/50 text-red-300' : 'bg-[#3D3535] border-gray-500 text-gray-400 hover:border-[#E5B887] hover:text-white'}`;
            btn.style.left = x + 'px'; btn.style.top = y + 'px';
            btn.innerText = label;
            btn.onclick = () => toggleSeatStatus(btn, label);
            wrapper.appendChild(btn);
        }

        function closeKasirModal() {
            document.getElementById('kasirModal').classList.add('hidden');
            window.location.reload(); 
        }

        async function toggleSeatStatus(btnElement, label) {
            btnElement.style.opacity = '0.5';
            
            try {
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('seat_label', label);

                const res = await fetch(`/merchant/cafe/${currentCafeId}/toggle-seat`, { method: 'POST', body: formData });
                const data = await res.json();
                
                if(data.success) {
                    const isNowLocked = data.locked_seats.includes(label);
                    if(btnElement.style.left) {
                        btnElement.className = `seat-kasir-item absolute w-[42px] h-[42px] text-[11px] border-2 ${isNowLocked ? 'bg-red-900 border-red-500/50 text-red-300' : 'bg-[#3D3535] border-gray-500 text-gray-400 hover:border-[#E5B887] hover:text-white'}`;
                    } else {
                        btnElement.className = `seat-kasir-item w-10 h-10 text-[10px] border-2 ${isNowLocked ? 'bg-red-900 border-red-500/50 text-red-300' : 'bg-[#3D3535] border-gray-500 text-gray-400 hover:border-[#E5B887] hover:text-white'}`;
                    }
                    document.getElementById('modalAvailableSlots').innerText = data.available_slots;
                } else {
                    alert('Gagal: ' + (data.error || 'Kapasitas sudah habis!'));
                }
            } catch (e) { alert('Gagal menghubungi server.'); } 
            finally { btnElement.style.opacity = '1'; }
        }
    </script>
</body>
</html>