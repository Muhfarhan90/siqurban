<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{

    protected $table = 'role';
    protected $guarded = [];
    
    public function user()
    {
        return $this->hasMany(User::class, 'role_id', 'id')->where(__FUNCTION__ . '.is_active', 1);
    }

    public function users_role()
    {
        return $this->hasMany(UsersRole::class, 'role_id', 'id')->where(__FUNCTION__ . '.is_active', 1);
    }

    public function role_privilege()
    {
        return $this->hasMany(RolePrivilege::class, 'role_id', 'id')->where(__FUNCTION__ . '.is_active', 1);
    }

    public function scopeActive($query)
    {
        return $query->where($this->table . '.is_active', 1);
    }
}
