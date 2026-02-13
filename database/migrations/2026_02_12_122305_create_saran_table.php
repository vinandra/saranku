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
        Schema::create('saran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('departemen_id')->nullable()->constrained('departemen')->nullOnDelete();
            $table->text('content');
            $table->enum('status', ['new', 'read', 'processing', 'completed'])->default('new');
            $table->string('label', 50)->nullable();
            $table->float('svm_score')->nullable();
            $table->enum('sentimen', ['positif', 'negatif'])->nullable();
            $table->string('sub_label', 100)->nullable();
            $table->string('subsub_label', 100)->nullable();
            $table->string('api_id')->nullable();
            $table->string('photo_proof', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saran');
    }
};
