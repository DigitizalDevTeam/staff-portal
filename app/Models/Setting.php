<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
     protected $fillable = [
        'site_name',
        'logo_path',
        'primary_email',
        'contact_address',
        'contact_phone',
        'contact_email',
        'notification_recipients',
    ];
    // Return single settings row, create default if not exists
    public static function getSingle(): Setting
    {
        return static::firstOrCreate([]);
    }
}
