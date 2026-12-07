<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        /* Animasi Pop-up Ulasan */
        .modal-enter { animation: fadeIn 0.2s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626]">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold tracking-tight text-white">BookMySeat</a>
            <div class="flex items-center space-x-6">
                <a href="/reservations" class="flex items-center text-[#E5B887] font-medium transition">
                    <i class="fas fa-calendar-check text-xl mr-2"></i> MyReservation
                </a>
                <a href="/profile" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-user-circle text-xl mr-2"></i> <span class="font-medium">{{ strtok(Auth::user()->name, " ") }}</span>
                </a>
                <form method="POST" action="/logout" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition text-sm font-medium ml-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 md:px-8 py-10 w-full flex-grow relative">
        
        <div class="mb-10">
            <h1 class="text-4xl font-extrabold mb-2">Reservasi Saya</h1>
            <p class="text-gray-400">Kelola jadwal kunjungan, pembayaran, dan ulasan Anda di sini.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-8 flex items-center">
                <i class="fas fa-check-circle text-xl mr-3"></i> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-8">
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <h2 class="text-2xl font-bold mb-6 text-[#E5B887] border-b border-gray-700 pb-2">Mendatang</h2>
        <div class="space-y-6 mb-12">
            @forelse($upcomingBookings as $booking)
                <div class="flex flex-col md:flex-row bg-[#2A2626] border {{ $booking->payment_status == 'unpaid' ? 'border-red-500/50' : 'border-gray-700/50' }} rounded-2xl overflow-hidden shadow-lg transition relative">
                    
                    <div class="w-full md:w-64 h-48 md:h-auto shrink-0 relative">
                        <img src="{{ asset('storage/' . $booking->seat->image) }}" class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3 {{ $booking->payment_status == 'unpaid' ? 'bg-red-500' : 'bg-green-500' }} text-white text-xs font-bold px-3 py-1 rounded-full shadow">
                            {{ strtoupper($booking->payment_status) }}
                        </div>
                    </div>
                    
                    <div class="p-6 flex flex-col justify-between flex-grow">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-2xl font-bold text-white">{{ $booking->seat->name }}</h3>
                                <span class="bg-[#1F1C1C] border border-gray-600 text-gray-300 text-xs px-2 py-1 rounded font-mono">Kode: {{ $booking->booking_code }}</span>
                            </div>
                            <p class="text-gray-400 mb-4 text-sm"><i class="fas fa-map-marker-alt mr-2 text-gray-500"></i> {{ $booking->seat->location }}</p>
                            
                            <div class="flex space-x-4 mb-4">
                                <span class="text-sm text-gray-300"><i class="far fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($booking->reservation_date)->format('d M Y') }}</span>
                                <span class="text-sm text-gray-300"><i class="far fa-clock mr-1"></i> {{ date('H:i', strtotime($booking->reservation_time)) }} WIB</span>
                                <span class="text-sm text-gray-300"><i class="fas fa-users mr-1"></i> {{ $booking->guests }} Tamu</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center mt-2 border-t border-gray-700/50 pt-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Total Tagihan</p>
                                <p class="font-bold text-[#E5B887] text-xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            </div>

                            <div class="flex items-center space-x-3">
                                @if($booking->payment_status == 'unpaid')
                                    <button onclick="payMidtrans('{{ $booking->snap_token }}', '{{ $booking->id }}')" class="bg-[#E5B887] text-[#1e1e1e] font-bold px-6 py-2 rounded-xl shadow hover:bg-[#d4a06d] transition flex items-center">
                                        <i class="fas fa-wallet mr-2"></i> Bayar
                                    </button>
                                @else
                                    <span class="text-green-400 font-bold bg-green-900/20 px-4 py-2 rounded-xl border border-green-500/30 flex items-center">
                                        <i class="fas fa-check-circle mr-2"></i> Lunas
                                    </span>
                                    <span class="text-sm text-gray-400 ml-2">Menunggu kedatangan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-[#2A2626] border border-dashed border-gray-700/50 rounded-2xl">
                    <i class="far fa-calendar-times text-5xl text-gray-600 mb-4"></i>
                    <p class="text-gray-400 font-medium">Belum ada reservasi aktif yang akan datang.</p>
                </div>
            @endforelse
        </div>

        <h2 class="text-2xl font-bold mb-6 text-gray-400 border-b border-gray-700 pb-2">Riwayat Kunjungan</h2>
        <div class="space-y-4">
            @forelse($pastBookings as $booking)
                <div class="flex flex-col md:flex-row items-center justify-between p-4 bg-[#2A2626] rounded-xl border border-gray-700/50 opacity-80 hover:opacity-100 transition">
                    
                    <div class="flex items-center w-full md:w-auto mb-4 md:mb-0">
                        <img src="{{ asset('storage/' . $booking->seat->image) }}" class="w-16 h-16 rounded-lg object-cover mr-4 grayscale opacity-80">
                        <div>
                            <h4 class="font-bold text-lg text-gray-200">{{ $booking->seat->name }}</h4>
                            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($booking->reservation_date)->format('d M Y') }} • {{ date('H:i', strtotime($booking->reservation_time)) }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center w-full md:w-auto justify-between md:justify-end space-x-4">
                        <span class="text-sm px-3 py-1 bg-gray-800 text-gray-400 rounded-full border border-gray-600/50 capitalize">{{ $booking->status }}</span>
                        
                        @if(!$booking->is_reviewed)
                            <button onclick="openReviewModal('{{ $booking->id }}', '{{ $booking->seat->name }}')" class="text-[#E5B887] text-sm hover:underline font-medium flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-800 transition">
                                <i class="fas fa-star mr-1.5"></i> Beri Ulasan
                            </button>
                        @else
                            <span class="text-green-500 text-sm font-medium flex items-center px-3 py-1.5 bg-green-900/20 rounded-lg border border-green-500/20">
                                <i class="fas fa-check-double mr-1.5"></i> Selesai Diulas
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500 italic">Belum ada riwayat kunjungan.</p>
            @endforelse
        </div>

    </main>

    <div id="reviewModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm">
        <div class="bg-[#2A2626] border border-gray-700 w-full max-w-lg rounded-3xl p-8 shadow-2xl modal-enter relative mx-4">
            
            <button onclick="closeReviewModal()" class="absolute top-6 right-6 text-gray-400 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </button>

            <h2 class="text-2xl font-bold text-white mb-2">Beri Ulasan</h2>
            <p class="text-gray-400 text-sm mb-6">Bagaimana pengalamanmu di <span id="modalCafeName" class="font-bold text-[#E5B887]">Cafe</span>?</p>

            <form id="reviewForm" method="POST" action="">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-gray-300 font-medium mb-3">Rating Anda</label>
                    <div class="flex space-x-2 text-3xl text-gray-600" id="starContainer">
                        <input type="radio" name="rating" id="rate-1" value="1" class="hidden" required>
                        <label for="rate-1" class="cursor-pointer hover:text-yellow-400 transition"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="rate-2" value="2" class="hidden">
                        <label for="rate-2" class="cursor-pointer hover:text-yellow-400 transition"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="rate-3" value="3" class="hidden">
                        <label for="rate-3" class="cursor-pointer hover:text-yellow-400 transition"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="rate-4" value="4" class="hidden">
                        <label for="rate-4" class="cursor-pointer hover:text-yellow-400 transition"><i class="fas fa-star"></i></label>
                        
                        <input type="radio" name="rating" id="rate-5" value="5" class="hidden">
                        <label for="rate-5" class="cursor-pointer hover:text-yellow-400 transition"><i class="fas fa-star"></i></label>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-gray-300 font-medium mb-2">Komentar & Pengalaman</label>
                    <textarea name="comment" rows="4" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887] resize-none" placeholder="Ceritakan pengalaman jujur Anda..."></textarea>
                </div>

                <button type="submit" class="w-full bg-[#E5B887] text-[#1e1e1e] font-bold py-3.5 rounded-xl hover:bg-[#d4a06d] transition shadow-md">
                    Kirim Ulasan
                </button>
            </form>
        </div>
    </div>

    <script type="text/javascript">
        function payMidtrans(snapToken, bookingId) {
            window.snap.pay(snapToken, {
                onSuccess: function(result){
                    window.location.href = '/payment/success/' + bookingId;
                },
                onPending: function(result){
                    alert("Pembayaran Anda sedang diproses!");
                },
                onError: function(result){
                    alert("Terjadi kesalahan, pembayaran gagal!");
                },
                onClose: function(){
                }
            });
        }

        const modal = document.getElementById('reviewModal');
        const modalForm = document.getElementById('reviewForm');
        const modalCafeName = document.getElementById('modalCafeName');
        const stars = document.querySelectorAll('#starContainer label');

        function openReviewModal(bookingId, cafeName) {
            modalCafeName.innerText = cafeName;
            modalForm.action = '/review/' + bookingId; 
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeReviewModal() {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                stars.forEach(s => s.classList.remove('text-yellow-400'));
                
                for (let i = 0; i <= index; i++) {
                    stars[i].classList.add('text-yellow-400');
                }
            });
        });
    </script>
</body>
</html>