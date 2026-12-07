const express = require('express');
const mysql = require('mysql2/promise');
const path = require('path');
const bcrypt = require('bcryptjs');
const session = require('express-session');
const multer = require('multer');
const fs = require('fs');
const passport = require('passport');
const GoogleStrategy = require('passport-google-oauth20').Strategy;
require('dotenv').config();

const app = express();
const PORT = 3000;

app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(express.static('public')); 

app.use(session({
    secret: 'rahasia-microservice-bms',
    resave: false,
    saveUninitialized: false,
    cookie: { secure: false }
}));

app.use(passport.initialize());
app.use(passport.session());

// Konfigurasi Passport Google OAuth
passport.use(new GoogleStrategy({
    clientID: process.env.GOOGLE_CLIENT_ID,
    clientSecret: process.env.GOOGLE_CLIENT_SECRET,
    callbackURL: "http://localhost:3000/auth/google/callback"
  },
  async function(accessToken, refreshToken, profile, cb) {
    try {
        const email = profile.emails[0].value;
        const name = profile.displayName;

        // Cek apakah user sudah ada di database
        const [results] = await pool.query('SELECT * FROM users WHERE email = ?', [email]);
        let user;

        if (results.length === 0) {
            // Jika belum ada, buat akun merchant baru secara otomatis
            // Beri password random karena login via Google
            const dummyPassword = await bcrypt.hash(Math.random().toString(36), 10);
            const [insertResult] = await pool.query('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "merchant")', [name, email, dummyPassword]);
            
            const [newUser] = await pool.query('SELECT * FROM users WHERE id = ?', [insertResult.insertId]);
            user = newUser[0];
        } else {
            user = results[0];
        }

        return cb(null, user);
    } catch (err) {
        return cb(err, null);
    }
  }
));

passport.serializeUser((user, done) => done(null, user));
passport.deserializeUser((user, done) => done(null, user));

// ==========================================
// KONFIGURASI MULTER (UPLOAD GAMBAR & DOKUMEN)
// ==========================================
// Buat folder otomatis jika belum ada
['public/uploads/images', 'public/uploads/menus', 'public/uploads/documents'].forEach(dir => {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
    }
});

const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        let folder = 'public/uploads/images';
        if (file.fieldname === 'menu_image') folder = 'public/uploads/menus';
        if (file.fieldname === 'document') folder = 'public/uploads/documents';
        cb(null, folder);
    },
    filename: (req, file, cb) => {
        cb(null, Date.now() + path.extname(file.originalname));
    }
});
const upload = multer({ storage: storage });

// Koneksi Database
const pool = mysql.createPool({
    host: 'localhost',
    user: 'root', 
    password: '', 
    database: 'bookmyseat_db',
    waitForConnections: true,
    connectionLimit: 10
});

// ==========================================
// RUTE LOGIN & AUTH
// ==========================================
app.get('/', (req, res) => req.session.merchantId ? res.redirect('/dashboard') : res.redirect('/login'));

app.get('/login', (req, res) => {
    if (req.session.merchantId) return res.redirect('/dashboard');
    res.render('login', { error: null });
});

app.post('/login', async (req, res) => {
    const { email, password } = req.body;
    try {
        const [results] = await pool.query('SELECT * FROM users WHERE email = ? AND role IN ("merchant", "sub_merchant")', [email]);
        if (results.length === 0) return res.render('login', { error: 'Email tidak ditemukan / bukan Merchant.' });

        const user = results[0];
        const isMatch = await bcrypt.compare(password, user.password);
        if (!isMatch) return res.render('login', { error: 'Password salah.' });

        req.session.merchantId = user.id;
        req.session.merchantName = user.name;
        req.session.merchantRole = user.role;
        req.session.seatId = user.seat_id;
        res.redirect('/dashboard');
    } catch (err) {
        console.error(err);
        res.render('login', { error: 'Terjadi kesalahan sistem.' });
    }
});

app.get('/logout', (req, res) => { req.session.destroy(); res.redirect('/login'); });

