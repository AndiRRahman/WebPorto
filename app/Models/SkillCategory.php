<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SkillCategory extends Model
{
    protected $fillable = ['name', 'slug'];

    public function skills()
    {
        return $this->hasMany(Skill::class, 'skill_category_id');
    }

    public static function resolveId(?string $name): ?int
    {
        $clean = trim((string) $name);
        if ($clean === '') {
            return null;
        }
        $slug = Str::slug($clean) ?: 'cat-' . substr(md5($clean), 0, 8);

        $cat = static::query()->where('slug', $slug)->orWhere('name', $clean)->first();
        if (!$cat) {
            $cat = static::create(['name' => $clean, 'slug' => $slug]);
        }

        return $cat->id;
    }
}
