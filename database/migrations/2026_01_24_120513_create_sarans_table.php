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
        Schema::create('sarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('content');
            $table->enum('status', ['new', 'processing', 'completed'])->default('new');
            $table->string('label', 50)->nullable();
            $table->double('svm_score')->nullable();
            $table->string('departemen', 50)->nullable();
            $table->enum('sentimen', ['positif', 'negatif'])->nullable();
            $table->string('sub_label', 100)->nullable();
            $table->string('subsub_label', 100)->nullable();
            $table->unsignedBigInteger('api_id')->nullable();
            $table->string('photo_proof')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sarans');
    }
};
