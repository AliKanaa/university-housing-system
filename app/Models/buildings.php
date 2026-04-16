<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class buildings extends Model
{
    protected $fillable = [
        'gender',
        'number',
        'countfloors',
        'description',
        'image',
        'user_type_id',

    ];

    public function usertypes()
    {
        return $this->belongsTo(UserTypes::class,'user_type_id');
     }

     public function rooms()
     {
        return $this->hasMany(rooms::class,'building_id');
     }

     // المبنى مرتبط بالعديد من طلبات الحجز

    public function bookingrequsts()
    {
        return $this->hasMany(bookingrequst::class, 'building_id');
    }


}
