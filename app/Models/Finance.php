<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    protected $table = 'finance';
    protected $guarded = [];

    public function scopeActive($query)
    {   
        return $query->where($this->table . '.is_active', 1);
    }
}