// ------------------------------------------
// FITUR BARU: REGISTER MERCHANT
// ------------------------------------------
app.get('/register', (req, res) => {
    if (req.session.merchantId) return res.redirect('/dashboard');
    res.render('register', { error: null });
});

app.post('/register', async (req, res) => {
    const { name, email, password } = req.body;
    try {
        const [existing] = await pool.query('SELECT id FROM users WHERE email = ?', [email]);
        if (existing.length > 0) return res.render('register', { error: 'Email sudah terdaftar di sistem.' });

        const hashedPassword = await bcrypt.hash(password, 10);
        await pool.query('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, "merchant")', [name, email, hashedPassword]);
        
        res.redirect('/login');
    } catch (err) {
        console.error(err);
        res.render('register', { error: 'Gagal melakukan registrasi akun.' });
    }
});

// ==========================================
// RUTE LOGIN GOOGLE ASLI
// ==========================================
app.get('/auth/google',
  passport.authenticate('google', { scope: ['profile', 'email'] })
);

app.get('/auth/google/callback', 
  passport.authenticate('google', { failureRedirect: '/login?error=Gagal login via Google' }),
  function(req, res) {
    req.session.merchantId = req.user.id;
    req.session.merchantName = req.user.name;
    req.session.merchantRole = req.user.role;
    req.session.seatId = req.user.seat_id;
    
    res.redirect('/dashboard');
  }
);

async function getMerchantData(req) {
    const user = { id: req.session.merchantId, name: req.session.merchantName, role: req.session.merchantRole, seat_id: req.session.seatId };
    const cafeQuery = user.role === 'merchant' ? 'SELECT * FROM seats WHERE user_id = ?' : 'SELECT * FROM seats WHERE id = ?';
    const [myCafes] = await pool.query(cafeQuery, [user.role === 'merchant' ? user.id : user.seat_id]);

    let totalRevenue = 0, totalBookings = 0;
    let allBookings = [];

    for (let cafe of myCafes) {
        const [menus] = await pool.query('SELECT * FROM menus WHERE seat_id = ?', [cafe.id]);
        cafe.menus = menus;

        const [bookings] = await pool.query(`
            SELECT b.*, u.name as user_name 
            FROM bookings b LEFT JOIN users u ON b.user_id = u.id 
            WHERE b.seat_id = ? ORDER BY b.reservation_date DESC, b.reservation_time ASC
        `, [cafe.id]);
        
        cafe.bookings = bookings;
        allBookings = allBookings.concat(bookings.map(b => ({...b, cafe_name: cafe.name})));
        totalBookings += bookings.length;
        
        bookings.forEach(b => {
            if (b.payment_status === 'paid' || b.status === 'completed') totalRevenue += parseFloat(b.total_price);
        });
    }

    allBookings.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

    let userIds = [user.id];
    let subAccounts = [];
    if (user.role === 'merchant') {
        const [subs] = await pool.query('SELECT * FROM users WHERE parent_id = ? AND role = "sub_merchant"', [user.id]);
        subAccounts = subs;
        userIds = userIds.concat(subs.map(s => s.id));
    }

    const placeholders = userIds.length > 0 ? userIds.map(() => '?').join(',') : '""';
    const [withdrawals] = userIds.length > 0 
        ? await pool.query(`SELECT * FROM withdrawals WHERE user_id IN (${placeholders}) ORDER BY created_at DESC`, userIds)
        : [[]];

    let totalWithdrawn = 0;
    withdrawals.forEach(w => { if (w.status === 'pending' || w.status === 'approved') totalWithdrawn += parseFloat(w.amount); });
    const availableBalance = totalRevenue - totalWithdrawn;

    return { user, myCafes, allBookings, totalRevenue, totalBookings, activeCafes: myCafes.length, availableBalance, withdrawals, subAccounts };
}

app.get('/dashboard', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    try {
        const data = await getMerchantData(req);
        res.render('dashboard', { 
            ...data, 
            page: 'overview',
            checkinError: req.query.error || null,
            checkinSuccess: req.query.success || null
        });
    } catch (e) { console.error(e); res.send('Error memuat Dashboard Overview'); }
});

