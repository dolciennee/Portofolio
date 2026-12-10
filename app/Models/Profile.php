<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_name',
        'edition_label',
        'headline',
        'subheadline',
        'roles_bar',
        'hero_bio',
        'availability_text',
        'location',
        'avatar_path',
        'cv_path',
        'about_quote',
        'about_story',
        'character_traits',
        'personal_values',
        'personal_facts',
        'personal_side_items',
        'professional_side_items',
        'closing_headline',
        'closing_copy',
        'email',
        'github_url',
        'linkedin_url',
        'instagram_url',
        'discord_url',
        'line_url',
        'dribbble_url',
    ];

    protected $casts = [
        'character_traits' => 'array',
        'personal_values' => 'array',
        'personal_facts' => 'array',
        'personal_side_items' => 'array',
        'professional_side_items' => 'array',
    ];

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path && file_exists(public_path($this->avatar_path))) {
            return asset($this->avatar_path);
        }

        if (file_exists(public_path('images/florence-portrait.jpg'))) {
            return asset('images/florence-portrait.jpg');
        }

        return asset('images/seed/nona-portrait.jpg');
    }

    public function getHasCvAttribute(): bool
    {
        return (bool) ($this->cv_path && file_exists(public_path($this->cv_path)));
    }
}
