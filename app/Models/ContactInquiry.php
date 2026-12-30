<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = [
        'full_name',
        'work_email',
        'company_name',
        'role_title',
        'gpu_fleet_size',
        'inquiry_type',
        'preferred_office',
        'message',
        'status',
    ];
}
