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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('nationalityID')->nullable();
            $table->enum('maritd_status',['single', 'married'])->nullable();
            $table->string('phone')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('faculty',['informatics engineering','technical engineering','architecture','electrical and electronic','mechanical engineering','agricultural engineering', 'medicine', 'pharmacy','dentistry','nursing', 'chemistry', 'mathematics'
            , 'physics', 'economics',

         // الكليات الجديدة التي طلبتهاء    
            'arts', 'tourism', 'sharia', 'fine_arts', 'psychology',
            'arabic_literature', 'english_literature', 'french_literature',
            'other_languages', 'history', 'geography', 'philosophy',
            'sociology', 'archaeology'

            ])->nullable();
            // $table->foreignId('usertype_id')->constrained('user_types', 'id')->nullable();
            $table->unsignedBigInteger('usertype_id')->nullable();
            $table->foreign('usertype_id')->references('id')->on('user_types')->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