app.get('/dashboard/cafes', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    try {
        const data = await getMerchantData(req);
        res.render('dashboard', { ...data, page: 'cafes' });
    } catch (e) { console.error(e); res.send('Error memuat Data Cabang'); }
});

app.get('/dashboard/bookings', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    try {
        const data = await getMerchantData(req);
        res.render('dashboard', { 
            ...data, 
            page: 'bookings',
            bookingError: req.query.error || null,
            bookingSuccess: req.query.success || null
        });
    } catch (e) { console.error(e); res.send('Error memuat Data Reservasi'); }
});

app.get('/dashboard/finance', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    try {
        const data = await getMerchantData(req);
        res.render('dashboard', { 
            ...data, 
            page: 'finance', 
            financeError: req.query.error || null, 
            financeSuccess: req.query.success || null 
        });
    } catch (e) { console.error(e); res.send('Error memuat Data Keuangan'); }
});

app.get('/dashboard/team', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    if (req.session.merchantRole !== 'merchant') return res.redirect('/dashboard');
    try {
        const data = await getMerchantData(req);
        res.render('dashboard', { 
            ...data, 
            page: 'team', 
            teamError: req.query.error || null, 
            teamSuccess: req.query.success || null 
        });
    } catch (e) { console.error(e); res.send('Error memuat Data Tim'); }
});

app.post('/dashboard/booking/:id/complete', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const bookingId = req.params.id;

    try {
        const [bookings] = await pool.query(`
            SELECT b.*, s.user_id as owner_id, s.total_capacity, s.available_slots 
            FROM bookings b 
            JOIN seats s ON b.seat_id = s.id 
            WHERE b.id = ?
        `, [bookingId]);

        if (bookings.length === 0) return res.redirect('/dashboard/bookings?error=Data reservasi tidak ditemukan.');
        const booking = bookings[0];

        if (req.session.merchantRole === 'merchant' && booking.owner_id !== req.session.merchantId) return res.redirect('/dashboard/bookings?error=Akses ditolak.');
        if (req.session.merchantRole === 'sub_merchant' && booking.seat_id !== req.session.seatId) return res.redirect('/dashboard/bookings?error=Akses ditolak.');

        if (booking.status === 'seated') {
            await pool.query('UPDATE bookings SET status = "completed" WHERE id = ?', [bookingId]);
            const newSlots = Math.min(booking.total_capacity, booking.available_slots + booking.guests);
            await pool.query('UPDATE seats SET available_slots = ? WHERE id = ?', [newSlots, booking.seat_id]);
            return res.redirect('/dashboard/bookings?success=Pelanggan berhasil Check-Out. Kursi otomatis telah dikosongkan.');
        } else {
            return res.redirect('/dashboard/bookings?error=Hanya pelanggan yang sedang duduk (seated) yang bisa di-checkout.');
        }
    } catch (err) {
        console.error(err);
        return res.redirect('/dashboard/bookings?error=Terjadi kesalahan pada server saat memproses Check-out.');
    }
});

