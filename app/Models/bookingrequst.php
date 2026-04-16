<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bookingrequst extends Model
{
    protected $fillable = [
        'user_id',
        'statusbooking', // accept, unacceptable, process
        'academic_year_id',
        'note_admin',
        'building_id', // تم تعديلها لتوافق الربط مع المبنى مباشرة
    ];

    // علاقة الطلب بالمستخدم (الطالب)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // علاقة الطلب بالسنة الأكاديمية
    public function academicYear()
    {
        return $this->belongsTo(academicYears::class, 'academic_year_id');
    }

    // علاقة الطلب بالمبنى
    public function building()
    {
        return $this->belongsTo(buildings::class, 'building_id');
    }

    // الطلب الواحد قد يرفق معه عدة وثائق (مثل الهوية، صور شخصية...)
    public function documentations()
    {
        return $this->hasMany(documentation::class, 'bookingrequsts_id');
    }
}
