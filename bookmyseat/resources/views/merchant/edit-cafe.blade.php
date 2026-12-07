<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Cabang - BookMySeat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        input[type="time"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; opacity: 0.7; }
        input[type="time"]::-webkit-calendar-picker-indicator:hover { opacity: 1; }
        
        .canvas-bg {
            background-color: #1F1C1C;
            background-image: radial-gradient(#3D3535 1.5px, transparent 1.5px);
            background-size: 25px 25px;
        }
        
        .seat-draggable {
            position: absolute;
            width: 45px;
            height: 45px;
            background-color: #E5B887;
            color: #1e1e1e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            border-radius: 8px;
            cursor: grab;
            user-select: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            border: 2px solid #b88d5f;
            transition: transform 0.1s;
        }
        .seat-draggable:active {
            cursor: grabbing;
            transform: scale(1.1);
            box-shadow: 0 10px 15px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body class="bg-[#1e1e1e] text-white min-h-screen flex flex-col">

    <nav class="border-b border-gray-700/50 p-4 bg-[#2A2626] sticky top-0 z-50 shadow-md">
        <div class="max-w-5xl mx-auto flex justify-between items-center px-4">
            <a href="/merchant/dashboard" class="text-xl font-bold tracking-tight text-[#E5B887] flex items-center hover:text-white transition">
                <i class="fas fa-arrow-left mr-3"></i> Kembali ke Dashboard
            </a>
            <div class="flex items-center text-gray-300 font-medium">
                Edit Cabang & Denah
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-10 w-full flex-grow">
        
        <div class="mb-8 border-b border-gray-700/50 pb-6">
            <h1 class="text-3xl font-extrabold mb-2 text-white">Kelola Informasi Cabang</h1>
            <p class="text-gray-400">Perbarui profil, jam operasional, dan gambar denah visual cafe Anda.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-xl mb-8">
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#2A2626] rounded-2xl border border-gray-700/50 p-8 shadow-lg">
            <form action="/merchant/cafe/{{ $cafe->id }}/update" method="POST" enctype="multipart/form-data" id="cafeForm">
                @csrf

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-300 mb-3">Foto Cover Cabang Saat Ini</label>
                    <img src="{{ asset('storage/' . $cafe->image) }}" class="w-full h-64 object-cover rounded-xl border border-gray-600 mb-4 shadow-md">
                    
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Ganti Foto (Opsional)</label>
                    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-gray-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold file:bg-[#3D3535] file:text-[#E5B887] hover:file:bg-gray-600 transition cursor-pointer bg-[#1F1C1C] border border-gray-600 rounded-xl">
                    <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG. Maksimal ukuran 2MB. Biarkan kosong jika tidak ingin mengubah foto.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Nama Cabang</label>
                        <input type="text" name="name" value="{{ old('name', $cafe->name) }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">Lokasi / Alamat Singkat</label>
                        <input type="text" name="location" value="{{ old('location', $cafe->location) }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887]">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-300 mb-2">Deskripsi Tempat</label>
                    <textarea name="description" rows="4" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887] resize-none">{{ old('description', $cafe->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 border-t border-gray-700/50 pt-6">
                    <div>
                        <label class="block text-sm text-gray-400 mb-2">Kapasitas Kursi (Maksimal)</label>
                        <div class="flex space-x-2">
                            <input type="number" id="total_capacity" name="total_capacity" value="{{ $cafe->total_capacity }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white">
                            <button type="button" id="btn-sync-seats" class="bg-blue-900/50 hover:bg-blue-600 text-blue-300 hover:text-white border border-blue-500/50 px-3 rounded-xl transition text-xs font-bold" title="Generate ulang kursi di kanvas">
                                <i class="fas fa-sync-alt"></i> Sync
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2"><i class="far fa-clock mr-1 text-green-400"></i> Jam Buka</label>
                        <input type="time" name="open_time" value="{{ old('open_time', date('H:i', strtotime($cafe->open_time))) }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2"><i class="far fa-clock mr-1 text-red-400"></i> Jam Tutup</label>
                        <input type="time" name="close_time" value="{{ old('close_time', date('H:i', strtotime($cafe->close_time))) }}" required class="w-full bg-[#1F1C1C] border border-gray-600 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-[#E5B887]">
                    </div>
                </div>

                <div class="mb-10 border-t border-gray-700/50 pt-8">
                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-[#E5B887]"><i class="fas fa-object-group mr-2"></i> Editor Denah Kursi </h3>
                            <p class="text-sm text-gray-400 mt-1">Geser kotak kursi di bawah untuk membuat denah kafe Anda. Pelanggan akan melihat tata letak ini saat booking.</p>
                        </div>
                    </div>
                    
                    <div class="w-full h-8 bg-[#3D3535] rounded-t-xl flex items-center justify-center border border-gray-600 border-b-0">
                        <span class="text-xs font-bold text-gray-400 tracking-[0.2em] uppercase">⬇️ Area Meja Kasir / Bar ⬇️</span>
                    </div>

                    <div id="canvas-area" class="relative w-full h-[500px] canvas-bg border border-gray-600 rounded-b-xl overflow-hidden shadow-inner">
                        </div>

                    <input type="hidden" name="layout_map" id="layout_map_input">
                </div>
                <div class="flex justify-end space-x-4">
                    <a href="/merchant/dashboard" class="px-6 py-3.5 rounded-xl font-bold text-gray-300 hover:text-white hover:bg-gray-800 transition">Batal</a>
                    <button type="submit" class="bg-[#E5B887] hover:bg-[#d4a06d] text-[#1e1e1e] font-bold px-8 py-3.5 rounded-xl transition shadow-md flex items-center">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan & Denah
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('canvas-area');
            const totalCapacityInput = document.getElementById('total_capacity');
            const btnSync = document.getElementById('btn-sync-seats');
            const form = document.getElementById('cafeForm');
            const layoutInput = document.getElementById('layout_map_input');

            const savedLayoutRaw = '{!! $cafe->layout_map ?? "" !!}'; 
            let savedLayout = [];

            try {
                if(savedLayoutRaw) savedLayout = JSON.parse(savedLayoutRaw);
            } catch (e) { console.error("Format layout rusak"); }

            function renderSeats() {
                canvas.innerHTML = '';
                let capacity = parseInt(totalCapacityInput.value) || 0;
                
                if(savedLayout.length > 0 && savedLayout.length === capacity) {
                    savedLayout.forEach(seat => {
                        createSeatElement(seat.label, seat.x, seat.y);
                    });
                } else {
                    let col = 0; let row = 0;
                    const seatSize = 55;
                    
                    for(let i = 1; i <= capacity; i++) {
                        let rowLabel = String.fromCharCode(65 + Math.floor((i-1) / 8));
                        let colLabel = ((i-1) % 8) + 1;
                        let seatLabel = rowLabel + colLabel;

                        let x = 20 + (col * seatSize);
                        let y = 20 + (row * seatSize);
                        
                        createSeatElement(seatLabel, x, y);

                        col++;
                        if(col > 7) { col = 0; row++; }
                    }
                }
            }

            function createSeatElement(label, x, y) {
                let div = document.createElement('div');
                div.className = 'seat-draggable';
                div.innerText = label;
                div.setAttribute('data-seat', label);
                
                const maxX = canvas.offsetWidth - 45;
                const maxY = canvas.offsetHeight - 45;
                
                div.style.left = (x > maxX ? maxX : (x < 0 ? 0 : x)) + 'px';
                div.style.top = (y > maxY ? maxY : (y < 0 ? 0 : y)) + 'px';

                canvas.appendChild(div);
                makeDraggable(div);
            }

            function makeDraggable(el) {
                let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
                
                el.onmousedown = dragMouseDown;

                function dragMouseDown(e) {
                    e.preventDefault();
                    pos3 = e.clientX;
                    pos4 = e.clientY;
                    document.onmouseup = closeDragElement;
                    document.onmousemove = elementDrag;
                    el.style.zIndex = 10;
                }

                function elementDrag(e) {
                    e.preventDefault();
                    pos1 = pos3 - e.clientX;
                    pos2 = pos4 - e.clientY;
                    pos3 = e.clientX;
                    pos4 = e.clientY;
                    
                    let newTop = el.offsetTop - pos2;
                    let newLeft = el.offsetLeft - pos1;
                    
                    if(newTop < 0) newTop = 0;
                    if(newLeft < 0) newLeft = 0;
                    if(newTop + el.offsetHeight > canvas.offsetHeight) newTop = canvas.offsetHeight - el.offsetHeight;
                    if(newLeft + el.offsetWidth > canvas.offsetWidth) newLeft = canvas.offsetWidth - el.offsetWidth;

                    el.style.top = newTop + "px";
                    el.style.left = newLeft + "px";
                }

                function closeDragElement() {
                    document.onmouseup = null;
                    document.onmousemove = null;
                    el.style.zIndex = 1;
                }
            }

            btnSync.addEventListener('click', function() {
                if(confirm("Generate ulang denah? Semua posisi kursi yang sudah Anda geser akan kembali berbaris rapi dari awal.")) {
                    savedLayout = [];
                    renderSeats();
                }
            });

            form.addEventListener('submit', function() {
                const finalLayout = [];
                const allSeats = document.querySelectorAll('.seat-draggable');
                
                allSeats.forEach(seat => {
                    finalLayout.push({
                        label: seat.getAttribute('data-seat'),
                        x: seat.offsetLeft,
                        y: seat.offsetTop
                    });
                });

                layoutInput.value = JSON.stringify(finalLayout);
            });

            renderSeats();
        });
    </script>
</body>
</html>