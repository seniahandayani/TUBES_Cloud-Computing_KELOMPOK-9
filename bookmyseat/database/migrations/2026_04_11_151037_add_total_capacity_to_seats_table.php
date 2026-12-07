<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        Schema::table('seats', function (Blueprint $table) {
            $table->integer('total_capacity')->default(0)->after('available_slots');
        });
        
        DB::statement('UPDATE seats SET total_capacity = available_slots');
    }
    
    public function down(): void {
        Schema::table('seats', function (Blueprint $table) {
            $table->dropColumn('total_capacity');
        });
    }
};