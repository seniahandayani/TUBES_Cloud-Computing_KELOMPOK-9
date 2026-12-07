<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seats', function (Blueprint $table) {
            $table->longText('locked_seats')->nullable()->after('layout_map');
        });
    }
    public function down(): void
    {
        Schema::table('seats', function (Blueprint $table) {
            $table->dropColumn('locked_seats');
        });
    }
};
