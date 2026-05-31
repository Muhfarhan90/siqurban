<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = DB::table('role')->where('is_active', 1)->pluck('id', 'name');

        $users = [
            [
                'name' => "Super Administrator",
                'username' => 'superadmin',
                'password' => bcrypt('superadmin123098'),
                'role_id' => $roles['Super Administrator'],
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        DB::table('users')->insert($users);
    
        $users = DB::table('users')->where('is_active', 1)->get();
        foreach ($users as $key => $user) {
            $usersrole = [
                'users_id' => $user->id,
                'role_id' => $user->role_id,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            DB::table('users_role')->insert($usersrole);
        }
    }
}
