<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0710_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('lead_days')->default(0);
            $table->date('next_delivery')->nullable();
            $table->boolean('preferred')->default(false);
            $table->text('supply_note')->nullable();
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0710_supply');
    }
};
