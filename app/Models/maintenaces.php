<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class maintenaces extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'maintenance_type',
        'description',
        'status', // accept, unacceptable, process
        'image_path',
        'admin_response',
    ];

    /**
     * طلب الصيانة مقدم من مستخدم واحد
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * طلب الصيانة يتعلق بغرفة واحدة
     */
    public function room()
    {
        return $this->belongsTo(rooms::class, 'room_id');
    }
}
