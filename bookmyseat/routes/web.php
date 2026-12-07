<?php

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Seat;
use App\Models\Booking;
use App\Models\Withdrawal;
use App\Models\Review;
use App\Models\Menu;
use Midtrans\Config;
use Midtrans\Snap;

Route::get('/', function (Request $request) {
    $query = Seat::where('status', 'approved')
                 ->whereHas('user', function($q) {
                     $q->where('status', 'active');
                 })->withAvg('reviews', 'rating');

    if ($request->has('search') && $request->search != '') {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('location', 'like', '%' . $request->search . '%');
        });
    }
    $coffeeShops = $query->get();
    return view('welcome', compact('coffeeShops'));
});

Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    
    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if(Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif(in_array(Auth::user()->role, ['merchant', 'sub_merchant'])) {
                return redirect()->intended('/merchant/dashboard');
            }
            return redirect()->intended('/');
        }
        
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    });

    Route::get('/auth/google', function () {
        return Socialite::driver('google')->redirect();
    });

    Route::get('/auth/google/callback', function () {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $user->avatar ?? $googleUser->getAvatar()
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'pelanggan'
                ]);
            }

            Auth::login($user);

            if(Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif(in_array(Auth::user()->role, ['merchant', 'sub_merchant'])) {
                return redirect()->intended('/merchant/dashboard');
            }
            return redirect()->intended('/');

        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['email' => 'Gagal login dengan Google. Silakan coba lagi.']);
        }
    });

    Route::get('/register', fn() => view('auth.register'));

    Route::post('/register', function (Request $request) {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => 'pelanggan',
            'terms' => ['accepted']
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        Auth::login($user);
        return redirect('/');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    });

    Route::prefix('merchant')->group(function () {
        
        Route::get('/dashboard', function () {
            $user = Auth::user();
            if (!in_array($user->role, ['merchant', 'sub_merchant'])) abort(403);

            date_default_timezone_set('Asia/Jakarta');
            $now = \Carbon\Carbon::now();

            $queryCafe = $user->role === 'merchant' ? Seat::where('user_id', $user->id) : Seat::where('id', $user->seat_id);
            $cafeIds = $queryCafe->pluck('id');

            Booking::whereIn('seat_id', $cafeIds)->where('status', 'upcoming')->get()->each(function ($booking) use ($now) {
                $waktuHangus = \Carbon\Carbon::parse($booking->reservation_date . ' ' . $booking->reservation_time)->addHour();
                if ($now->gt($waktuHangus)) {
                    $booking->update(['status' => 'cancelled']);
                    $newSlots = min($booking->seat->total_capacity, $booking->seat->available_slots + $booking->guests);
                    $booking->seat->update(['available_slots' => $newSlots]);
                }
            });

            $myCafes = $user->role === 'merchant' 
                ? Seat::where('user_id', $user->id)->with(['menus', 'bookings' => function($q) { $q->orderBy('reservation_date', 'desc')->orderBy('reservation_time', 'asc'); }])->get()
                : Seat::where('id', $user->seat_id)->with(['menus', 'bookings' => function($q) { $q->orderBy('reservation_date', 'desc')->orderBy('reservation_time', 'asc'); }])->get();

            $totalRevenue = 0; $totalBookings = 0; $activeCafes = $myCafes->count();
            foreach($myCafes as $cafe) {
                $totalBookings += $cafe->bookings->count();
                foreach($cafe->bookings as $b) {
                    if($b->payment_status == 'paid' || $b->status == 'completed') $totalRevenue += $b->total_price;
                }
            }

            $userIds = $user->role === 'merchant' ? User::where('parent_id', $user->id)->pluck('id')->push($user->id)->toArray() : [$user->id];
            
            $withdrawals = Withdrawal::whereIn('user_id', $userIds)->latest()->get();
            $totalWithdrawn = $withdrawals->whereIn('status', ['pending', 'approved'])->sum('amount');
            $availableBalance = $totalRevenue - $totalWithdrawn;
            
            $subAccounts = $user->role === 'merchant' ? User::where('parent_id', $user->id)->get() : collect();

            return view('merchant.dashboard', compact('myCafes', 'totalRevenue', 'totalBookings', 'activeCafes', 'availableBalance', 'withdrawals', 'subAccounts'));
        });

        Route::post('/sub-account/store', function (Request $request) {
            if (Auth::user()->role !== 'merchant') abort(403);
            $request->validate(['name' => 'required|string', 'email' => 'required|email|unique:users', 'password' => 'required|string|min:6', 'seat_id' => 'required|exists:seats,id']);
            $seat = Seat::where('user_id', Auth::id())->findOrFail($request->seat_id);
            User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => 'sub_merchant', 'parent_id' => Auth::id(), 'seat_id' => $seat->id]);
            return back()->with('success', 'Akun Manajer Cabang berhasil dibuat!');
        });

        Route::post('/withdraw', function (Request $request) {
            $user = Auth::user();
            if (!in_array($user->role, ['merchant', 'sub_merchant'])) abort(403);
            $request->validate(['amount' => 'required|integer|min:10000', 'bank_name' => 'required|string', 'account_number' => 'required|string', 'account_name' => 'required|string']);

            $queryCafe = $user->role === 'merchant' ? Seat::where('user_id', $user->id) : Seat::where('id', $user->seat_id);
            $myCafes = $queryCafe->with('bookings')->get();
            
            $totalRevenue = 0;
            foreach($myCafes as $cafe) { 
                foreach($cafe->bookings as $b) { 
                    if($b->payment_status == 'paid' || $b->status == 'completed') $totalRevenue += $b->total_price; 
                } 
            }
            
            $userIds = $user->role === 'merchant' ? User::where('parent_id', $user->id)->pluck('id')->push($user->id)->toArray() : [$user->id];
            $totalWithdrawn = Withdrawal::whereIn('user_id', $userIds)->whereIn('status', ['pending', 'approved'])->sum('amount');
            $availableBalance = $totalRevenue - $totalWithdrawn;

            if ($request->amount > $availableBalance) return back()->withErrors(['withdraw' => 'Saldo tidak mencukupi! Saldo tersedia Rp ' . number_format($availableBalance, 0, ',', '.')]);

            Withdrawal::create(['user_id' => $user->id, 'amount' => $request->amount, 'bank_name' => $request->bank_name, 'account_number' => $request->account_number, 'account_name' => $request->account_name]);
            return redirect('/merchant/dashboard')->with('success', 'Permintaan penarikan dana berhasil diajukan!');
        });

        Route::get('/cafe/create', function () {
            if (Auth::user()->role !== 'merchant') abort(403);
            return view('merchant.create-cafe');
        });

        Route::post('/cafe/store', function (Request $request) {
            if (Auth::user()->role !== 'merchant') abort(403);
            $request->validate(['name' => 'required|string|max:255', 'location' => 'required|string|max:255', 'description' => 'required|string', 'total_capacity' => 'required|integer|min:1', 'open_time' => 'required', 'close_time' => 'required', 'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 'document' => 'required|file|mimes:pdf,doc,docx|max:5120']);

            $data = $request->except(['image', 'document']);
            $data['user_id'] = Auth::id(); $data['available_slots'] = $request->total_capacity; $data['status'] = 'pending';
            $data['image'] = $request->file('image')->store('images', 'public');
            $data['document'] = $request->file('document')->store('documents', 'public');
            $data['layout_map'] = $request->layout_map;

            Seat::create($data);
            return redirect('/merchant/dashboard')->with('success', 'Cabang baru menunggu verifikasi!');
        });

        Route::post('/checkin', function (Request $request) {
            $user = Auth::user();
            if (!in_array($user->role, ['merchant', 'sub_merchant'])) abort(403);
            $request->validate(['booking_code' => 'required|string']);

            $booking = Booking::with('seat')->where('booking_code', $request->booking_code)
                ->whereHas('seat', function ($query) use ($user) { 
                    $user->role === 'merchant' ? $query->where('user_id', $user->id) : $query->where('id', $user->seat_id); 
                })->first();

            if (!$booking) return back()->withErrors(['checkin' => 'Kode tidak valid untuk cabang ini.']);
            if ($booking->status === 'completed') return back()->withErrors(['checkin' => 'Reservasi sudah selesai.']);
            if ($booking->status === 'seated') return back()->withErrors(['checkin' => 'Pelanggan sudah duduk.']);
            if ($booking->status === 'cancelled') return back()->withErrors(['checkin' => 'Reservasi dibatalkan.']);
            if ($booking->payment_status !== 'paid') return back()->withErrors(['checkin' => 'Belum lunas.']);

            date_default_timezone_set('Asia/Jakarta');
            $waktuSekarang = \Carbon\Carbon::now();
            $waktuReservasi = \Carbon\Carbon::parse($booking->reservation_date . ' ' . $booking->reservation_time);
            
            if ($waktuSekarang->lt($waktuReservasi->copy()->startOfDay())) return back()->withErrors(['checkin' => 'Belum waktunya.']);
            if ($waktuSekarang->gt($waktuReservasi->copy()->addHour())) {
                $booking->update(['status' => 'cancelled']);
                $newSlots = min($booking->seat->total_capacity, $booking->seat->available_slots + $booking->guests);
                $booking->seat->update(['available_slots' => $newSlots]);
                return back()->withErrors(['checkin' => 'Expired! Kursi dikembalikan.']);
            }

            $booking->update(['status' => 'seated']);
            return back()->with('success', 'Check-in Berhasil!');
        });

        Route::post('/booking/complete/{id}', function ($id) {
            $user = Auth::user();
            if (!in_array($user->role, ['merchant', 'sub_merchant'])) abort(403);
            $booking = Booking::with('seat')->findOrFail($id);
            
            if ($user->role === 'merchant' && $booking->seat->user_id !== $user->id) abort(403);
            if ($user->role === 'sub_merchant' && $booking->seat->id !== $user->seat_id) abort(403);
            
            if($booking->status !== 'completed' && $booking->status !== 'cancelled') {
                $booking->update(['status' => 'completed']);
                $newSlots = min($booking->seat->total_capacity, $booking->seat->available_slots + $booking->guests);
                $booking->seat->update(['available_slots' => $newSlots]);
            }
            return back()->with('success', 'Check-Out berhasil, kursi kosong!');
        });

        $cekAksesCafe = function ($id) {
            $user = Auth::user();
            $cafe = Seat::findOrFail($id);
            if ($user->role === 'merchant' && $cafe->user_id !== $user->id) abort(403);
            if ($user->role === 'sub_merchant' && $cafe->id !== $user->seat_id) abort(403);
            return $cafe;
        };

        Route::get('/cafe/{id}/edit', function ($id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($id); return view('merchant.edit-cafe', compact('cafe'));
        });

        Route::post('/cafe/{id}/update', function (Request $request, $id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($id);

            $request->validate([
                'name' => 'required|string|max:255', 
                'location' => 'required|string|max:255', 
                'description' => 'required|string',
                'total_capacity' => 'required|integer|min:1', 
                'open_time' => 'required', 
                'close_time' => 'required',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'layout_map' => 'nullable|string'
            ]);

            $data = $request->except(['_token', 'image', 'total_capacity']);
            
            $selisih = $request->total_capacity - $cafe->total_capacity;
            $data['total_capacity'] = $request->total_capacity;
            $data['available_slots'] = max(0, $cafe->available_slots + $selisih);

            $data['layout_map'] = $request->layout_map;

            if ($request->hasFile('image')) {
                if ($cafe->image && Storage::disk('public')->exists($cafe->image)) {
                    Storage::disk('public')->delete($cafe->image);
                }
                $data['image'] = $request->file('image')->store('images', 'public');
            }

            $cafe->update($data);
            return redirect('/merchant/dashboard')->with('success', 'Data cabang dan denah kursi berhasil diperbarui!');
        });

        Route::post('/cafe/{id}/capacity', function (Request $request, $id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($id);
            if ($request->input('action') === 'decrease') {
                if ($cafe->available_slots > 0) { $cafe->decrement('available_slots'); return back()->with('success', '1 Kursi terisi.'); }
                return back()->withErrors(['capacity' => 'Kapasitas penuh!']);
            } elseif ($request->input('action') === 'increase') {
                if ($cafe->available_slots < $cafe->total_capacity) { $cafe->increment('available_slots'); return back()->with('success', '1 Kursi kosong.'); }
                return back()->withErrors(['capacity' => 'Kapasitas maksimal!']);
            }
            return back();
        });

        Route::post('/cafe/{id}/toggle-seat', function (Request $request, $id) {
            $user = Auth::user();
            $cafe = Seat::findOrFail($id);
            if (!in_array($user->role, ['merchant', 'sub_merchant'])) return response()->json(['error' => 'Unauthorized']);
            if ($user->role === 'merchant' && $cafe->user_id !== $user->id) return response()->json(['error' => 'Unauthorized']);
            if ($user->role === 'sub_merchant' && $cafe->id !== $user->seat_id) return response()->json(['error' => 'Unauthorized']);

            $label = $request->input('seat_label');
            $locked = $cafe->locked_seats ? json_decode($cafe->locked_seats, true) : [];

            if (($key = array_search($label, $locked)) !== false) {
                unset($locked[$key]);
                $cafe->increment('available_slots');
            } else {
                if ($cafe->available_slots > 0) {
                    $locked[] = $label;
                    $cafe->decrement('available_slots');
                } else {
                    return response()->json(['success' => false, 'error' => 'Kapasitas maksimal!']);
                }
            }

            $cafe->update(['locked_seats' => json_encode(array_values($locked))]);
            return response()->json(['success' => true, 'locked_seats' => array_values($locked), 'available_slots' => $cafe->available_slots]);
        });

        Route::get('/cafe/{id}/menu/create', function ($id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($id); return view('merchant.create-menu', compact('cafe'));
        });

        Route::post('/cafe/{id}/menu/store', function (Request $request, $id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($id);
            $request->validate(['name' => 'required|string|max:255', 'description' => 'required|string', 'price' => 'required|integer|min:0', 'type' => 'required|in:food,beverage', 'image' => 'required|image|mimes:jpeg,png,jpg|max:2048']);
            $data = $request->except(['image']); $data['seat_id'] = $cafe->id; $data['image'] = $request->file('image')->store('menus', 'public');
            Menu::create($data); return redirect('/merchant/dashboard')->with('success', 'Menu ditambahkan!');
        });

        Route::get('/cafe/{cafe_id}/menu/{menu_id}/edit', function ($cafe_id, $menu_id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($cafe_id); $menu = Menu::where('seat_id', $cafe->id)->findOrFail($menu_id);
            return view('merchant.edit-menu', compact('cafe', 'menu'));
        });

        Route::post('/cafe/{cafe_id}/menu/{menu_id}/update', function (Request $request, $cafe_id, $menu_id) use ($cekAksesCafe) {
            $cafe = $cekAksesCafe($cafe_id); $menu = Menu::where('seat_id', $cafe->id)->findOrFail($menu_id);
            $request->validate(['name' => 'required|string|max:255', 'description' => 'required|string', 'price' => 'required|integer|min:0', 'type' => 'required|in:food,beverage', 'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);
            $data = $request->except(['image']);
            if ($request->hasFile('image')) {
                if ($menu->image && Storage::disk('public')->exists($menu->image)) Storage::disk('public')->delete($menu->image);
                $data['image'] = $request->file('image')->store('menus', 'public');
            }
            $menu->update($data); return redirect('/merchant/dashboard')->with('success', 'Menu diperbarui!');
        });
    });

    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            if (Auth::user()->role !== 'admin') abort(403);
            $pendingCafes = Seat::with('user')->where('status', 'pending')->latest()->get();
            $merchants = User::where('role', 'merchant')->withCount('seats')->get();
            $recentBookings = Booking::with(['user', 'seat'])->latest()->take(10)->get();
            $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');
            $totalTransactions = Booking::count();
            $activeMerchants = User::where('role', 'merchant')->where('status', 'active')->count();
            return view('admin.dashboard', compact('pendingCafes', 'merchants', 'recentBookings', 'totalRevenue', 'totalTransactions', 'activeMerchants'));
        });

        Route::post('/cafe/{id}/status', function (Request $request, $id) {
            if (Auth::user()->role !== 'admin') abort(403);
            Seat::findOrFail($id)->update(['status' => $request->action]);
            return back()->with('success', 'Status persetujuan cafe berhasil diubah!');
        });

        Route::post('/merchant/{id}/status', function (Request $request, $id) {
            if (Auth::user()->role !== 'admin') abort(403);
            User::findOrFail($id)->update(['status' => $request->action]);
            return back()->with('success', 'Status merchant berhasil diperbarui!');
        });
    });

    Route::get('/profile', fn() => view('profile'));
    Route::get('/profile/edit', fn() => view('edit-profile'));
    Route::post('/profile/edit', function (Request $request) {
        $user = Auth::user();
        $request->validate(['name' => 'required|string|max:255', 'email' => 'required|string|email|max:255|unique:users,email,' . $user->id, 'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048']);
        $user->name = $request->name; $user->email = $request->email;
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) Storage::disk('public')->delete($user->avatar);
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }
        $user->save();
        return redirect('/profile')->with('success', 'Profil diperbarui!');
    });

    Route::get('/reservations', function () {
        $user = Auth::user();
        $bookings = Booking::with('seat')->where('user_id', $user->id)->orderBy('reservation_date', 'desc')->orderBy('reservation_time', 'desc')->get();
        return view('reservations', ['upcomingBookings' => $bookings->where('status', 'upcoming'), 'pastBookings' => $bookings->whereIn('status', ['completed', 'cancelled'])]);
    });

    Route::get('/detail/{id}', function ($id) {
        $seat = Seat::with(['menus', 'reviews.user'])->withAvg('reviews', 'rating')->findOrFail($id);
        return view('detail', compact('seat'));
    });

    Route::post('/book/{seat_id}', function (Request $request, $seat_id) {
        $seat = Seat::findOrFail($seat_id);
        $request->validate(['tanggal' => 'required|date|after_or_equal:today', 'waktu' => 'required'], ['tanggal.after_or_equal' => 'Tanggal reservasi tidak boleh di masa lalu.']);

        $waktuPesan = date('H:i:s', strtotime($request->waktu));
        $openTime = $seat->open_time;
        $closeTime = $seat->close_time;
        
        $isInvalid = false;
        if ($openTime < $closeTime) {
            if ($waktuPesan < $openTime || $waktuPesan > $closeTime) $isInvalid = true;
        } else {
            if ($waktuPesan < $openTime && $waktuPesan > $closeTime) $isInvalid = true;
        }

        if ($isInvalid) {
            $jamBukaFormat = date('H:i', strtotime($openTime)); 
            $jamTutupFormat = date('H:i', strtotime($closeTime));
            return back()->withErrors(['waktu' => "Jam reservasi harus di antara operasional ($jamBukaFormat - $jamTutupFormat WIB)."])->withInput();
        }

        date_default_timezone_set('Asia/Jakarta');
        if ($request->tanggal == date('Y-m-d') && $waktuPesan <= date('H:i:s')) {
            return back()->withErrors(['waktu' => "Jam " . date('H:i', strtotime($request->waktu)) . " sudah terlewat hari ini."])->withInput();
        }

        $menus = $request->input('menus', []); $totalPorsi = 0; $totalHarga = 0;
        foreach ($menus as $menu_id => $qty) {
            if ($qty > 0) {
                $menuItem = Menu::find($menu_id);
                if ($menuItem && $menuItem->seat_id == $seat_id) { $totalPorsi += $qty; $totalHarga += ($menuItem->price * $qty); }
            }
        }

        if ($totalPorsi == 0) return back()->withErrors(['menus' => 'Wajib memesan minimal 1 porsi menu.'])->withInput();
        $finalMaxCapacity = min(($totalPorsi * 2) + 1, $seat->available_slots);
        $request->validate(['jumlah_tamu' => 'required|integer|min:1|max:' . max(1, $finalMaxCapacity)]);

        Config::$serverKey = env('MIDTRANS_SERVER_KEY'); Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false); Config::$isSanitized = true; Config::$is3ds = true;
        $orderId = 'BMS-' . time() . '-' . Auth::id();

        try {
            $snapToken = Snap::getSnapToken([
                'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $totalHarga],
                'customer_details' => ['first_name' => Auth::user()->name, 'email' => Auth::user()->email],
            ]);
        } catch (\Exception $e) { return back()->withErrors(['midtrans' => 'Gagal terhubung ke Midtrans.'])->withInput(); }

        Booking::create([
            'user_id' => Auth::id(), 
            'seat_id' => $seat_id, 
            'reservation_date' => $request->tanggal, 
            'reservation_time' => $request->waktu,
            'guests' => $request->jumlah_tamu, 
            'selected_seats' => $request->selected_seats,
            'status' => 'upcoming', 
            'booking_code' => $orderId, 
            'total_price' => $totalHarga,
            'payment_status' => 'unpaid', 
            'snap_token' => $snapToken,
        ]);

        $seat->decrement('available_slots', $request->jumlah_tamu);
        return redirect('/reservations')->with('success', 'Reservasi tercatat!');
    });

    Route::get('/payment/success/{booking_id}', function ($booking_id) {
        Booking::where('user_id', Auth::id())->findOrFail($booking_id)->update(['payment_status' => 'paid']);
        return redirect('/reservations')->with('success', 'Pembayaran berhasil!');
    });

    Route::post('/review/{booking_id}', function (Request $request, $booking_id) {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($booking_id);
        if ($booking->is_reviewed) return back()->withErrors(['review' => 'Sudah diulas sebelumnya.']);
        $request->validate(['rating' => 'required|integer|min:1|max:5', 'comment' => 'required|string|min:5']);
        Review::create(['user_id' => Auth::id(), 'seat_id' => $booking->seat_id, 'rating' => $request->rating, 'comment' => $request->comment]);
        $booking->update(['is_reviewed' => true]);
        return redirect('/reservations')->with('success', 'Ulasan dikirim.');
    });

    Route::get('/api/check-seats', function (Request $request) {
        $seat_id = $request->seat_id;
        $date = $request->date;
        $time = $request->time;

        if (!$date || !$time) return response()->json(['booked_seats' => []]);

        $seat = Seat::find($seat_id);
        $lockedSeats = $seat && $seat->locked_seats ? json_decode($seat->locked_seats, true) : [];

        $startTime = \Carbon\Carbon::parse($time)->subMinutes(119)->format('H:i:s');
        $endTime = \Carbon\Carbon::parse($time)->addMinutes(119)->format('H:i:s');

        $bookings = Booking::where('seat_id', $seat_id)
            ->where('reservation_date', $date)
            ->whereBetween('reservation_time', [$startTime, $endTime])
            ->whereIn('status', ['upcoming', 'seated'])
            ->pluck('selected_seats')->toArray();

        $bookedSeats = [];
        foreach ($bookings as $b) {
            if ($b) { $bookedSeats = array_merge($bookedSeats, explode(',', $b)); }
        }

        $finalBooked = array_unique(array_merge($bookedSeats, $lockedSeats));
        return response()->json(['booked_seats' => array_values($finalBooked)]);
    });
});