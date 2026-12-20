<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    public function experients()
    {
        return $this->belongsToMany(Experient::class, 'experient_tag', 'tag_id', 'experient_id');
    }

    /**
     * Backward-compatible accessor for Blade views reading $tag->name_tag.
     */
    public function getNameTagAttribute(): string
    {
        return (string) $this->name;
    }

    public static function resolveId(string $name): int
    {
        $clean = trim($name);
        $slug = Str::slug($clean) ?: 'tag-' . substr(md5($clean), 0, 8);

        $tag = static::query()->where('slug', $slug)->orWhere('name', $clean)->first();
        if (!$tag) {
            $tag = static::create(['name' => $clean, 'slug' => $slug]);
        }

        return $tag->id;
    }
}
