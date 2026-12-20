<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperientDetail extends Model
{
    protected $fillable = ['experient_id', 'layout_data'];

    protected $casts = [
        'layout_data' => 'array',
    ];

    public function experient()
    {
        return $this->belongsTo(Experient::class, 'experient_id', 'id');
    }
}