app.post('/dashboard/checkin', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const { booking_code } = req.body;
    
    try {
        const [bookings] = await pool.query(`
            SELECT b.*, s.user_id as owner_id, s.total_capacity, s.available_slots 
            FROM bookings b 
            JOIN seats s ON b.seat_id = s.id 
            WHERE b.booking_code = ?
        `, [booking_code]);

        if (bookings.length === 0) return res.redirect('/dashboard?error=Kode tidak valid atau tidak ditemukan.');
        const booking = bookings[0];

        if (req.session.merchantRole === 'merchant' && booking.owner_id !== req.session.merchantId) return res.redirect('/dashboard?error=Kode tidak valid untuk cabang Anda.');
        if (req.session.merchantRole === 'sub_merchant' && booking.seat_id !== req.session.seatId) return res.redirect('/dashboard?error=Kode tidak valid untuk cabang Anda.');

        if (booking.status === 'completed') return res.redirect('/dashboard?error=Reservasi sudah selesai.');
        if (booking.status === 'seated') return res.redirect('/dashboard?error=Pelanggan sudah duduk (Check-in sebelumnya).');
        if (booking.status === 'cancelled') return res.redirect('/dashboard?error=Reservasi sudah dibatalkan.');
        if (booking.payment_status !== 'paid') return res.redirect('/dashboard?error=Pembayaran belum lunas.');

        const now = new Date();
        const resDate = new Date(booking.reservation_date);
        const resTimeParts = booking.reservation_time.split(':');
        resDate.setHours(resTimeParts[0], resTimeParts[1], resTimeParts[2] || 0);

        const startOfDay = new Date(resDate);
        startOfDay.setHours(0,0,0,0);

        if (now < startOfDay) return res.redirect('/dashboard?error=Belum waktunya check-in (Beda Hari).');
        
        const expiryTime = new Date(resDate.getTime() + 60 * 60 * 1000); 
        if (now > expiryTime) {
            await pool.query('UPDATE bookings SET status = "cancelled" WHERE id = ?', [booking.id]);
            const newSlots = Math.min(booking.total_capacity, booking.available_slots + booking.guests);
            await pool.query('UPDATE seats SET available_slots = ? WHERE id = ?', [newSlots, booking.seat_id]);
            return res.redirect('/dashboard?error=Expired! Waktu terlambat lebih dari 1 jam. Reservasi dibatalkan.');
        }

        await pool.query('UPDATE bookings SET status = "seated" WHERE id = ?', [booking.id]);
        return res.redirect('/dashboard?success=Check-in Pelanggan Berhasil!');
    } catch (e) {
        console.error(e);
        return res.redirect('/dashboard?error=Terjadi kesalahan pada server saat check-in.');
    }
});

app.post('/cafe/:id/toggle-seat', async (req, res) => {
    if (!req.session.merchantId) return res.status(401).json({ error: 'Unauthorized' });
    const cafeId = req.params.id;
    const label = req.body.seat_label;

    try {
        const [cafes] = await pool.query('SELECT * FROM seats WHERE id = ?', [cafeId]);
        if (cafes.length === 0) return res.status(404).json({ error: 'Cafe tidak ditemukan' });

        const cafe = cafes[0];
        if (req.session.merchantRole === 'merchant' && cafe.user_id !== req.session.merchantId) return res.status(403).json({ error: 'Forbidden' });
        if (req.session.merchantRole === 'sub_merchant' && cafe.id !== req.session.seatId) return res.status(403).json({ error: 'Forbidden' });

        let locked = [];
        try { if (cafe.locked_seats) locked = JSON.parse(cafe.locked_seats); } catch (e) {}
        
        let available = cafe.available_slots;
        const index = locked.indexOf(label);

        if (index > -1) {
            locked.splice(index, 1); 
            available++;
        } else {
            if (available > 0) {
                locked.push(label); 
                available--;
            } else {
                return res.json({ success: false, error: 'Kapasitas sudah habis!' });
            }
        }

        await pool.query('UPDATE seats SET locked_seats = ?, available_slots = ? WHERE id = ?', [JSON.stringify(locked), available, cafeId]);
        res.json({ success: true, locked_seats: locked, available_slots: available });
    } catch (err) {
        console.error(err);
        res.status(500).json({ error: 'Server error' });
    }
});

app.post('/dashboard/withdraw', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const { amount, bank_name, account_number, account_name } = req.body;
    try {
        const data = await getMerchantData(req);
        if (amount < 10000) return res.redirect('/dashboard/finance?error=Minimal penarikan Rp 10.000!');
        if (amount > data.availableBalance) return res.redirect('/dashboard/finance?error=Saldo tidak mencukupi!');

        await pool.query('INSERT INTO withdrawals (user_id, amount, bank_name, account_number, account_name, status) VALUES (?, ?, ?, ?, ?, "pending")', 
        [req.session.merchantId, amount, bank_name, account_number, account_name]);
        return res.redirect('/dashboard/finance?success=Permintaan penarikan dana diajukan!');
    } catch (e) { console.error(e); return res.redirect('/dashboard/finance?error=Terjadi kesalahan sistem.'); }
});

