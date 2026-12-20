<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name', 'skill_category_id', 'percentage', 'icon'];

    protected $with = ['skillCategory'];

    public function skillCategory()
    {
        return $this->belongsTo(SkillCategory::class, 'skill_category_id');
    }

    public function getCategoryAttribute(): ?string
    {
        return $this->skillCategory?->name;
    }
}
