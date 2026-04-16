<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class documentation extends Model
{
    protected $fillable = [
        'user_id',
        'bookingrequsts_id',
        'DocumentType', // مثلاً: 'ID_Card', 'Medical_Report'
        'filePath',
                // OCR fields
        'ocr_full_name',
        'ocr_family_name',
        'ocr_national_id',
        'ocr_confidence',
        'ocr_confidence_label',
        'ocr_confidence_color',
        'ocr_raw_text',
    ];

    // الوثيقة تتبع لمستخدم معين
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // الوثيقة تتبع لطلب حجز معين
    public function bookingrequst()
    {
        return $this->belongsTo(bookingrequst::class, 'bookingrequsts_id');
    }
}
