<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role = [
            [
                'name' => "Super Administrator",
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => "Administrator",
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        DB::table('role')->insert($role);

        $role_superadmin = DB::table('role')->where('name', 'Super Administrator')->value('id');
        $privileges = DB::table('privilege')->select('id')->where('is_active', 1)->get();

        $role_privilege = [];
        foreach ($privileges as $key => $privilege) {
            $role_privilege[] = [
                'privilege_id' => $privilege->id,
                'role_id' => $role_superadmin,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        DB::table('role_privilege')->insert($role_privilege);
    }
}
