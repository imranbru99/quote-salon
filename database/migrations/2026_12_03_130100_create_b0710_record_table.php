<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0710_record', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->string('stylist_name');
            $table->decimal('service_price', 12, 2)->default(0);
            $table->boolean('product_used')->default(false);
            $table->unsignedInteger('margin_pct')->default(0);
            $table->string('handler_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0710_record');
    }
};
