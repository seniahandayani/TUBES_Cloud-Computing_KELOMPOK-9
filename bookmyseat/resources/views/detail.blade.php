<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .tab-content { display: none; animation: fadeIn 0.3s ease-in-out; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #1F1C1C; rounded: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E5B887; border-radius: 10px; }

        .seat-map-container {
            position: relative;
            width: 100%;
            height: 500px;
            background-color: #1F1C1C;
            background-image: radial-gradient(#3D3535 1px, transparent 1px);
            background-size: 20px 20px;
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid #4b5563;
        }

        .seat-item {
            position: absolute;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 11px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
            border: 2px solid transparent;
        }

        .seat-available { background-color: #3D3535; color: #9ca3af; border-color: #6b7280; }
        .seat-available:hover { border-color: #E5B887; color: white; transform: scale(1.05); }
        
        .seat-selected { background-color: #E5B887 !important; color: #1e1e1e !important; border-color: #a2825f !important; box-shadow: 0 0 15px rgba(229, 184, 135, 0.4); z-index: 5; }
        
        .seat-booked { background-color: #7f1d1d !important; color: #ef4444 !important; border-color: #ef4444 !important; opacity: 0.4; cursor: not-allowed; pointer-events: none; }

        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="time"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
    </style>
</head>
<body class="bg-[#2A2626] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold tracking-tight text-white">BookMySeat</a>
            <div class="flex items-center space-x-6">
                <a href="/reservations" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-calendar-alt text-xl mr-2"></i> <span class="font-medium">MyReservation</span>
                </a>
                <a href="/profile" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-user-circle text-xl mr-2"></i> <span class="font-medium">{{ strtok(Auth::user()->name, " ") }}</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 md:px-8 py-8 w-full flex-grow">
        
        <a href="/" class="inline-flex items-center text-gray-200 hover:text-white mb-8 font-medium text-lg transition">
            <i class="fas fa-arrow-left mr-3"></i> Back
        </a>

        <div class="flex flex-col md:flex-row gap-10 mb-12">
            <div class="w-full md:w-[450px] shrink-0">
                <img src="{{ asset('storage/' . $seat->image) }}" alt="{{ $seat->name }}" class="w-full h-[450px] object-cover rounded-3xl shadow-2xl">
            </div>

            <div class="flex flex-col justify-center w-full">
                <h1 class="text-4xl md:text-5xl font-bold mb-3 tracking-wide">{{ $seat->name }}</h1>
                <p class="text-gray-200 text-lg mb-4 flex items-center">
                    <i class="far fa-map mr-2 text-[#E5B887]"></i> {{ $seat->location }}
                </p>

                <div class="flex items-center space-x-4 mb-8">
                    <div class="flex items-center text-yellow-400 font-bold text-xl">
                        <i class="fas fa-star mr-2"></i> 
                        {{ $seat->reviews_avg_rating ? number_format($seat->reviews_avg_rating, 1) : '0.0' }}
                    </div>
                    <span class="text-sm text-gray-400">({{ $seat->reviews->count() }} Ulasan)</span>
                    <span class="bg-[#6b4c4c]/80 text-[#e6caca] text-sm px-3 py-1 rounded-md font-medium border border-[#E5B887]/30">
                        Total Kapasitas: {{ $seat->total_capacity }} Kursi
                    </span>
                </div>

                <h3 class="text-xl font-bold mb-2 border-b border-gray-700/50 pb-2 w-fit">Description</h3>
                <p class="text-gray-300 leading-relaxed mb-8 text-lg pr-4 italic">
                    {{ $seat->description }}
                </p>

                <div class="space-y-4 text-gray-200 text-lg bg-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50">
                    <p class="flex items-center">
                        <i class="far fa-clock w-6 text-center mr-3 text-[#E5B887]"></i> 
                        {{ date('H:i', strtotime($seat->open_time)) }} – {{ date('H:i', strtotime($seat->close_time)) }} WIB
                    </p>
                    <p class="flex items-center">
                        <i class="fas fa-money-bill-wave w-6 text-center mr-3 text-green-400"></i> 
                        @if($seat->menus->count() > 0)
                            Rp {{ number_format($seat->menus->min('price'), 0, ',', '.') }} – Rp {{ number_format($seat->menus->max('price'), 0, ',', '.') }}
                        @else
                            Belum ada daftar menu
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="flex bg-[#1F1C1C] w-fit p-1.5 rounded-full mb-6 border border-gray-700/50 overflow-x-auto">
            <button type="button" onclick="openTab('tab-reservasi', this)" class="tab-btn active px-8 py-2.5 rounded-full bg-[#3D3535] text-white font-semibold shadow-sm transition-all duration-300">Reservasi</button>
            <button type="button" onclick="openTab('tab-menu', this)" class="tab-btn px-8 py-2.5 rounded-full text-gray-400 font-semibold hover:text-white transition-all duration-300">Daftar Menu <span id="menu-badge" class="hidden ml-2 bg-[#E5B887] text-[#1e1e1e] text-xs px-2 py-0.5 rounded-full">0</span></button>
            <button type="button" onclick="openTab('tab-ulasan', this)" class="tab-btn px-8 py-2.5 rounded-full text-gray-400 font-semibold hover:text-white transition-all duration-300">Ulasan</button>
        </div>

        <div class="bg-[#3D3535] rounded-[24px] p-8 md:p-10 shadow-[0_15px_40px_rgba(0,0,0,0.3)] border border-gray-700/50 mb-12">
            
            @if($errors->any())
                <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-6">
                    <ul class="list-disc list-inside text-sm font-medium">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="/book/{{ $seat->id }}" method="POST" id="booking-form">
                @csrf

                <div id="tab-reservasi" class="tab-content active">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-white">Pilih Tempat Duduk</h2>
                            <p id="capacity-info-text" class="text-gray-300 font-medium">Silakan pilih menu pesanan terlebih dahulu.</p>
                        </div>
                        <div class="flex items-center bg-[#2A2626] px-4 py-2 rounded-xl border border-gray-600">
                            <span class="text-sm font-bold text-[#E5B887]" id="seat-counter">0 / 0 Kursi Terpilih</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tanggal Kedatangan</label>
                            <input type="date" id="tanggal" name="tanggal" min="{{ date('Y-m-d') }}" value="{{ old('tanggal', date('Y-m-d')) }}" required class="w-full bg-[#2A2626] border border-gray-600 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-[#E5B887]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Jam Datang</label>
                            <input type="time" id="waktu" name="waktu" min="{{ date('H:i', strtotime($seat->open_time)) }}" max="{{ date('H:i', strtotime($seat->close_time)) }}" value="{{ old('waktu') }}" required class="w-full bg-[#2A2626] border border-gray-600 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-[#E5B887]">
                        </div>
                    </div>

                    <div class="mb-10">
                        <div class="flex flex-wrap justify-center gap-6 mb-6 text-xs text-gray-300">
                            <div class="flex items-center"><div class="w-4 h-4 bg-[#3D3535] rounded mr-2 border border-gray-500"></div> Tersedia</div>
                            <div class="flex items-center"><div class="w-4 h-4 bg-[#E5B887] rounded mr-2"></div> Pilihanmu</div>
                            <div class="flex items-center"><div class="w-4 h-4 bg-red-900 rounded mr-2 border border-red-500/50 opacity-50"></div> Terisi</div>
                        </div>

                        <div class="seat-map-container" id="pan-zoom-area">
                            <div class="w-full h-8 bg-[#3D3535] flex items-center justify-center border-b border-gray-700">
                                <span class="text-[10px] font-bold text-gray-500 tracking-[0.3em] uppercase">Area Meja Kasir / Bar</span>
                            </div>
                            
                            <div id="seats-wrapper" class="relative w-full h-full">
                                @php 
                                    $layout = json_decode($seat->layout_map, true); 
                                    $maxAvailable = $seat->total_capacity;
                                @endphp

                                @if($layout && count($layout) > 0)
                                    {{-- RENDER BERDASARKAN KOORDINAT JSON --}}
                                    @foreach($layout as $s)
                                        <div class="seat-item seat-available" 
                                             data-seat="{{ $s['label'] }}" 
                                             style="left: {{ $s['x'] }}px; top: {{ $s['y'] }}px;">
                                            {{ $s['label'] }}
                                        </div>
                                    @endforeach
                                @else
                                    {{-- FALLBACK: RENDER GRID OTOMATIS JIKA BELUM ADA DENAH --}}
                                    <div class="absolute inset-0 flex items-center justify-center p-10">
                                        <div class="grid grid-cols-5 md:grid-cols-8 gap-3">
                                            @for($i = 1; $i <= $maxAvailable; $i++)
                                                @php
                                                    $row = chr(65 + floor(($i-1) / 8));
                                                    $col = (($i-1) % 8) + 1;
                                                    $label = $row . $col;
                                                @endphp
                                                <div class="seat-item seat-available relative !static" data-seat="{{ $label }}">
                                                    {{ $label }}
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <p class="text-center text-[11px] text-gray-500 mt-4 italic"><i class="fas fa-mouse-pointer mr-1"></i> Klik pada kotak kursi untuk memilih tempat duduk Anda.</p>
                    </div>

                    <input type="hidden" name="jumlah_tamu" id="jumlah_tamu_input" value="0">
                    <input type="hidden" name="selected_seats" id="selected_seats_input" value="">
                    
                    <button type="submit" id="submit-btn" class="w-full bg-[#E5B887] hover:bg-[#d4a06d] disabled:opacity-50 disabled:cursor-not-allowed text-[#1e1e1e] font-bold py-4 rounded-xl transition duration-300 shadow-md text-lg flex justify-center items-center" disabled>
                        <i class="fas fa-lock mr-2"></i> Pilih Menu Dahulu
                    </button>
                </div>

                <div id="tab-menu" class="tab-content">
                    <div class="flex justify-between items-end mb-6 border-b border-gray-700/50 pb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-white mb-1">Pilih Menu Pre-Order</h2>
                            <p class="text-gray-400 text-sm">Setiap porsi makanan memberikan hak kursi lebih banyak.</p>
                        </div>
                        <div class="text-right">
                            <span class="text-sm text-gray-400">Total Tagihan:</span>
                            <div class="text-xl font-bold text-[#E5B887]" id="total-price-text">Rp 0</div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[500px] overflow-y-auto custom-scrollbar pr-2">
                        @forelse($seat->menus as $menu)
                            <div class="flex items-center p-4 bg-[#2A2626] rounded-xl border border-gray-600/50 hover:border-[#E5B887] transition">
                                <img src="{{ asset('storage/' . $menu->image) }}" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($menu->name) }}&background=E5B887&color=1e1e1e'" alt="{{ $menu->name }}" class="w-16 h-16 object-cover rounded-lg mr-4 border border-gray-700">
                                <div class="flex-grow">
                                    <h4 class="font-bold text-white text-sm">{{ $menu->name }}</h4>
                                    <p class="text-gray-400 font-medium text-sm mt-1">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="flex items-center bg-[#1F1C1C] border border-gray-600 rounded-lg overflow-hidden ml-2">
                                    <button type="button" class="btn-minus px-3 py-2 text-gray-400 hover:text-white hover:bg-gray-700 transition"><i class="fas fa-minus text-xs"></i></button>
                                    <input type="number" name="menus[{{ $menu->id }}]" value="0" min="0" data-price="{{ $menu->price }}" class="menu-qty w-10 text-center bg-transparent text-white font-bold text-sm border-0">
                                    <button type="button" class="btn-plus px-3 py-2 text-[#E5B887] hover:text-white hover:bg-gray-700 transition"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-gray-500 py-10 w-full">Belum ada menu.</p>
                        @endforelse
                    </div>
                </div>
            </form>

            <div id="tab-ulasan" class="tab-content">
                <h2 class="text-2xl font-bold mb-6 text-white border-b border-gray-700/50 pb-4">Ulasan Pelanggan</h2>
                <div class="space-y-4 max-h-[500px] overflow-y-auto custom-scrollbar">
                    @forelse($seat->reviews as $review)
                        <div class="bg-[#2A2626] p-6 rounded-2xl border border-gray-600/50">
                            <div class="flex items-center mb-3">
                                <div class="w-10 h-10 bg-[#E5B887] rounded-full flex items-center justify-center text-[#1e1e1e] font-bold mr-4">{{ substr($review->user->name, 0, 1) }}</div>
                                <div><p class="font-bold text-white text-sm">{{ $review->user->name }}</p><div class="text-yellow-400 text-xs">@for($i=1;$i<=5;$i++)<i class="{{ $i <= $review->rating ? 'fas' : 'far' }} fa-star"></i>@endfor</div></div>
                                <span class="ml-auto text-[10px] text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-300 text-sm italic">"{{ $review->comment }}"</p>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-10">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
        function openTab(tabId, element) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-[#3D3535]', 'text-white', 'shadow-sm');
                btn.classList.add('text-gray-400', 'bg-transparent');
            });
            document.getElementById(tabId).classList.add('active');
            element.classList.remove('text-gray-400', 'bg-transparent');
            element.classList.add('bg-[#3D3535]', 'text-white', 'shadow-sm');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const qtyInputs = document.querySelectorAll('.menu-qty');
            const capacityInfoText = document.getElementById('capacity-info-text');
            const submitBtn = document.getElementById('submit-btn');
            const totalPriceText = document.getElementById('total-price-text');
            const menuBadge = document.getElementById('menu-badge');
            const seatCounter = document.getElementById('seat-counter');
            const inputJumlahTamu = document.getElementById('jumlah_tamu_input');
            const inputSelectedSeats = document.getElementById('selected_seats_input');
            
            const tanggalInput = document.getElementById('tanggal');
            const waktuInput = document.getElementById('waktu');
            
            let calculatedMaxGuests = 0;
            let selectedSeatsArray = [];

            function updateScaling() {
                let totalPorsi = 0, totalPrice = 0;
                qtyInputs.forEach(input => {
                    let qty = parseInt(input.value) || 0;
                    if(qty > 0) { totalPorsi += qty; totalPrice += qty * parseInt(input.getAttribute('data-price')); }
                });

                totalPriceText.innerText = 'Rp ' + totalPrice.toLocaleString('id-ID');
                menuBadge.innerText = totalPorsi;
                totalPorsi > 0 ? menuBadge.classList.remove('hidden') : menuBadge.classList.add('hidden');

                calculatedMaxGuests = totalPorsi > 0 ? (totalPorsi * 2) + 1 : 0;

                if (totalPorsi === 0) {
                    capacityInfoText.innerHTML = `<span class="text-red-400 font-bold"><i class="fas fa-exclamation-triangle"></i> Pilih menu minimal 1 porsi.</span>`;
                } else {
                    capacityInfoText.innerHTML = `Hak Kapasitas Anda: <span class="text-[#E5B887] font-bold">${calculatedMaxGuests} Kursi</span>`;
                }

                if(selectedSeatsArray.length > calculatedMaxGuests) {
                    selectedSeatsArray = [];
                    document.querySelectorAll('.seat-item').forEach(s => s.classList.remove('seat-selected'));
                    alert('Pesanan dikurangi, silakan pilih ulang kursi.');
                }
                validateSubmit();
            }

            document.querySelectorAll('.seat-item').forEach(seat => {
                seat.addEventListener('click', function() {
                    if(this.classList.contains('seat-booked')) return;
                    if(calculatedMaxGuests === 0) {
                        alert('Pilih menu pre-order terlebih dahulu!');
                        openTab('tab-menu', document.querySelectorAll('.tab-btn')[1]);
                        return;
                    }

                    const label = this.getAttribute('data-seat');
                    if(this.classList.contains('seat-selected')) {
                        this.classList.remove('seat-selected');
                        selectedSeatsArray = selectedSeatsArray.filter(s => s !== label);
                    } else {
                        if(selectedSeatsArray.length >= calculatedMaxGuests) {
                            alert(`Batas maksimal Anda adalah ${calculatedMaxGuests} kursi.`);
                            return;
                        }
                        this.classList.add('seat-selected');
                        selectedSeatsArray.push(label);
                    }
                    validateSubmit();
                });
            });

            async function fetchBookedSeats() {
                const date = tanggalInput.value, time = waktuInput.value;
                if(!date || !time) return;

                try {
                    const res = await fetch(`/api/check-seats?seat_id={{ $seat->id }}&date=${date}&time=${time}`);
                    const data = await res.json();
                    const booked = data.booked_seats || [];

                    document.querySelectorAll('.seat-item').forEach(btn => {
                        const label = btn.getAttribute('data-seat');
                        btn.classList.remove('seat-booked');
                        if (booked.includes(label)) {
                            btn.classList.add('seat-booked');
                            btn.classList.remove('seat-selected');
                            selectedSeatsArray = selectedSeatsArray.filter(s => s !== label);
                        }
                    });
                    validateSubmit();
                } catch (e) { console.log('API offline'); }
            }

            function validateSubmit() {
                seatCounter.innerText = `${selectedSeatsArray.length} / ${calculatedMaxGuests} Kursi Terpilih`;
                inputJumlahTamu.value = selectedSeatsArray.length;
                inputSelectedSeats.value = selectedSeatsArray.join(',');

                if (calculatedMaxGuests > 0 && selectedSeatsArray.length > 0) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `<i class="fas fa-check-circle mr-2"></i> Booking ${selectedSeatsArray.length} Kursi`;
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = calculatedMaxGuests === 0 ? '<i class="fas fa-lock mr-2"></i> Pilih Menu Dahulu' : '<i class="fas fa-chair mr-2"></i> Klik Kursi di Denah';
                }
            }

            document.querySelectorAll('.btn-plus').forEach(b => b.addEventListener('click', function() { this.previousElementSibling.value++; updateScaling(); }));
            document.querySelectorAll('.btn-minus').forEach(b => b.addEventListener('click', function() { if(this.nextElementSibling.value > 0) { this.nextElementSibling.value--; updateScaling(); } }));
            qtyInputs.forEach(i => i.addEventListener('input', updateScaling));
            tanggalInput.addEventListener('change', fetchBookedSeats);
            waktuInput.addEventListener('change', fetchBookedSeats);

            updateScaling();
            fetchBookedSeats();
        });
    </script>
</body>
</html>