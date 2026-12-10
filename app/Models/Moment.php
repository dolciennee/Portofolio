<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Moment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'caption',
        'callout_tag',
        'image_path',
        'layout_size',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function getHasImageAttribute(): bool
    {
        return (bool) ($this->image_path && file_exists(public_path($this->image_path)));
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        return null;
    }
}
