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
        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id');
            // $table->foreignId('bookingrequsts_id')->constrained('bookingrequsts', 'id');
            $table->unsignedBigInteger('bookingrequsts_id')->nullable();
            $table->foreign('bookingrequsts_id')->references('id')->on('bookingrequsts')->onDelete('cascade');
            $table->string('DocumentType')->nullable();
            $table->string('filePath');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentations');
    }
};
