<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class beds extends Model
{
    protected $fillable = [
        'room_id',
        'user_id', // الشخص الذي يشغل السرير حالياً
        'bed_number',
        'status', // available, unavailable
    ];

    /**
     * السرير ينتمي لغرفة واحدة
     */
    public function room()
    {
        return $this->belongsTo(rooms::class, 'room_id');
    }

    /**
     * السرير قد يكون محجوزاً لمستخدم معين
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

