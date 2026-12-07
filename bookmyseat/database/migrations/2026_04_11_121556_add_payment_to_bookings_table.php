<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('total_price')->default(0)->after('guests');
            $table->string('payment_status')->default('unpaid')->after('total_price');
            $table->string('snap_token')->nullable()->after('payment_status');
        });
    }
    public function down(): void {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['total_price', 'payment_status', 'snap_token']);
        });
    }
};