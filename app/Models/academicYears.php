<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class academicYears extends Model
{
    protected $fillable = [
        'yearname', // مثال: 2025-2026
        'startdate',
    ];

    /**
     * السنة الأكاديمية الواحدة تحتوي على العديد من طلبات الحجز
     */
    public function bookingRequsts()
    {
        return $this->hasMany(bookingrequst::class, 'academic_year_id');
    }

}
