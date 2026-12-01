<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'service_topic',
        'full_name',
        'business_name',
        'email',
        'phone',
        'sector',
        'message',
        'blueprint_config',
        'source_page',
        'ip_address',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'blueprint_config' => 'array',
        ];
    }
}
