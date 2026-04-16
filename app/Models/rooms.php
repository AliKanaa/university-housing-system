<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rooms extends Model
{
    protected $fillable = [
        'building_id', // الربط المباشر الجديد
        'room_Number',
        'count_beds',
        'availablebeds',
        'max_capacity',
        'current_occupancy',
        'status', // available, unavailable
    ];

    /**
     * الغرفة تنتمي لمبنى واحد
     */
    public function building()
    {
        return $this->belongsTo(buildings::class, 'building_id');
    }

    /**
     * الغرفة تحتوي على عدة أسرة
     */
    public function beds()
    {
        return $this->hasMany(beds::class, 'room_id');
    }

    /**
     * الغرفة قد يكون لها عدة طلبات صيانة
     */
    public function maintenaces()
    {
        return $this->hasMany(maintenaces::class, 'room_id');
    }
}



