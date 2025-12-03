<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_branches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('franchisee_id')->constrained()->onDelete('cascade');
            $table->string('item_name'); // Pisang, Tepung, Topping, etc.
            $table->unsignedInteger('stock');
            $table->string('unit')->default('pcs');
            $table->timestamps();

            $table->unique(['franchisee_id', 'item_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_branches');
    }
};