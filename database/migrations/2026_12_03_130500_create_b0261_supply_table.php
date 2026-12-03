<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0261_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->boolean('preferred')->default(false);
            $table->boolean('quality_ok')->default(false);
            $table->string('warehouse_name');
            $table->text('supply_note')->nullable();
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0261_supply');
    }
};
