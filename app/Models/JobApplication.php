<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class JobApplication extends Model
{
    protected $table = 'applications';
    
    protected $fillable = [
        'user_id',
        'job_id',
        'name',
        'email',
        'phone',
        'message',
        'resume',
        'status',
        'has_work_rights',
        'work_rights_details',
        'cover_message',
        'gdpr_consent',
        'gdpr_consent_at',
    ];

    protected $casts = [
        'has_work_rights' => 'boolean',
        'gdpr_consent' => 'boolean',
        'gdpr_consent_at' => 'datetime',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
