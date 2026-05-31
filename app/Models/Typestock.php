<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Typestock extends Model
{
    protected $table = 'typestock';
    protected $guarded = [];

    public function scopeActive($query)
    {   
        return $query->where($this->table . '.is_active', 1);
    }
}
