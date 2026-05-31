<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donatur extends Model
{

    protected $table = 'donatur';
    protected $guarded = [];

    public function scopeActive($query)
    {   
        return $query->where($this->table . '.is_active', 1);
    }
}
