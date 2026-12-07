<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - BookMySeat</title>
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
                <a href="/profile" class="flex items-center text-white transition font-medium">
                    <i class="fas fa-user-circle text-xl mr-2 text-[#E5B887]"></i>
                    {{ strtok(Auth::user()->name, " ") }}
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 md:px-8 py-12 flex-grow w-full">
        <a href="/profile" class="inline-flex items-center text-gray-400 hover:text-white mb-6 font-medium transition text-lg">
            <i class="fas fa-arrow-left mr-3"></i> Batal & Kembali
        </a>

        @if($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-6">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#2A2626] rounded-3xl p-10 shadow-xl border border-gray-700/50">
            <h2 class="text-2xl font-bold mb-8 tracking-wide text-white flex items-center border-b border-gray-700/50 pb-4">
                <i class="fas fa-user-edit mr-3 text-lg text-[#E5B887]"></i> Edit Profil
            </h2>

            <form action="/profile/edit" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="flex flex-col sm:flex-row items-center gap-8 mb-10 bg-[#1F1C1C] p-6 rounded-2xl border border-gray-700/50">
                    <div class="relative group cursor-pointer" id="avatar-container">
                        @if(Auth::user()->avatar)
                            <img id="avatar-preview" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="w-24 h-24 bg-[#E5B887] text-[#3D3535] rounded-full object-cover shadow-lg border-4 border-[#3D3535]">
                        @else
                            <div id="avatar-placeholder" class="w-24 h-24 bg-[#E5B887] text-[#3D3535] rounded-full flex items-center justify-center text-4xl font-extrabold shadow-lg border-4 border-[#3D3535]">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <img id="avatar-preview" src="" class="hidden w-24 h-24 rounded-full object-cover shadow-lg border-4 border-[#3D3535]">
                        @endif
                        
                        <div class="absolute inset-0 bg-black/60 rounded-full flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 border-4 border-transparent">
                            <i class="fas fa-camera text-xl text-white"></i>
                        </div>
                    </div>

                    <div class="text-center sm:text-left">
                        <h3 class="text-lg font-bold text-white mb-2">Foto Profil</h3>
                        <p class="text-gray-400 text-sm mb-4">Format disarankan: .jpg atau .png (Maks 2MB)</p>
                        <input type="file" id="avatar-input" name="avatar" accept="image/*" class="hidden">
                        <button type="button" id="btn-ubah-foto" class="bg-[#413535] hover:bg-[#524444] text-white px-5 py-2.5 rounded-xl font-semibold transition shadow-md text-sm">
                            <i class="fas fa-upload mr-2"></i> Pilih File Foto
                        </button>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-200 mb-2.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required class="w-full bg-transparent border border-gray-500 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-[#E5B887] focus:ring-1 focus:ring-[#E5B887] transition text-base font-medium">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-200 mb-2.5">Alamat Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" required class="w-full bg-transparent border border-gray-500 rounded-xl px-4 py-3.5 text-white focus:outline-none focus:border-[#E5B887] focus:ring-1 focus:ring-[#E5B887] transition text-base font-medium">
                    </div>
                </div>
                
                <div class="pt-10 flex flex-col sm:flex-row justify-end gap-4">
                    <a href="/profile" class="text-center bg-transparent border border-gray-600 hover:bg-gray-800 text-white px-8 py-3.5 rounded-xl font-bold transition text-base">
                        Batal
                    </a>
                    <button type="submit" class="bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] px-10 py-3.5 rounded-xl font-bold transition shadow-md text-base tracking-wide">
                        <i class="fas fa-save mr-2.5"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarContainer = document.getElementById('avatar-container');
            const btnUbahFoto = document.getElementById('btn-ubah-foto');
            const avatarInput = document.getElementById('avatar-input');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');

            const triggerUpload = () => avatarInput.click();
            avatarContainer.addEventListener('click', triggerUpload);
            btnUbahFoto.addEventListener('click', triggerUpload);

            avatarInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatarPreview.src = e.target.result;
                        avatarPreview.classList.remove('hidden');
                        if(avatarPlaceholder) avatarPlaceholder.classList.add('hidden');
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>