<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    public const DEFAULT_CATEGORIES = [
        'Professional',
        'Course',
        'Bootcamp',
        'Competition',
        'Workshop',
        'Other',
    ];

    protected $fillable = ['name', 'issuer', 'certificate_category_id', 'date', 'img', 'link'];

    protected $with = ['certificateCategory'];

    public function certificateCategory()
    {
        return $this->belongsTo(CertificateCategory::class, 'certificate_category_id');
    }

    public function getCategoryAttribute(): ?string
    {
        return $this->certificateCategory?->name;
    }
}
