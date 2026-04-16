<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documentations', function (Blueprint $table) {
            $table->string('ocr_full_name')->nullable()->after('filePath');
            $table->string('ocr_family_name')->nullable()->after('ocr_full_name');
            $table->string('ocr_national_id')->nullable()->after('ocr_family_name');
            $table->float('ocr_confidence')->nullable()->after('ocr_national_id');
            $table->string('ocr_confidence_label')->nullable()->after('ocr_confidence');
            $table->string('ocr_confidence_color')->nullable()->after('ocr_confidence_label');
            $table->text('ocr_raw_text')->nullable()->after('ocr_confidence_color');
        });
    }

    public function down(): void
    {
        Schema::table('documentations', function (Blueprint $table) {
            $table->dropColumn([
                'ocr_full_name',
                'ocr_family_name',
                'ocr_national_id',
                'ocr_confidence',
                'ocr_confidence_label',
                'ocr_confidence_color',
                'ocr_raw_text',
            ]);
        });
    }
};
