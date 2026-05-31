<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'role_id',
        'password',
    ];

    protected $table = 'users';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where($this->table.'.is_active', 1);
    }


    public function usersRole(){
        return $this->belongsTo(UsersRole::class, 'role_id', 'id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function can($permission = null, $id = null)
    {
        // Allowed permission requested in auth()->user()->can(), example: Manage User
        $permission = explode(' ', $permission, 2);
        $allowedprivilege = $permission[0]; // example: Manage
        $allowedprivilegegroup = $permission[1]; // example: User
        
        // Reject if request format is invalid. example: User (without Manage or other privilege)
        if (is_null($allowedprivilege)) return false;
        
        // Check my own privileges
        $myprivilegegroups = array_unique($this->role->role_privilege->pluck('privilege.privilegegroup.name')->toArray());
        $myprivileges = Privilege::whereIn('id', $this->role->role_privilege->pluck('privilege_id'))->whereHas('privilegegroup', function ($query) use ($allowedprivilegegroup) {
            $query->where('name', $allowedprivilegegroup);
        })->pluck('name')->toArray();

        if ($id == null) {
            if (in_array("Manage", $myprivileges)) {
                $result = true;
            } 
            else {
                $result = in_array($allowedprivilege, $myprivileges);
            }
        } 
        else {
            $result = false;
        }
        return $result;
    }
}
