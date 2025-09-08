<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumniInfo extends Model
{
    protected $fillable = [
        'user_id',
        'batch', 
        'ssc_roll', 
        'ssc_reg',  
        'passing_year', 
        'nid_birth', 
        'member_id',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
