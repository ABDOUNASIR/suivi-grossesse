<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('last_menstruation_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('baby_name')->nullable();
            $table->decimal('pre_pregnancy_weight', 5, 2)->nullable();
            $table->decimal('pre_pregnancy_height', 4, 1)->nullable();
            $table->string('emergency_phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancies');
    }
};

