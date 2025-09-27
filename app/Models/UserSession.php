<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSession extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id', 'start_time', 'end_time', 'pause_time', 'total_time','total_hour'
    ];
}
