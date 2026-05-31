<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transaction';
    protected $guarded = [];

    public function scopeActive($query)
    {   
       return $query->where($this->table . '.is_active', 1);
    }

    public function typestock()
    {
        return $this->belongsTo(Typestock::class);
    }
}
