<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'status' => 'boolean',
    ];

    public const SECTIONS = [
        'company_info' => 'Company Info',
        'help_support' => 'Help & Support',
        'customer_care' => 'Customer Care',
        'legal' => 'Legal (Bottom Row)',
    ];

    public function getSectionLabelAttribute(): string
    {
        return self::SECTIONS[$this->section] ?? ucfirst(str_replace('_', ' ', (string) $this->section));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section);
    }
}
