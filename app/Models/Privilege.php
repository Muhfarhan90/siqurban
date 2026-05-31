<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Privilege extends Model
{
    protected $table = 'privilege';
    protected $guarded = [];
    protected $fillable = [
        ''
    ];

    public function privilegegroup()
    {
        return $this->belongsTo(PrivilegeGroup::class, 'privilegegroup_id', 'id');
    }

    public function role_privilege()
    {
        return $this->hasMany(RolePrivilege::class, 'privilege_id', 'id')->where(__FUNCTION__ . '.is_active', 1);
    }

    public function scopeActive($query)
    {
        return $query->where($this->table . '.is_active', 1);
    }
}
