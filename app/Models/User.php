<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nationalityID',
        'maritd_status',
        'phone',
        'gender',
        'faculty',
        'usertype_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * العلاقة مع جدول الطلاب
     */
    public function student()
    {
        return $this->hasOne(Students::class, 'user_id');
    }

    /**
     * العلاقة مع نوع المستخدم
     */
    public function usertype()
    {
        return $this->belongsTo(UserTypes::class, 'usertype_id');
    }

    /**
     * العلاقة مع طلبات الحجز
     */
    public function bookingRequests()
    {
        return $this->hasMany(bookingrequst::class, 'user_id');
    }

    /**
     * العلاقة مع الأسرّة (السرير المخصص للمستخدم)
     */
    public function beds()
    {
        return $this->hasMany(beds::class, 'user_id');
    }

    /**
     * العلاقة مع الوثائق
     */
    public function documentations()
    {
        return $this->hasMany(documentation::class, 'user_id');
    }

    /**
     * العلاقة مع طلبات الصيانة
     */
    public function maintenances()
    {
        return $this->hasMany(maintenaces::class, 'user_id');
    }

    /**
     * التحقق من اكتمال البيانات الشخصية
     */

    public function isProfileComplete(): bool
    {
        $basicComplete = !empty($this->nationalityID)
            && !empty($this->phone)
            && !empty($this->gender)
            && !empty($this->maritd_status)
            && !empty($this->faculty)
            && !empty($this->usertype_id);

        // إذا كان طالباً، التحقق من بيانات الطالب لان لديه بيانات اخرى يجب ان يدخل عليها
        //وهون بطلع عل جدول student اذا بياناتو موجودة بيرجع لي true واذا غير موجودة رح يرجعلي fauls
        if ($this->usertype->name === 'student') {
            return $basicComplete && $this->student()->exists();
        }
        // أما للموظفين والدكاترة، يكفي تحقق البيانات الأساسية
        return $basicComplete;
    }

    /**
     * الحصول على حالة طلب الحجز
     */
    public function getBookingStatus()
    {
        return $this->bookingRequests()
            ->latest()
            ->first();
    }

            // داخل class User

        public function emailVerifications()
        {
            return $this->hasMany(EmailVerification::class);
        }
}
