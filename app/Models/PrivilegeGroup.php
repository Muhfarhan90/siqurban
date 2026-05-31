<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivilegeGroup extends Model
{
    protected $table = 'privilegegroup';
    protected $guarded = [];
    
    public function privilege(){
        return $this->hasMany(Privilege::class, 'privilegegroup_id', 'id')->orderBy('name')->where(__FUNCTION__ . '.is_active', 1);
    }

    public function scopeActive($query)
    {
        return $query->where($this->table . '.is_active', 1);
    }
}
