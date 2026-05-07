<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [  
            [
                'id' => 1,
                'role_name' => 'Host',
                'role_slug' => 'host',
                'status' => 1,
            ],
            [
                'id' => 2,
                'role_name' => 'Participant',
                'role_slug' => 'participant',
                'status' => 1,
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['id' => $role['id']], 
                $role                 
            );
        }
    }
}
