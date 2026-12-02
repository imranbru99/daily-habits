<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_habits', function (Blueprint $table) {
            $table->id();
            $table->string('habit');
            $table->date('for_date')->nullable();
            $table->boolean('done')->default(false);
            $table->string('daypart');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_habits');
    }
};