app.post('/dashboard/sub-account/store', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    if (req.session.merchantRole !== 'merchant') return res.redirect('/dashboard/team?error=Hanya pemilik utama yang bisa membuat akun cabang.');
    
    const { name, email, password, seat_id } = req.body;
    try {
        const [existing] = await pool.query('SELECT id FROM users WHERE email = ?', [email]);
        if (existing.length > 0) return res.redirect('/dashboard/team?error=Email sudah terdaftar!');
        
        const [seats] = await pool.query('SELECT id FROM seats WHERE id = ? AND user_id = ?', [seat_id, req.session.merchantId]);
        if (seats.length === 0) return res.redirect('/dashboard/team?error=Cabang tidak valid.');

        const hashedPassword = await bcrypt.hash(password, 10);
        await pool.query('INSERT INTO users (name, email, password, role, parent_id, seat_id) VALUES (?, ?, ?, ?, ?, ?)', 
        [name, email, hashedPassword, 'sub_merchant', req.session.merchantId, seat_id]);
        
        return res.redirect('/dashboard/team?success=Akun Manajer Cabang berhasil dibuat!');
    } catch (e) { console.error(e); return res.redirect('/dashboard/team?error=Terjadi kesalahan sistem.'); }
});

app.get('/dashboard/cafe/create', (req, res) => {
    if (!req.session.merchantId || req.session.merchantRole !== 'merchant') return res.redirect('/login');
    res.render('create-cafe', { user: req.session });
});

app.post('/dashboard/cafe/store', upload.fields([{ name: 'image', maxCount: 1 }, { name: 'document', maxCount: 1 }]), async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const { name, location, description, total_capacity, open_time, close_time, layout_map } = req.body;
    
    const imagePath = req.files && req.files['image'] ? 'uploads/images/' + req.files['image'][0].filename : '';
    const docPath = req.files && req.files['document'] ? 'uploads/documents/' + req.files['document'][0].filename : '';

    try {
        await pool.query('INSERT INTO seats (user_id, name, location, description, total_capacity, available_slots, open_time, close_time, image, document, layout_map, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending")', 
        [req.session.merchantId, name, location, description, total_capacity, total_capacity, open_time, close_time, imagePath, docPath, layout_map || '[]']);
        res.redirect('/dashboard/cafes');
    } catch (e) { 
        console.error(e); 
        res.redirect('/dashboard/cafes'); 
    }
});

app.get('/dashboard/cafe/:id/edit', async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const [cafes] = await pool.query('SELECT * FROM seats WHERE id = ?', [req.params.id]);
    res.render('edit-cafe', { cafe: cafes[0], user: req.session });
});

app.post('/dashboard/cafe/:id/update', upload.fields([{ name: 'image', maxCount: 1 }, { name: 'document', maxCount: 1 }]), async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const { name, location, description, total_capacity, open_time, close_time, layout_map } = req.body;
    let query = 'UPDATE seats SET name=?, location=?, description=?, total_capacity=?, open_time=?, close_time=?, layout_map=?';
    let params = [name, location, description, total_capacity, open_time, close_time, layout_map];

    if (req.files && req.files['image']) {
        query += ', image=?';
        params.push('uploads/images/' + req.files['image'][0].filename);
    }
    
    if (req.files && req.files['document']) {
        query += ', document=?';
        params.push('uploads/documents/' + req.files['document'][0].filename);
    }

    query += ' WHERE id = ?';
    params.push(req.params.id);

    await pool.query(query, params);
    res.redirect('/dashboard/cafes');
});

app.get('/dashboard/cafe/:id/menu/create', (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    res.render('create-menu', { cafeId: req.params.id, user: req.session });
});

app.post('/dashboard/cafe/:id/menu/store', upload.single('menu_image'), async (req, res) => {
    if (!req.session.merchantId) return res.redirect('/login');
    const { name, price, type, description } = req.body;
    const imagePath = req.file ? 'uploads/menus/' + req.file.filename : '';
    
    await pool.query('INSERT INTO menus (seat_id, name, price, type, description, image) VALUES (?, ?, ?, ?, ?, ?)', 
    [req.params.id, name, price, type, description, imagePath]);
    
    res.redirect('/dashboard/cafes');
});

app.listen(PORT, () => console.log(`🚀 Merchant Service berjalan di http://localhost:${PORT}`));