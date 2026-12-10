<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'period',
        'title',
        'organization',
        'description',
        'highlight_tag',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
