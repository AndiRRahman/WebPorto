<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GithubContribution extends Model
{
    protected $fillable = ['profile_setting_id', 'date', 'count', 'level'];

    protected $casts = [
        'count' => 'integer',
        'level' => 'integer',
    ];

    public function profileSetting()
    {
        return $this->belongsTo(ProfileSetting::class, 'profile_setting_id');
    }
}
