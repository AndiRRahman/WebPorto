<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExperientBlock extends Model
{
    protected $fillable = ['experient_id', 'row_order', 'columns', 'col_index', 'block_type', 'content'];

    protected $casts = [
        'row_order' => 'integer',
        'columns' => 'integer',
        'col_index' => 'integer',
    ];

    public function experient()
    {
        return $this->belongsTo(Experient::class, 'experient_id');
    }
}
