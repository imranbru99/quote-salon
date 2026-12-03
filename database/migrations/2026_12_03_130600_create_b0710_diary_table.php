<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0710_diary', function (Blueprint $table) {
            $table->id();
            $table->string('attachment_ref');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->string('severity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0710_diary');
    }
};
