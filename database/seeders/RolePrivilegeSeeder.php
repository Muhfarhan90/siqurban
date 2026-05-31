<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePrivilegeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
          // Ambil semua roles
          $roles = Role::all(); // Pastikan tabel roles sudah memiliki data

          // Loop untuk setiap role_id dan privilege_id dari 1 sampai 117
          foreach ($roles as $role) {
              for ($privilege_id = 1; $privilege_id <= 117; $privilege_id++) {
                  DB::table('role_privilege')->insert([
                      'role_id' => $role->id,
                      'privilege_id' => $privilege_id,
                      'is_active' => true, // Ubah sesuai dengan status yang diinginkan
                  ]);
              }
          }
    }
}
