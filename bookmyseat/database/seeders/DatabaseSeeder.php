<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Seat;
use App\Models\User;
use App\Models\Booking;
use App\Models\Menu;
use App\Models\Review;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Booking::truncate();
        Review::truncate();
        Menu::truncate();
        Seat::truncate();
        User::truncate();

        Schema::enableForeignKeyConstraints();

        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $merchant1 = User::create([
            'name' => 'Pemilik Kopi Kenangan',
            'email' => 'kopken@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
        ]);

        $merchant2 = User::create([
            'name' => 'Pemilik Starbucks Senci',
            'email' => 'Starbucksenci@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'merchant',
        ]);

        $pelanggan1 = User::create([
            'name' => 'Merry',
            'email' => 'merry@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
        ]);

        $seat1 = Seat::create([
            'name' => 'Kopi Kenangan Tebet',
            'user_id' => $merchant1->id,
            'location' => 'Tebet, South Jakarta',
            'available_slots' => 10,
            'total_capacity' => 10,
            'image' => 'images/kopken-tebet.jpg',
            'open_time' => '07:00:00',
            'close_time' => '24:00:00',
            'description' => 'Tempat yang nyaman dengan desain industrial modern, cocok untuk bekerja maupun bersantai.'
        ]);

        $seat2 = Seat::create([
            'name' => 'Kopi Kenangan Kemang',
            'user_id' => $merchant1->id,
            'location' => 'Kemang, South Jakarta',
            'available_slots' => 25,
            'total_capacity' => 25,
            'image' => 'images/kopken-kemang.jpg',
            'open_time' => '07:00:00',
            'close_time' => '22:00:00',
            'description' => 'Berlokasi di jantung Kemang, menawarkan suasana yang tenang dengan pilihan biji kopi premium.'
        ]);

        $seat3 = Seat::create([
            'name' => 'Starbucks Senayan City',
            'user_id' => $merchant2->id,
            'location' => 'Senayan, Central Jakarta',
            'available_slots' => 15,
            'total_capacity' => 15,
            'image' => 'images/starbucks-senci.jpg',
            'open_time' => '10:00:00',
            'close_time' => '22:00:00',
            'description' => 'Gerai klasik yang luas di Senayan City, tempat favorit untuk pertemuan bisnis atau sekadar bersosialisasi.'
        ]);

        Menu::create(['seat_id' => $seat1->id, 'name' => 'Kopi Kenangan Mantan', 'price' => 19000, 'type' => 'beverage', 'image' => 'images/kopken-kenangan-mantan.png']);
        Menu::create(['seat_id' => $seat1->id, 'name' => 'Americano', 'price' => 17000, 'type' => 'beverage', 'image' => 'images/kopken-americano.jpg']);
        Menu::create(['seat_id' => $seat1->id, 'name' => 'Butter Croissant', 'price' => 15000, 'type' => 'food', 'image' => 'images/kopken-butter-croissant.jpg']);

        Menu::create(['seat_id' => $seat2->id, 'name' => 'Kopi Kenangan Mantan', 'price' => 19000, 'type' => 'beverage', 'image' => 'images/kopken-kenangan-mantan.png']);
        Menu::create(['seat_id' => $seat2->id, 'name' => 'Matcha Espresso', 'price' => 26000, 'type' => 'beverage', 'image' => 'images/kopken-matcha-espresso.png']);

        Menu::create(['seat_id' => $seat3->id, 'name' => 'Caramel Macchiato', 'price' => 59000, 'type' => 'beverage', 'image' => 'images/starbucks-caramel-macchiato.jpg']);
        Menu::create(['seat_id' => $seat3->id, 'name' => 'Beef Sausage Croissant', 'price' => 45000, 'type' => 'food', 'image' => 'images/starbucks-beef-sausage-crossant.jpeg']);

        $bookingOld1 = Booking::create([
            'user_id' => $pelanggan1->id,
            'seat_id' => $seat2->id,
            'reservation_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'reservation_time' => '10:00',
            'guests' => 1,
            'status' => 'completed',
            'booking_code' => 'BMS-11200'
        ]);

        $bookingOld2 = Booking::create([
            'user_id' => $pelanggan1->id,
            'seat_id' => $seat1->id,
            'reservation_date' => Carbon::now()->subDays(10)->format('Y-m-d'),
            'reservation_time' => '19:00',
            'guests' => 4,
            'status' => 'completed',
            'booking_code' => 'BMS-09882'
        ]);

        Review::create([
            'user_id' => $pelanggan1->id,
            'seat_id' => $seat2->id,
            'rating' => 5,
            'comment' => 'Suasananya tenang sekali, sangat mendukung untuk fokus nugas.'
        ]);

        Review::create([
            'user_id' => $pelanggan1->id,
            'seat_id' => $seat1->id,
            'rating' => 5,
            'comment' => 'Tempatnya luas, pelayanan cepat meski sedang jam sibuk.'
        ]);
    }
}