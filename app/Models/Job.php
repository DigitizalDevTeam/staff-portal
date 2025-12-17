<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'title',
        'location',
        'type',
        'sector',
        'status',
        'salary',
        'description',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
