<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626]">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4 md:px-8">
            <a href="/" class="text-3xl font-extrabold tracking-tight text-white">BookMySeat</a>
            <div class="flex items-center space-x-6">
                <a href="/reservations" class="flex items-center text-gray-300 hover:text-white transition font-medium">
                    <i class="far fa-calendar-alt text-xl mr-2"></i> MyReservation
                </a>
                <a href="/profile" class="flex items-center text-white transition font-medium">
                    <i class="fas fa-user-circle text-xl mr-2 text-[#E5B887]"></i>
                    {{ strtok(Auth::user()->name, " ") }}
                </a>
                <form method="POST" action="/logout" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition text-sm font-medium ml-4">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 md:px-8 py-12 flex-grow w-full">
        <a href="/" class="inline-flex items-center text-gray-400 hover:text-white mb-6 font-medium transition text-lg">
            <i class="fas fa-arrow-left mr-3"></i> Kembali ke Beranda
        </a>

        @if(session('success'))
            <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-xl mb-6 flex items-center">
                <i class="fas fa-check-circle text-xl mr-3"></i> {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-1 space-y-8">
                <div class="bg-[#2A2626] rounded-3xl p-8 shadow-xl border border-gray-700/50 flex flex-col items-center text-center">
                    
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="w-32 h-32 bg-[#E5B887] text-[#3D3535] rounded-full object-cover shadow-lg mb-6 border-4 border-[#3D3535]">
                    @else
                        <div class="w-32 h-32 bg-[#E5B887] text-[#3D3535] rounded-full flex items-center justify-center text-5xl font-extrabold shadow-lg mb-6 border-4 border-[#3D3535]">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    @endif

                    <h1 class="text-3xl font-extrabold text-white mb-2 tracking-tight">{{ Auth::user()->name }}</h1>
                    <p class="text-gray-400 text-lg mb-2 font-medium">Pengguna</p>
                    <p class="text-gray-500 text-sm font-medium">Bergabung sejak {{ Auth::user()->created_at->format('F Y') }}</p>
                    
                    <a href="/profile/edit" class="w-full text-center inline-block bg-[#413535] hover:bg-[#524444] text-white px-6 py-3.5 rounded-xl font-semibold transition shadow-md text-base mt-8">
                        <i class="fas fa-user-edit mr-2"></i> Edit Profil
                    </a>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-10">
                <div class="bg-[#2A2626] rounded-3xl p-10 shadow-xl border border-gray-700/50">
                    <h2 class="text-2xl font-bold mb-8 tracking-wide text-white flex items-center border-b border-gray-700/50 pb-4">
                        <i class="fas fa-user mr-3 text-lg text-[#E5B887]"></i> Informasi Akun
                    </h2>
                    
                    <div class="space-y-6">
                        <div class="bg-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50">
                            <p class="text-sm text-gray-400 font-medium mb-1">Nama Lengkap</p>
                            <p class="text-xl text-white font-semibold">{{ Auth::user()->name }}</p>
                        </div>
                        <div class="bg-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50">
                            <p class="text-sm text-gray-400 font-medium mb-1">Alamat Email</p>
                            <p class="text-xl text-white font-semibold">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>