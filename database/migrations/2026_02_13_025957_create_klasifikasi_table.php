<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('klasifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saran_id')->constrained('saran')->cascadeOnDelete();
            $table->string('model', 50);
            $table->string('label', 50);
            $table->string('sub_label', 100)->nullable();
            $table->string('subsub_label', 100)->nullable();
            $table->float('model_score')->nullable();
            $table->enum('sentimen', ['positif', 'negatif'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('klasifikasi');
    }
};
