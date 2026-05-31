<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employee';
    protected $guarded = [];

    public function scopeActive($query)
    {   
        return $query->where($this->table . '.is_active', 1);
    }
}
