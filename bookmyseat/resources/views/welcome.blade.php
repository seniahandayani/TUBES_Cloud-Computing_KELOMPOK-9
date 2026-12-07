<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookMySeat - Find Your Favorite Coffee Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold tracking-tight text-white">BookMySeat</a>
            
            <div class="flex items-center space-x-6">
                @auth
                <a href="/reservations" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-calendar-alt text-xl mr-2"></i>
                    <span class="font-medium">MyReservation</span>
                </a>
                @endauth

                @guest
                <a href="/login" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-user-circle text-xl mr-2"></i>
                    <span class="font-medium">Login</span>
                </a>
                @endguest

                @auth
                <a href="/profile" class="flex items-center text-gray-300 hover:text-white transition">
                    <i class="far fa-user-circle text-xl mr-2"></i>
                    <span class="font-medium">{{ strtok(Auth::user()->name, " ") }}</span>
                </a>
                
                <form method="POST" action="/logout" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition text-sm font-medium ml-4">
                        Logout
                    </button>
                </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 md:px-8 py-12 flex-grow w-full">
        <div class="mb-12 text-center md:text-left">
            <h1 class="text-5xl font-extrabold mb-4 tracking-tight">Temukan Tempat Favoritmu</h1>
            <p class="text-xl text-gray-400 mb-8">Reservasi tempat duduk di coffee shop terbaik dengan mudah.</p>
            <form action="/" method="GET" class="relative max-w-2xl mx-auto md:mx-0">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500">
                    <i class="fas fa-search"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="w-full bg-[#2A2626] border border-gray-700/50 focus:border-[#E5B887] focus:ring-1 focus:ring-[#E5B887] rounded-xl py-4 pl-12 pr-4 text-lg focus:outline-none transition shadow-lg text-white" placeholder="Cari nama coffee shop atau lokasi...">
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($coffeeShops as $shop)
                <a href="/detail/{{ $shop->id }}" class="flex flex-col bg-[#2A2626] border border-gray-700/50 rounded-3xl overflow-hidden hover:shadow-[0_10px_30px_rgba(0,0,0,0.5)] hover:-translate-y-2 transition duration-300 group">
                    <div class="h-56 bg-gray-800 shrink-0 overflow-hidden relative">
                        <img src="{{ asset('storage/' . $shop->image) }}" alt="{{ $shop->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#2A2626] to-transparent opacity-80"></div>
                        <div class="absolute bottom-4 left-4 flex space-x-2">
                            <span class="bg-[#E5B887] text-[#1e1e1e] text-xs px-3 py-1.5 rounded-lg font-bold shadow-md">
                                <i class="fas fa-star mr-1"></i> {{ $shop->reviews_avg_rating ? number_format($shop->reviews_avg_rating, 1) : 'Baru' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-6 flex flex-col flex-grow relative -mt-4 bg-[#2A2626] rounded-t-3xl">
                        <h3 class="text-2xl font-bold mb-2 tracking-wide group-hover:text-[#E5B887] transition">{{ $shop->name }}</h3>
                        <p class="text-gray-400 mb-4 text-sm font-medium"><i class="fas fa-map-marker-alt mr-2 text-gray-500"></i> {{ $shop->location }}</p>
                        
                        <div class="mb-4">
                            <span class="inline-block bg-[#3D3535] border border-gray-600 text-gray-300 text-xs px-3 py-1.5 rounded-lg font-medium">
                                <i class="fas fa-chair mr-1.5 text-[#E5B887]"></i> {{ $shop->available_slots }} slot tersedia
                            </span>
                        </div>
                        
                        <p class="text-gray-500 text-sm line-clamp-2 mt-auto font-medium">{{ $shop->description }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-16 text-center text-gray-500 bg-[#2A2626] rounded-3xl border border-gray-700/50">
                    <i class="fas fa-search-minus text-5xl mb-4 opacity-50"></i>
                    <h3 class="text-2xl font-bold mb-2 text-gray-400">Tidak ada hasil ditemukan</h3>
                    <p>Coba gunakan kata kunci pencarian yang lain.</p>
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>