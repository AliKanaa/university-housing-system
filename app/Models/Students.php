<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{


    protected $fillable = [
        'user_id',
        'studentLevel',
        'unversitynumber',
        'academicstatus',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
