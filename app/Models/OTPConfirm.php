<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OTPConfirm extends Model
{
    use HasFactory;

    protected $table = 'otp_confirm';

    protected $fillable = [
      'username',
      'type',
    ];

    protected $hidden = [
        'code',
    ];

    public $timestamps = true;
}
