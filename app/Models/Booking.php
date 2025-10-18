<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Hotel;

class Booking extends Model
{
    protected $fillable = [
        'user_id','hotel_id','check_in','check_out','guests','status','total_price'
    ];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
    ];

    public function user()  { return $this->belongsTo(User::class); }
    public function hotel() { return $this->belongsTo(Hotel::class); }
}
