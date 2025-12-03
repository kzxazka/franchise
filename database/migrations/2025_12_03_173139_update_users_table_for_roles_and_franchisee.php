<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // role_id = 1 (Admin/Franchisor), 2 (Franchisee/Cabang)
            $table->unsignedSmallInteger('role_id')->default(2)->after('id');
            // Untuk user role_id 2, menunjuk ke cabang mana
            $table->foreignId('franchisee_id')->nullable()->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['franchisee_id']);
            $table->dropColumn(['role_id', 'franchisee_id']);
        });
    }
};